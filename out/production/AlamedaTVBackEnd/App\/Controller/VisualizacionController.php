<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\VisualizacionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/visualizacion')]
class VisualizacionController extends AbstractController
{

    #[Route('', name: "api_visualizacion_list", methods: ["GET"])]
    public function list(VisualizacionRepository $visualizacionRepository):JsonResponse
    {
        $list = $visualizacionRepository->findAll();

        return $this->json($list);
    }

}