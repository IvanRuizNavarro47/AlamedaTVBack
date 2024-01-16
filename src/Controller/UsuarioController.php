<?php

namespace App\Controller;

use App\Repository\UsuarioRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/usuario')]
class UsuarioController extends AbstractController
{
    #[Route('', name: 'api_usuario_list', methods: ['GET'])]
    public function list(UsuarioRepository $usuarioRepository): JsonResponse
    {
         $usuarios = $usuarioRepository->findAll();

        return $this->json($usuarios);
    }

}