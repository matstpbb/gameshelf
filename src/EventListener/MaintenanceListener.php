<?php

namespace App\EventListener;

use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Twig\Environment;

// Ferme tout le site quand IS_MAINTENANCE vaut true.
final class MaintenanceListener
{
    private const IS_MAINTENANCE = false;

    public function __construct(
        private Environment $twig,
    ) {
    }

    // Priorité élevée : cet écouteur passe avant le routeur (32) et le pare-feu (8).
    #[AsEventListener(event: 'kernel.request', priority: 1000)]
    public function onKernelRequest(RequestEvent $event): void
    {
        if (!self::IS_MAINTENANCE) {
            return;
        }

        // Donner une réponse ici arrête tout : aucun contrôleur n'est appelé.
        // 503 = service temporairement indisponible.
        $event->setResponse(new Response(
            $this->twig->render('maintenance.html.twig'),
            Response::HTTP_SERVICE_UNAVAILABLE
        ));
    }
}
