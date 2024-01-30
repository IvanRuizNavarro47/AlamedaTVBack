<?php

namespace App\Controller;

use App\DTO\EtiquetaDTO;
use App\Entity\Etiqueta;
use App\Repository\CanalRepository;
use App\Repository\EtiquetaRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;

#[Route('/api/etiqueta')]

class EtiquetaController extends AbstractController
{

    #[Route('', name: "api_etiqueta_list", methods: ["GET"])]
    public function getEtiqueta(EtiquetaRepository $etiquetaRepository, SerializerInterface $serializer)
        {    try {
            $etiquetas = $etiquetaRepository->findAll();

            $etiquetasDTO = array_map(
                function (Etiqueta $etiqueta) {
                    return new EtiquetaDTO($etiqueta->getId(), $etiqueta->getNombre());
                },
                $etiquetas
            );

            $jsonData = $serializer->serialize($etiquetasDTO, 'json', [
                AbstractNormalizer::ATTRIBUTES => ['id', 'nombre'],
            ]);

            return new JsonResponse($jsonData, 200, [], true);
        } catch (\Exception $e) {
            // Captura la excepción y devuelve un mensaje de error
            return new JsonResponse(['error' => $e->getMessage()], 500);
        }
    }


    /**
    #[Route('', name: "api_etiqueta_list", methods: ["GET"])]
    public function list(EtiquetaRepository $etiquetaRepository):JsonResponse
    {
        $list = $etiquetaRepository->findAll();

        return $this->json($list);
    }
    */
}