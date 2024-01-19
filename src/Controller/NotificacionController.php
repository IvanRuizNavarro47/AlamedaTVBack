<?php

namespace App\Controller;

use App\Repository\NotificacionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/notificacion')]
class NotificacionController extends AbstractController
{
    #[Route('', name: 'api_notificacion_list', methods: ["GET"])]
    public function list(NotificacionRepository $notificacionRepository): JsonResponse
    {
        $list =$notificacionRepository->findAll();
        return $this->json($list);
    }
}
