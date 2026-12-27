<?php

namespace App\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ApiHealthController extends AbstractController
{
    #[Route('/api/health', name: 'api_health', methods: ['GET'])]
    public function __invoke(
        Connection $connection,
        #[Autowire('%env(REDIS_URL)%')]
        string $redisUrl,
    ): JsonResponse
    {
        $dbOk = (int) $connection->fetchOne('SELECT 1') === 1;
        $pgvectorVersion = $connection->fetchOne(
            "SELECT extversion FROM pg_extension WHERE extname = 'vector'"
        );

        $redisParts = parse_url($redisUrl);
        $redis = new \Redis();
        $redis->connect(
            $redisParts['host'] ?? '127.0.0.1',
            (int) ($redisParts['port'] ?? '6379'),
            1.5
        );
        $redisOk = $redis->ping() !== false;

        return $this->json([
            'status' => ($dbOk && $pgvectorVersion !== false && $redisOk) ? 'ok' : 'degraded',
            'database' => $dbOk,
            'pgvector' => $pgvectorVersion ?: null,
            'redis' => $redisOk,
        ]);
    }
    
}
