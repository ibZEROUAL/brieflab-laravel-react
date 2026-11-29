<?php

namespace App\Services\Rag;

class ChunkingService
{
    /**
     * Create a new class instance.
     */

    private int $overlap;
    private int $chunkSize;

    public function __construct()
    {
        $this->chunkSize = config('rag.chunking.size');
        $this->overlap = config('rag.chunking.overlap');
    }


// these functions used for Structure-aware Chunking

    private function estimateTokens(string $text): int
    {
        $input_size = mb_strlen($text, 'UTF-8');

        return (int)ceil($input_size / 4);
    }


    private function splitSections(string $content): array
    {
        $sections = preg_split('/(?=^#{1,6}[ \t]+)/m', $content);

        $sections = array_map('trim', $sections);

        return array_values(
            array_filter($sections, fn($s) => $s !== '')
        );
    }


    private function splitParagraphs(string $content): array
    {
        $paragraphs = preg_split('/\R\s*\R/u', $content);

        $paragraphs = array_map('trim', $paragraphs);

        return array_values(
            array_filter($paragraphs, fn($p) => $p !== '')
        );
    }


    private function splitSentences(string $paragraph): array
    {
        $sentences = preg_split('/(?<=[.!?])\s+/u', $paragraph);

        $sentences = array_map('trim', $sentences);

        return array_values(
            array_filter($sentences, fn($s) => $s !== '')
        );
    }

    private function splitWords(string $text): array
    {
        return preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);
    }


    private function splitCharacters(string $text): array
    {
        return mb_str_split($text, $this->chunkSize * 4, 'UTF-8');
    }


    private function splitRecursively(string $text, int $level): array
    {

        $segments = [];

        if (mb_strlen(trim($text), 'UTF-8') == 0) return [];

        $nbTokens = $this->estimateTokens($text);

        if ($nbTokens <= $this->chunkSize) {
            return [$text];
        } else {

            if ($level >= 3) {
                return $this->splitCharacters($text);
            }

            $result = match ($level) {
                0 => $this->splitParagraphs($text),
                1 => $this->splitSentences($text),
                2 => $this->splitWords($text),
            };

            foreach ($result as $item) {
                $segments = array_merge($segments, $this->splitRecursively($item, $level + 1));
            }
        }

        return $segments;

    }


    private function mergeChunks(array $segments): array
    {
        if (empty($segments)) {
            return [];
        }

        $chunks = [];
        $currentChunk = '';

        foreach ($segments as $segment) {

            $candidate = trim($currentChunk . ' ' . $segment);

            if ($this->estimateTokens($candidate) <= $this->chunkSize) {
                $currentChunk = $candidate;
            } else {
                $chunks[] = $currentChunk;
                $currentChunk = $segment;
            }
        }

        $chunks[] = $currentChunk;

        return $chunks;
    }


    private function applyOverlap(array $chunks): array
    {
        if (empty($chunks)) return [];

        $previous = $chunks[0];
        $newChunks = array_slice($chunks, 1);
        $chunksWithAdaptatifOverlap = [$previous];

        foreach ($newChunks as $chunk) {

            $originalChunk = $chunk;

            // Calculer l'espace disponible en caractères
            $diff = ($this->chunkSize * 4) - mb_strlen($chunk, 'UTF-8') - 1;

            // Calculer la taille de l'overlap adaptatif
            $overlapSize = min($diff,$this->overlap * 4,mb_strlen($previous, 'UTF-8'));

            // Ajouter l'overlap si possible
            if ($overlapSize > 0) {

                $overlapText = mb_substr($previous,-$overlapSize,null,'UTF-8');

                $chunk = $overlapText . ' ' . $chunk;
            }

            $chunksWithAdaptatifOverlap[] = $chunk;

            $previous = $originalChunk;
        }

        return $chunksWithAdaptatifOverlap;
    }


    public function chunk(string $content): array
    {
        if (trim($content) === '') return [];

        $sections = $this->splitSections($content);
        $chunks = [];

        foreach ($sections as $section) {

            $segments = $this->splitRecursively($section, 0);

            $mergedChunks = $this->mergeChunks($segments);

            $overlappedChunks = $this->applyOverlap($mergedChunks);

            $chunks = array_merge($chunks, $overlappedChunks);
        }

        return $chunks;
    }


}
