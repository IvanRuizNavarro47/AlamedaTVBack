<?php

namespace App\Controller;

use App\Repository\ComentarioRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/comentario')]
class ComentarioController extends AbstractController
{
    #[Route('', name: "api_comentario_list", methods: ["GET"])]
    public function list(ComentarioRepository $comentarioRepository):JsonResponse
    {
        $list = $comentarioRepository->findAll();

        return $this->json($list);
    }
}