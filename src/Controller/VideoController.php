<?php

namespace App\Controller;

use App\Entity\Video;
use App\Repository\CanalRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use App\DTO\VideoDTO;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Doctrine\ORM\EntityManagerInterface;

#[Route('/api/video')]
class VideoController extends AbstractController
{
    #[Route('', name: "api_video_list", methods: ["GET"])]
    public function getVideo(VideoRepository $videoRepository, SerializerInterface $serializer)
    {   try {
        $videos = $videoRepository->findAll();


        $jsonData = $serializer->serialize($videos, 'json', [
            AbstractNormalizer::ATTRIBUTES => [
                'id',
                'titulo',
                'url',
                'fechaPublicacion',
                'descripcion',
                'idCanal' => [
                    'id',
                    'urlImagen',
                    'usuario' => [
                        'username',
                    ],
                ],
            ],
        ]);
        return new JsonResponse($jsonData, 200, [], true);
        } catch (\Exception $e) {
            // Captura la excepción y devuelve un mensaje de error
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }
    }

    #[Route('', name: 'api_create_video', methods: ['POST'])]
    public function createVideo(Request $request,
                                SerializerInterface $serializer,
                                ValidatorInterface $validator,
                                EntityManagerInterface $entityManager,
                                CanalRepository $canalRepository)
    {
        try {
            $data = $request->getContent();
            $requestData = json_decode($data, true);

            // Obtiene el ID del canal del array de datos
            $canalId = $requestData['canal'];

            // Valida y deserializa el JSON a VideoDTO
            $videoDTO = $serializer->deserialize($data, VideoDTO::class, 'json');

            // Valida el DTO
            $errors = $validator->validate($videoDTO);
            if (count($errors) > 0) {
                return new JsonResponse(['error' => (string) $errors], 400);
            }

            // Obtiene el canal existente por su ID
            $canal = $canalRepository->find($canalId);

            // Verifica si el canal existe
            if (!$canal) {
                return new JsonResponse(['error' => 'Canal no encontrado'], 404);
            }

            // Mapea el DTO a la entidad Video
            $video = new Video();
            $video->setTitulo($videoDTO->getTitulo());
            $video->setUrl($videoDTO->getUrl());
            $video->setFechaPublicacion(new \DateTime());
            $video->setDescripcion($videoDTO->getDescripcion());
            $video->setIdCanal($canal);

            $entityManager->persist($video);
            $entityManager->flush();

            return new JsonResponse(['message' => 'Video creado con éxito'], 201);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }
    }

}