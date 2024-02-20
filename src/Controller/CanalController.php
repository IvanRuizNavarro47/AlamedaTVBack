<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use App\Repository\UsuarioRepository;

#[Route('/api/canal')]
class CanalController extends AbstractController
{

    #[Route('/{username}', name: "api_canal_find", methods: ["GET"])]
    public function getCanalByUsername(string $username, UsuarioRepository $usuarioRepository, CanalRepository $canalRepository, SerializerInterface $serializer)
    {   try {
        $usuario = $usuarioRepository->findOneBy(['username' => $username]);

        if (!$usuario) {
            return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
        }

        // Obtener el canal asociado al usuario
        $canal = $canalRepository->findOneBy(['usuario' => $usuario]);

        if (!$canal) {
            return new JsonResponse(['error' => 'Canal no encontrado'], 404);
        }
        //Canal y los videos publicados
        $jsonData = $serializer->serialize($canal, 'json', [
            AbstractNormalizer::ATTRIBUTES => [
                'id',
                'descripcion',
                'urlImagen',
                'usuario' => [
                    'id',
                    'username',
                    'nombre',
                    'apellidos',
                    'email',
                ],
                'videos' => [
                    'id',
                    'titulo',
                    'url',
                    // Otros atributos de Video que desees incluir
                ],
            ],
        ]);
        return new JsonResponse($jsonData, 200, [], true);
    } catch (\Exception $e) {
        // Captura la excepción y devuelve un mensaje de error
        return new JsonResponse(['error' => $e->getMessage()], 500);
    }
    }

}