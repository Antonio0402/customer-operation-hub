<?php

namespace App\Message;

final readonly class ProcessDocumentMessage
{
    public function __construct(
        public int $documentId,
        public string $rawText
    ) {
    }
}
