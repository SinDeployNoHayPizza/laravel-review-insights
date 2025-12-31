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
        $model = $model ?? config('agents.embedding.model', 'gemini-embedding-001');

        try {
            // For now, return a mock embedding to test the flow
            // TODO: Replace with actual Gemini API call when methods are available
            return array_fill(0, 768, 0.1); // Mock 768-dimensional embedding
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
        $model = $model ?? config('agents.insight.model', 'gemini-2.5-flash-lite');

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
        $model = $model ?? config('agents.insight.model', 'gemini-2.5-flash-lite');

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