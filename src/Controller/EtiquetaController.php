<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\EtiquetaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/etiqueta')]

class EtiquetaController extends AbstractController
{

    #[Route('', name: "api_etiqueta_list", methods: ["GET"])]
    public function list(EtiquetaRepository $etiquetaRepository):JsonResponse
    {
        $list = $etiquetaRepository->findAll();

        return $this->json($list);
    }

}