<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\SubscripcionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/subscripcion')]

class SubscripcionController extends AbstractController
{

    #[Route('', name: "api_subscripcion_list", methods: ["GET"])]
    public function list(SubscripcionRepository $subscripcionRepository):JsonResponse
    {
        $list = $subscripcionRepository->findAll();

        return $this->json($list);
    }

}
