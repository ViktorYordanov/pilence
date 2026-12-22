<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ServiceController extends AbstractController
{
    #[Route('/{service}', name: 'app_service')]
    public function show(string $service): Response
    {
        $services = [
            'logo-dizayn' => [
                'title_bg' => 'Дизайн на логото',
                'title_en' => 'Logo Design',
                'subtitle' => 'Professional branding identity',
            ],
            'brand-identichnost' => [
                'title_bg' => 'Фирмена идентичност',
                'title_en' => 'Brand Identity',
                'subtitle' => 'Complete visual system',
            ],
            'dizayn-reklamni-materiali' => [
                'title_bg' => 'Печатни материали',
                'title_en' => 'Print Material',
                'subtitle' => 'Tangible brand experiences',
            ],
            'vizia-socialni-medii' => [
                'title_bg' => 'Социални мрежи',
                'title_en' => 'Social Media',
                'subtitle' => 'Digital presence optimization',
            ],
            'dizayn-opakovki' => [
                'title_bg' => 'Дизайн на продукти',
                'title_en' => 'Product Design',
                'subtitle' => 'Innovation meets aesthetics',
            ],
            'digitalna-ilyustraciya' => [
                'title_bg' => 'Дигитална илюстрация',
                'title_en' => 'Digital Illustration',
                'subtitle' => 'Custom visual storytelling',
            ],
        ];

        if (!isset($services[$service])) {
            throw $this->createNotFoundException('Service not found');
        }

        $serviceData = $services[$service];
        $template = "service/{$service}.html.twig";

        return $this->render($template, [
            'slug' => $service,
            'service' => $serviceData,
        ]);
    }
}
