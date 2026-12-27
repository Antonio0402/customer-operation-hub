<?php

namespace App\Service;

use RuntimeException;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final readonly class GeminiEmbeddingClient
{
    private const string ENDPOINT = 
'https://generativelanguage.googleapis.com/v1beta/models/gemini-embedding-001:embedContent';
    private const int DIMENSIONS = 768;

    public function __construct(
        private HttpClientInterface $httpClient,
        #[Autowire('%env(GEMINI_API_KEY)%')]
        private string $apiKey
    ) {
    }

    public function embedDocument(string $text): array
    {
        if($this->apiKey === '') {
            throw new RuntimeException("GEMINI_API_KEY is not configured");
        }

        $response = $this->httpClient->request('POST', self::ENDPOINT, [
            'headers' => [
                'Content-Type' => 'application/json',
                'x-goog-api-key' => $this->apiKey,
            ],
            'json' => [
                'model' => 'models/gemini-embedding-001',
                'content' => [
                    'parts' => [['text' => $text]]
                ],
                'taskType' => 'RETRIEVAL_DOCUMENT',
                'outputDimensionality' => self::DIMENSIONS,
            ],
            'timeout' => 20.0
        ]);

        $data = $response->toArray();
        $values = $data['embedding']['values'] ?? null;

        if(!is_array($values) || count($values) !== self::DIMENSIONS) {
            throw new RuntimeException(sprintf(
                'Expected %d embedding dimensions, got %s',
                self::DIMENSIONS,
                is_array($values) ? (string) count($values) : 'null',
            ), 1);
        }

        return array_map(static fn (int|float $v): float => (float) $v, $values);
    }

}
