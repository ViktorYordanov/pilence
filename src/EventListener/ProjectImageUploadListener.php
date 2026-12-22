<?php

namespace App\EventListener;

use App\Entity\ProjectImage;
use App\Service\ProjectImageFileService;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Events;

#[AsEntityListener(event: Events::postRemove, entity: ProjectImage::class)]
class ProjectImageUploadListener
{
    public function __construct(private ProjectImageFileService $fileService)
    {
    }

    public function postRemove(ProjectImage $image, PostRemoveEventArgs $args): void
    {
        // Delete the image file when the entity is removed
        $this->fileService->deleteImageFile($image);
    }
}
