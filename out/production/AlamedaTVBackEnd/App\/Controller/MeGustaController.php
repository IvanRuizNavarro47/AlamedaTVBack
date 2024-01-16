<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\MeGustaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/megusta')]
class MeGustaController extends AbstractController
{

    #[Route('', name: "api_megusta_list", methods: ["GET"])]
    public function list(MeGustaRepository $meGustaRepository):JsonResponse
    {
        $list = $meGustaRepository->findAll();

        return $this->json($list);
    }

}