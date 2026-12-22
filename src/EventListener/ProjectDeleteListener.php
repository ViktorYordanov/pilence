<?php

namespace App\EventListener;

use App\Entity\Project;
use App\Service\ProjectImageFileService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PreRemoveEventArgs;
use Doctrine\ORM\Events;

#[AsEntityListener(event: Events::preRemove, entity: Project::class)]
class ProjectDeleteListener
{
    public function __construct(private ProjectImageFileService $fileService)
    {
    }

    public function preRemove(Project $project, PreRemoveEventArgs $args): void
    {
        // Delete all project images and their files
        if ($project->getId()) {
            $this->fileService->deleteProjectDirectory($project->getId());
        }
    }
}
