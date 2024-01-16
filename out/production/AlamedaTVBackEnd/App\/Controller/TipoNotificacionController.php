<?php

namespace App\Controller;

use App\Repository\TipoNotificacionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/tipoNotificacion')]
class TipoNotificacionController extends AbstractController
{
    #[Route('', name: 'api_tipo_notificacion_list', methods: ['GET'])]
    public function list(TipoNotificacionRepository $tipoNotificacionRepository): JsonResponse
    {
        $tipoNotificacion = $tipoNotificacionRepository->findAll();

        return $this->json($tipoNotificacion);
    }
}
