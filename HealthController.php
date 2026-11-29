<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page d'accueil (redirige vers la messagerie, puis vers la connexion si besoin)
 * et point de contrôle pour Render (healthCheckPath).
 * Le contrôle de santé n'accède volontairement pas à la base de données : un compute
 * Neon en veille le ferait échouer et provoquerait des redémarrages inutiles.
 */
final class HealthController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET', 'HEAD'])]
    public function home(): RedirectResponse
    {
        return $this->redirectToRoute('app_messages');
    }

    #[Route('/health', name: 'app_health', methods: ['GET', 'HEAD'])]
    public function health(): JsonResponse
    {
        return new JsonResponse(['status' => 'ok'], 200, ['Cache-Control' => 'no-store']);
    }
}
