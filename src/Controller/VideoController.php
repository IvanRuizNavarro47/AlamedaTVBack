<?php

namespace App\Controller;

use App\DTO\EtiquetaDTO;
use App\DTO\VideoDTO;
use App\Entity\Etiqueta;
use App\Repository\CanalRepository;
use App\Repository\EtiquetaRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/video')]
class VideoController extends AbstractController
{
    #[Route('', name: "api_video_list", methods: ["GET"])]
    public function getVideo(VideoRepository $videoRepository, SerializerInterface $serializer)
    {    try {
        $videos = $videoRepository->findAll();

        $videoDTO = array_map(
            function (Video $video) {
                return new VideoDTO($video->getId(), $video->getNombre());
            },
            $videos
        );

        $jsonData = $serializer->serialize($videoDTO, 'json', [
            AbstractNormalizer::ATTRIBUTES => ['id', 'titulo', 'url', 'fecha_publicacion', 'descripcion', 'id_canal'],
        ]);

        return new JsonResponse($jsonData, 200, [], true);
    } catch (\Exception $e) {
        // Captura la excepción y devuelve un mensaje de error
        return new JsonResponse(['error' => $e->getMessage()], 500);
    }
    }
}