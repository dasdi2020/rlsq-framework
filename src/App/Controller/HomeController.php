<?php

declare(strict_types=1);

namespace App\Controller;

use RLSQ\Controller\AbstractController;
use RLSQ\Controller\Attribute\Route;
use RLSQ\HttpFoundation\JsonResponse;
use RLSQ\HttpFoundation\Request;
use RLSQ\HttpFoundation\Response;
use RLSQ\OpenApi\Attribute\ApiRoute;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home', methods: ['GET'])]
    #[ApiRoute(summary: 'Page d\'accueil', tags: ['App'])]
    public function index(): Response
    {
        return $this->json([
            'message' => 'Bienvenue sur RLSQ-FRAM !',
            'framework' => 'RLSQ-FRAM',
            'version' => '1.0.0',
            'docs' => [
                'swagger' => '/api/docs',
                'openapi' => '/api/openapi.json',
                'graphiql' => '/graphiql',
                'welcome' => '/_welcome',
            ],
        ]);
    }

    #[Route('/api/health', name: 'health', methods: ['GET'])]
    #[ApiRoute(summary: 'Health check', tags: ['App'])]
    public function health(): JsonResponse
    {
        return $this->json([
            'status' => 'ok',
            'php' => PHP_VERSION,
            'timestamp' => time(),
        ]);
    }
}
