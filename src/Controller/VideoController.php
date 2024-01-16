<?php

namespace App\Controller;

use App\Repository\CanalRepository;
use App\Repository\VideoRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/video')]
class VideoController extends AbstractController
{

    #[Route('', name: "api_video_list", methods: ["GET"])]
    public function list(VideoRepository $videoRepository):JsonResponse
    {
        $list = $videoRepository->findAll();

        return $this->json($list);
    }

}