<?php

namespace App\Form\Type;

use App\Entity\ProjectImage;
use App\Service\ProjectImageFileService;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjectImageFileType extends AbstractType
{
    public function __construct(private readonly ProjectImageFileService $fileService)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->addEventListener(FormEvents::POST_SUBMIT, [$this, 'onPostSubmit']);
    }

    public function onPostSubmit(FormEvent $event): void
    {
        $uploadedFile = $event->getData();

        if (!$uploadedFile instanceof UploadedFile) {
            return;
        }

        $projectImage = $event->getForm()->getParent()?->getData();
        if (!$projectImage instanceof ProjectImage || !$projectImage->getProject()?->getId()) {
            return;
        }

        try {
            $this->fileService->storeUploadedFile($projectImage, $uploadedFile);
        } catch (\Exception $e) {
            error_log('Failed to upload project image: ' . $e->getMessage());
        }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'required' => false,
            'mapped' => false,
        ]);
    }

    public function getParent(): ?string
    {
        return FileType::class;
    }
}
