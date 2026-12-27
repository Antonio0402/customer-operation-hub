<?php

namespace App\MessageHandler;

use App\Message\PingMessage;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class PingMessageHandler
{
    public function __construct(
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(PingMessage $message): void
    {
        $this->logger->info('Handled PingMessage', [
            'note' => $message->note,
            'dispatched_at' => $message->dispatchedAt->format(\DateTimeInterface::ATOM),
        ]);
    }
}
