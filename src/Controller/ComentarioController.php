<?php

namespace App\Controller;

use App\Entity\Comentario;
use App\Repository\ComentarioRepository;
use App\Repository\UsuarioRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;

#[Route('/api/comentario')]
class ComentarioController extends AbstractController
{
    #[Route('', name: 'api_comentario_list', methods: ['GET'])]
    public function list(ComentarioRepository $comentarioRepository, SerializerInterface $serializer): JsonResponse
    {
        // Obtén la lista de usuarios desde el repositorio
        $comentarios = $comentarioRepository->findAll();

        // Serializa la lista de usuarios
        $jsonContent = $serializer->serialize($comentarios, 'json', [
            'circular_reference_handler' => function ($object) {
                return $object->getId();
            }
        ]);

        // Devuelve la respuesta JSON
        return new JsonResponse($jsonContent, 200, [], true);
    }
    #[Route('', name: 'api_comentarios_create', methods: ['POST'])]
    public function create(ComentarioRepository $entityManager, Request $request,ComentarioRepository $comentarioRepository, UsuarioRepository $usuarioRepository, VideoRepository $videoRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $comentario = new Comentario();
        $comentario->setContenido($data['contenido']);
        $comentario->setFechaPublicacion($data['fechaPublicacion']); //la fecha viene en formato 'd/m/Y'

        //Establecemos un usuario o el usuario por defecto
        if(isset($data['id_usuario'])){
            $usuario = $usuarioRepository->find($data['id_usuario']);
            $comentario->setUsuario($usuario);
        }else{
            $usuarioPorDefecto = $usuarioRepository->findAll();
            $comentario->setUsuario($usuarioPorDefecto[2]);
        }

        //Establecemos un video o el video por defecto
        if(isset($data['id_video'])){
            $video = $videoRepository->find($data['id_video']);
            $comentario->setVideo($video);
        }else{
            $videoPorDefecto = $videoRepository->findAll();
            $comentario->setVideo($videoPorDefecto[14]);
        }

        $entityManager->persist($comentario);
        $entityManager->flush();

        return $this->json(['message' => 'comentario creado'], Response::HTTP_CREATED);
    }









}