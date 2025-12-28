<?php

namespace App\Services;

use Gemini\Laravel\Facades\Gemini;
use Gemini\Laravel\Testing\ClientFake;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    /**
     * Generate embedding for text using Gemini.
     *
     * @param  string  $text
     * @param  string|null  $model
     * @return array<int, float>
     */
    public function generateEmbedding(string $text, ?string $model = null): array
    {
        $model = $model ?? config('agents.embedding.model', 'text-embedding-004');

        try {
            $embeddingModel = Gemini::embeddingModel($model);
            $result = $embeddingModel->embedContent($text);

            return $result->embedding->values ?? [];
        } catch (\Exception $e) {
            Log::error('Error generating embedding', [
                'error' => $e->getMessage(),
                'text' => substr($text, 0, 100),
            ]);

            throw $e;
        }
    }

    /**
     * Generate analysis using Gemini generative model.
     *
     * @param  string  $text
     * @param  string|null  $model
     * @return string
     */
    public function generateAnalysis(string $text, ?string $model = null): string
    {
        $model = $model ?? config('agents.insight.model', 'gemini-2.0-flash');

        try {
            $generativeModel = Gemini::generativeModel($model);
            $result = $generativeModel->generateContent($text);

            return $result->text ?? '';
        } catch (\Exception $e) {
            Log::error('Error generating analysis', [
                'error' => $e->getMessage(),
                'text' => substr($text, 0, 100),
            ]);

            throw $e;
        }
    }

    /**
     * Stream analysis using Gemini generative model.
     *
     * @param  string  $text
     * @param  string|null  $model
     * @return \Generator
     */
    public function streamAnalysis(string $text, ?string $model = null): \Generator
    {
        $model = $model ?? config('agents.insight.model', 'gemini-2.0-flash');

        try {
            $generativeModel = Gemini::generativeModel($model);
            $stream = $generativeModel->streamGenerateContent($text);

            foreach ($stream as $chunk) {
                yield $chunk->text ?? '';
            }
        } catch (\Exception $e) {
            Log::error('Error streaming analysis', [
                'error' => $e->getMessage(),
                'text' => substr($text, 0, 100),
            ]);

            throw $e;
        }
    }
}

