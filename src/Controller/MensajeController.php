<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\MensajeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/mensaje')]

class MensajeController extends AbstractController
{

    #[Route('', name: "api_mensaje_list", methods: ["GET"])]
    public function list(MensajeRepository $mensajeRepository):JsonResponse
    {
        $list = $mensajeRepository->findAll();

        return $this->json($list);
    }

}