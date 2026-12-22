<?php

namespace App\EventListener;

use App\Entity\Project;
use App\Service\ProjectImageFileService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PostPersistEventArgs;
use Doctrine\ORM\Events;
use Symfony\Component\HttpFoundation\File\UploadedFile;

#[AsEntityListener(event: Events::postPersist, entity: Project::class)]
class ProjectCoverImageUploadListener
{
    // Store temporary uploaded files indexed by project class
    private static array $pendingUploads = [];

    public function __construct(private ProjectImageFileService $fileService)
    {
    }

    public static function setPendingUpload(Project $project, UploadedFile $file): void
    {
        self::$pendingUploads[spl_object_id($project)] = $file;
    }

    public function postPersist(Project $project, PostPersistEventArgs $args): void
    {
        $objectId = spl_object_id($project);

        if (!isset(self::$pendingUploads[$objectId])) {
            return;
        }

        $uploadedFile = self::$pendingUploads[$objectId];
        unset(self::$pendingUploads[$objectId]);

        try {
            $projectId = $project->getId();
            if (!$projectId) {
                return;
            }

            $projectDir = $this->fileService->getProjectImageDirectory($projectId);
            if (!is_dir($projectDir)) {
                @mkdir($projectDir, 0755, true);
            }

            $filename = 'cover_image.png';
            $coverImagePath = $projectDir . '/' . $filename;

            if (file_exists($coverImagePath)) {
                unlink($coverImagePath);
            }

            $uploadedFile->move($projectDir, $filename);
            $project->setCoverImage('assets/project_' . $projectId . '/' . $filename);

            // Update the project in the database
            $entityManager = $args->getObjectManager();
            $entityManager->persist($project);
            $entityManager->flush($project);
        } catch (\Exception $e) {
            error_log('Failed to save cover image after project creation: ' . $e->getMessage());
        }
    }
}
