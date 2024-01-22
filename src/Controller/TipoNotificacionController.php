<?php

namespace App\Controller;

use App\Entity\TipoNotificacion;
use App\Repository\TipoNotificacionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/tipoNotificacion')]
class TipoNotificacionController extends AbstractController
{
    #[Route('', name: 'api_tipo_notificacion_list', methods: ['GET'])]
    public function list(TipoNotificacionRepository $tipoNotificacionRepository): JsonResponse
    {
        $tipoNotificacion = $tipoNotificacionRepository->findAll();

        return $this->json($tipoNotificacion);
    }


    #[Route('/{id}', name: 'api_tipo_notificacion_get_by_id', methods: ['GET'])]
    public function show(EntityManagerInterface $entityManager, int $id): JsonResponse
    {
        $tipos = $entityManager->getRepository(TipoNotificacion::class)->findBy(["id"=>$id]);
        return $this->json($tipos);
    }

    #[Route('', name: 'api_tipo_notificacion_create', methods: ['POST'])]
    public function create(EntityManagerInterface $entityManager, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Validar que la descripción existe y no está vacía
        if (!empty($data['nombre'])) {
            // Crear un nuevo objeto TipoNotificacion
            $tipoNotificacion = new TipoNotificacion();
            $tipoNotificacion->setNombre($data['nombre']);

            // Guardar el objeto en la base de datos
            $entityManager->persist($tipoNotificacion);
            $entityManager->flush();

            return $this->json(['message' => 'Tipo notificación creada'], Response::HTTP_CREATED);
        } else {
            return $this->json(['error' => 'El nombre no puede estar vacío'], Response::HTTP_BAD_REQUEST);
        }

    }

    #[Route('/{id}', name: 'api_$tipo_notificacion_update', methods: ['PUT'])]
    public function update(EntityManagerInterface $entityManager, Request $request, TipoNotificacion $tipoNotificacion): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        // Validar que el turno existe
        if (!$tipoNotificacion) {
            return $this->json(['error' => 'El tipo de notificación no existe'], Response::HTTP_NOT_FOUND);
        }

        // Validar que la descripción existe y no está vacía
        if (!empty($data['nombre'])) {
            // Actualizar los campos del tipo notificación
            $tipoNotificacion->setNombre($data['nombre']);

            // Guardar los cambios en la base de datos
            $entityManager->flush();

            return $this->json(['message' => 'Tipo notificación actualizada']);
        } else {
            return $this->json(['error' => 'El nombre no puede estar vacío'], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('/{id}', name: 'api_tipo_notificacion_delete', methods: ['DELETE'])]
    public function delete(EntityManagerInterface $entityManager,  TipoNotificacion $tipoNotificacion): JsonResponse
    {
        if(!$tipoNotificacion){
            $entityManager->remove($tipoNotificacion);
            $entityManager->flush();
        }

        return $this->json(['message' => 'Turno eliminado']);
    }



}
