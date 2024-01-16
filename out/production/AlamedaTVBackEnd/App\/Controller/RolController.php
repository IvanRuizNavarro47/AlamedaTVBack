<?php

namespace App\Controller;

use App\Repository\RolRepository;
use App\Repository\VisualizacionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/rol')]
class RolController extends AbstractController
{

    #[Route('', name: "api_rol_list", methods: ["GET"])]
    public function list(RolRepository $rolRepository):JsonResponse
    {
        $list = $rolRepository->findAll();

        return $this->json($list);
    }

}