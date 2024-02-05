<?php

namespace App\Controller;

use App\Entity\Comentario;
use App\Repository\ComentarioRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/comentario')]
class ComentarioController extends AbstractController
{
    #[Route('', name: "api_comentario_list", methods: ["GET"])]
    public function list(ComentarioRepository $comentarioRepository):JsonResponse
    {
        $comentarios = $comentarioRepository->findAll();

        return $this->json($comentarios);
    }
    #[Route('/{id}', name: 'api_comentario_get_by_id', methods: ['GET'])]
    public function show(ComentarioRepository $comentarioRepository, int $id): JsonResponse
    {
        $comentarios = $comentarioRepository->findBy(["id"=>$id]);
        return $this->json($comentarios);
    }

    #[Route('', name: 'api_comentarios_create', methods: ['POST'])]
    public function create(ComentarioRepository $entityManager, Request $request,TurnoRepository $turnoRepository, TipoMonitorRepository $tipoMonitorRepository): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $monitor = new Monitor();
        $monitor->setNombre($data['nombre']);
        $monitor->setApellidos($data['apellidos']);
        $monitor->setDni($data['dni']);
        $monitor->setFechaNacimiento($data['fechaNacimiento']); //la fecha viene en formato 'd/m/Y'

        //Establecemos un turno o el turno por defecto
        if(isset($data['id_turno'])){
            $turno = $tipoMonitorRepository->find($data['id_turno']);
            $monitor->setTurno($turno);
        }else{
            $turnoPorDefecto = $turnoRepository->findAll();
            $monitor->setTurno($turnoPorDefecto[0]);
        }

        //Establecemos sus tipos
        if (isset($data['tipos']) && is_array($data['tipos'])) {
            foreach ($data['tipos'] as $tipoId) {
                $tipoMonitor = $tipoMonitorRepository->find($tipoId);
                if ($tipoMonitor instanceof TipoMonitor) {
                    $monitor->addTipo($tipoMonitor);
                }
            }
        }

        $entityManager->persist($monitor);
        $entityManager->flush();

        return $this->json(['message' => 'Monitor creado'], Response::HTTP_CREATED);
    }









}