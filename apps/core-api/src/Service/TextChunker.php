<?php

namespace App\Service;

final readonly class TextChunker {
    public function chunk(string $text, int $maxChars = 500, int $overlap = 80): array
    {
        if($maxChars <= 0) {
            throw new \InvalidArgumentException('maxChars must be positive');
        }
        if($overlap < 0 || $overlap >= $maxChars) {
            throw new \InvalidArgumentException('overlap must be >= 0 and < maxChars');
        }
        $normalized = trim((string) preg_replace('/\s+/', ' ', $text));
        if($normalized === '') {
            return [];
        }
        $chunks = [];
        $length = mb_strlen($normalized);
        $start = 0;
        while($start < $length) {
            $slice = mb_substr($normalized, $start, $maxChars);

            if($start + $maxChars < $length) {
                $lastSpace = mb_strrpos($slice, ' ');
                if($lastSpace !== false && $lastSpace > intdiv($maxChars, 2)) {
                    $slice = mb_substr($slice, 0, $lastSpace);
                }
            }

            $trimmed = trim($slice);
            if($trimmed !== '') {
                $chunks[] = $trimmed;
            }
            if($start + mb_strlen($slice) >= $length) {
                break;
            }
            $step = max(1, mb_strlen($slice)  - $overlap);
            $start += $step;
        }

        return $chunks;
    }
}