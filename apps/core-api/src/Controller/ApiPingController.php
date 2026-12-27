<?php

namespace App\Controller;

use App\Dto\PingRequest;
use App\Message\PingMessage;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Response;

final class ApiPingController extends AbstractController {
    #[Route('/api/ping', name: 'api_ping', methods: ['POST'])]
    public function __invoke(
        #[MapRequestPayload]
        PingRequest $request,
        MessageBusInterface $bus
    ): JsonResponse
    {
        $bus->dispatch(new PingMessage(
            note: $request->note,
            dispatchedAt: new \DateTimeImmutable(),
        ));
        return $this->json(
            ['queued' => true, 'note' => $request->note],
            Response::HTTP_ACCEPTED
        );
    }
}