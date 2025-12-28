<?php

namespace App\Http\Controllers\Api\V1;

use App\Agents\EmbeddingGenerator;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\AnalyzeRequest;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\StreamedResponse;
use Illuminate\Support\Facades\Log;

class PublicAnalysisController extends Controller
{
    public function __construct(
        private readonly GeminiService $geminiService,
        private readonly EmbeddingGenerator $embeddingGenerator
    ) {
    }

    /**
     * Analyze text synchronously (public endpoint, does not store data).
     */
    public function analyze(AnalyzeRequest $request): JsonResponse
    {
        try {
            $text = $request->validated()['text'];

            // Generate embedding
            $embedding = $this->geminiService->generateEmbedding($text);

            // Generate analysis
            $analysis = $this->geminiService->generateAnalysis($text);

            return response()->json([
                'embedding' => [
                    'dimension' => count($embedding),
                    'sample' => array_slice($embedding, 0, 5), // First 5 values as sample
                ],
                'analysis' => $analysis,
            ]);
        } catch (\Exception $e) {
            Log::error('Error in public analysis', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => [
                    'message' => 'Error analyzing text',
                    'code' => 'ANALYSIS_ERROR',
                ],
            ], 500);
        }
    }

    /**
     * Analyze text with streaming (public endpoint, does not store data).
     */
    public function analyzeStream(AnalyzeRequest $request): StreamedResponse
    {
        $text = $request->validated()['text'];

        return response()->stream(function () use ($text) {
            try {
                $stream = $this->geminiService->streamAnalysis($text);

                foreach ($stream as $chunk) {
                    echo "data: ".json_encode(['chunk' => $chunk])."\n\n";
                    ob_flush();
                    flush();
                }

                echo "data: ".json_encode(['done' => true])."\n\n";
                ob_flush();
                flush();
            } catch (\Exception $e) {
                Log::error('Error in public analysis stream', [
                    'error' => $e->getMessage(),
                ]);

                echo "data: ".json_encode([
                    'error' => [
                        'message' => 'Error analyzing text',
                        'code' => 'ANALYSIS_ERROR',
                    ],
                ])."\n\n";
                ob_flush();
                flush();
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }
}
