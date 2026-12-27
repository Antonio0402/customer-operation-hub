<?php

namespace App\Message;

final readonly class PingMessage {
    public function __construct(
        public string $note,
        public \DateTimeImmutable $dispatchedAt,
    ) {
        
    }
}