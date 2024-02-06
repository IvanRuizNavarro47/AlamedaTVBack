<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/canal')]
class CanalController extends AbstractController
{

    #[Route('/{id}', name: "api_canal_find", methods: ["GET"])]
    public function getCanalByID($id,CanalRepository $canalRepository, SerializerInterface $serializer)
    {   try {
        $canal = $canalRepository->find($id);

        if (!$canal) {
            return new JsonResponse(['error' => 'Canal no encontrado'], 404);
        }
        //Canal y los videos publicados
        $jsonData = $serializer->serialize($canal, 'json', [
            AbstractNormalizer::ATTRIBUTES => [
                'id',
                'descripcion',
                'urlImagen',
                'fechaCreacion',
                'usuario' => [
                    'id',
                    'username',
                    'nombre',
                    'apellidos',
                    'email',
                    'fechaNacimiento',
                ],
                'videos' => [
                    'id',
                    'titulo',
                    'descripcion',
                    'url',
                    'fechaPublicacion',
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