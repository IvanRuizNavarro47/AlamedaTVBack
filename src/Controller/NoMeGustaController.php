<?php

namespace App\Controller;

use App\Repository\NoMeGustaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/nomegusta')]
class NoMeGustaController extends AbstractController
{

    #[Route('', name: "api_no_megusta_list", methods: ["GET"])]
    public function list(NoMeGustaRepository $noMeGustaRepository):JsonResponse
    {
        $list = $noMeGustaRepository->findAll();

        return $this->json($list);
    }

}
