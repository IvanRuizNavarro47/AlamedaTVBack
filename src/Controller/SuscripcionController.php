<?php

namespace App\Controller;

use App\Repository\SuscripcionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/suscripcion')]

class SuscripcionController extends AbstractController
{

    #[Route('', name: "api_suscripcion_list", methods: ["GET"])]
    public function list(SuscripcionRepository $suscripcionRepository):JsonResponse
    {
        $list = $suscripcionRepository->findAll();

        return $this->json($list);
    }

}
