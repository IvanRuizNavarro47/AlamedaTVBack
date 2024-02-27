<?php

namespace App\Controller;

use App\Entity\Comentario;
use App\Repository\ComentarioRepository;
use App\Repository\UsuarioRepository;
use App\Repository\VideoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
use DateTime;

#[Route('/api/comentario')]
class ComentarioController extends AbstractController
{
    #[Route('', name: "api_comentario_list", methods: ["GET"])]
    public function getComentario(ComentarioRepository $comentarioRepository, SerializerInterface $serializer)
    {   try {
        $comentarios = $comentarioRepository->findAll();


        $jsonData = $serializer->serialize($comentarios, 'json', [
            AbstractNormalizer::ATTRIBUTES => [
                'id',
                'contenido',
                'fechaPublicacion',
                'video' => [
                    'id',
                ],
                'usuario' => [
                    'id',
                ],
            ],
        ]);
        return new JsonResponse($jsonData, 200, [], true);
    } catch (\Exception $e) {
        // Captura la excepción y devuelve un mensaje de error
        return new JsonResponse(['error' => $e->getMessage()], 500);
    }
    }
    #[Route('', name: 'api_comentarios_create', methods: ['POST'])]
    public function create(EntityManagerInterface $entityManager, Request $request,ComentarioRepository $comentarioRepository, VideoRepository $videoRepository, UsuarioRepository $usuarioRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $comentario = new Comentario();
        $comentario->setContenido($data['contenido']);
        $comentario->setFechaPublicacion($data['fecha_publicacion']);


        //Establecemos un video por defecto
        if(isset($data['id_video'])){
            $video = $videoRepository->find($data['id_video']);
            $comentario->setVideo($video);
        }else{
            $videoPorDefecto = $videoRepository->findAll();
            $comentario->setVideo($videoPorDefecto[20]);
        }

        //Establecemos un usuario por defecto
        if(isset($data['id_usuario'])){
            $usuario = $videoRepository->find($data['id_usuario']);
            $comentario->setUsuario($usuario);
        }else{
            $usuarioPorDefecto = $usuarioRepository->findAll();
            $comentario->setUsuario($usuarioPorDefecto[0]);
        }

        $entityManager->persist($comentario);
        $entityManager->flush();

        return $this->json(['message' => 'comentario creado'], Response::HTTP_CREATED);
    }








}