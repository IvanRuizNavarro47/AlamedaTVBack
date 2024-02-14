<?php

namespace App\Controller;

use App\Entity\Usuario;
use App\Repository\UsuarioRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/api/usuario')]
class UsuarioController extends AbstractController
{
    private $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('', name: 'api_usuario_list', methods: ['GET'])]
    public function list(UsuarioRepository $usuarioRepository): JsonResponse
    {
        // Utilizar una consulta personalizada para seleccionar solo los campos necesarios
        $usuarios = $usuarioRepository->createQueryBuilder('u')
            ->select('u.id', 'u.username')
            ->getQuery()
            ->getResult();

        return $this->json($usuarios);
    }

    #[Route('/{username}', name: 'get_usuario_by_username', methods: ['GET'])]
    public function getUsuarioByUsername(string $username, UsuarioRepository $usuarioRepository): JsonResponse
    {
        $usuario = $usuarioRepository->findOneBy(['username' => $username]);

        if (!$usuario) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        return new JsonResponse(['id' => $usuario->getId()]);
    }

}