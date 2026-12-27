<?php

namespace App\MessageHandler;

use App\Entity\DocumentChunk;
use App\Enum\DocumentStatus;
use App\Message\ProcessDocumentMessage;
use App\Repository\DocumentRepository;
use App\Service\GeminiEmbeddingClient;
use App\Service\TextChunker;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ProcessDocumentMessageHandler
{
    public function __construct(
        private DocumentRepository $documentRepository,
        private EntityManagerInterface $entityManager,
        private Connection $connection,
        private TextChunker $chunker,
        private GeminiEmbeddingClient $embeddingClient,
        private LoggerInterface $logger
    ) {
    }

    public function __invoke(ProcessDocumentMessage $message): void
    {
        $document = $this->documentRepository->find($message->documentId);
        if($document === null) {
            $this->logger->warning('Document not found for ingestion', [
                'document_id' => $message->documentId,
            ]);

            return;
        }

        $document->setStatus(DocumentStatus::Processing);
        $document->setErrorMessage(null);
        $this->entityManager->flush();
        try {
            $textChunks = $this->chunker->chunk($message->rawText);
            if ($textChunks === []) {
                throw new \RuntimeException('No text content remained after chunking.');
            }

            // Call external API before DB writes to avoid holding locks during HTTP latency.
            $vectors = [];
            foreach ($textChunks as $text) {
                $vectors[] = $this->embeddingClient->embedDocument($text);
            }

            $this->connection->executeStatement(
                'DELETE FROM document_chunk WHERE document_id = :docId',
                ['docId' => $document->getId()],
            );

            $entities = [];
            foreach ($textChunks as $index => $text) {
                $chunk = new DocumentChunk(
                    document: $document,
                    chunkIndex: $index,
                    content: $text,
                    tokenCount: str_word_count($text),
                    metadata: ['source' => 'sample_async_ingest'],
                );
                $this->entityManager->persist($chunk);
                $entities[] = $chunk;
            }

            $this->entityManager->flush();

            foreach ($entities as $index => $chunk) {
                $vectorLiteral = '[' . implode(',', $vectors[$index]) . ']';
                $this->connection->executeStatement(
                    'UPDATE document_chunk SET embedding = CAST(:embedding AS vector) WHERE id = :id',
                    ['embedding' => $vectorLiteral, 'id' => $chunk->getId()],
                );
            }

            $document->setStatus(DocumentStatus::Indexed);
            $this->entityManager->flush();

            $this->logger->info('Indexed document chunks', [
                'document_id' => $document->getId(),
                'chunk_count' => count($entities),
            ]);
        } catch (\Throwable $e) {
            // Use DBAL directly in case the EntityManager was closed by a DB error.
            $this->connection->executeStatement(
                'UPDATE document SET status = :status, error_message = :error, updated_at = NOW() WHERE id =     
                            :id',
                [
                    'status' => DocumentStatus::Failed->value,
                    'error' => mb_substr($e->getMessage(), 0, 1000),
                    'id' => $message->documentId,
                ],
            );

            throw $e;
        }
    }
}
