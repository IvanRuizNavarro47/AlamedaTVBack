<?php

namespace App\Controller;

use App\Entity\Video;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\UsuarioRepository;
use App\Entity\EtiquetaVideo;
use App\Repository\EtiquetaRepository;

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

    public function __construct(EntityManagerInterface $entityManager, UsuarioRepository $usuarioRepository)
    {
        $this->entityManager = $entityManager;
        $this->usuarioRepository = $usuarioRepository;
    }

    #[Route('', name: "api_video_upload", methods: ["POST"])]
    public function uploadVideo(Request $request, EtiquetaRepository $etiquetaRepository, UsuarioRepository $usuarioRepository): JsonResponse
    {
        // Obtener los datos del cuerpo de la solicitud
        $data = json_decode($request->getContent(), true);
        error_log('Datos recibidos en el backend: ' . print_r($data, true));

        // Verificar si se recibieron los datos esperados
        if (!isset($data['titulo'], $data['descripcion'], $data['url'], $data['etiquetas'], $data['idCanal'])) {
            return new JsonResponse(['error' => 'Datos incompletos'], 400);
        }

        // Después de obtener $data del cuerpo de la solicitud
                $idCanal = $data['idCanal'];
        // Obtener el usuario
                $usuario = $usuarioRepository->findOneBy(['id' => $idCanal]);
        // Verificar si el usuario existe
                if (!$usuario) {
                    return new JsonResponse(['error' => 'Usuario no encontrado'], 404);
                }
        // Obtener el canal del usuario
                $canal = $usuario->getCanal();

        // Crear y persistir el nuevo video
        $video = new Video();
        $video->setTitulo($data['titulo']);
        $video->setDescripcion($data['descripcion']);
        $video->setUrl($data['url']);
        $video->setFechaPublicacion(new \DateTime());
        $video->setIdCanal($canal); // Supongamos que tienes una relación entre Video y Usuario

        $this->entityManager->persist($video);
        $this->entityManager->flush();

        // Crear y persistir las relaciones EtiquetaVideo
        foreach ($data['etiquetas'] as $etiquetaId) {
            $etiqueta = $etiquetaRepository->find($etiquetaId); // Asegúrate de tener un repositorio para Etiqueta

            if (!$etiqueta) {
                // Manejar el caso donde la etiqueta no se encuentra, lanzar una excepción, por ejemplo
                throw new \Exception("Etiqueta con ID $etiquetaId no encontrada");
            }

            $etiquetaVideo = new EtiquetaVideo();
            $etiquetaVideo->setIdVideo($video);
            $etiquetaVideo->setIdEtiqueta($etiqueta);

            // Guardar la relación en la base de datos
            $this->entityManager->persist($etiquetaVideo);
        }

        $this->entityManager->flush();

        return new JsonResponse(['mensaje' => 'Video almacenado con éxito'], 200);
    }
}