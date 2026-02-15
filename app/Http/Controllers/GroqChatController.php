<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\GroqService;
use App\Http\Requests\ChatRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GroqChatController extends Controller
{
    protected $groqService;

    public function __construct(GroqService $groqService)
    {
        $this->groqService = $groqService;
    }

    /**
     * Send message to Groq AI (non-streaming)
     * 
     * @param ChatRequest $request
     * @return JsonResponse
     */
  public function chat(ChatRequest $request): JsonResponse
{
    try {
        $result = $this->groqService->sendMessage(
            message: $request->input('message'),
            sessionId: $request->input('session_id'),
            model: $request->input('model'),
            maxTokens: $request->input('max_tokens')
        );

        return response()->json([
            'success' => true,
            'data' => $result,
            'timestamp' => now()->toIso8601String(),
        ]);

    } catch (\Throwable $e) {
        Log::error('Groq Chat Error', [
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
}


    /**
     * Send message to Groq AI with streaming response
     * 
     * @param ChatRequest $request
     * @return StreamedResponse
     */
  public function chatStream(ChatRequest $request): StreamedResponse
{
    return response()->stream(function () use ($request) {
        try {
            foreach ($this->groqService->sendMessageStream(
                message: $request->input('message'),
                sessionId: $request->input('session_id'),
                model: $request->input('model'),
                maxTokens: $request->input('max_tokens'),
            ) as $chunk) {

                echo json_encode([
                    'success' => true,
                    'data' => $chunk,
                ]) . "\n";

                ob_flush();
                flush();
            }
        } catch (\Throwable $e) {
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage(),
            ]);
        }
    }, 200, [
        'Content-Type' => 'application/json',
        'Cache-Control' => 'no-cache',
        'X-Accel-Buffering' => 'no',
    ]);
}

    /**
     * Get available Groq models
     * 
     * @return JsonResponse
     */
    public function getModels(): JsonResponse
    {
        $models = $this->groqService->getAvailableModels();

        return response()->json([
            'success' => true,
            'data' => [
                'models' => $models
            ]
        ]);
    }

    /**
     * Clear conversation history for a session
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function clearHistory(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string'
        ]);

        $this->groqService->clearHistory($request->input('session_id'));

        return response()->json([
            'success' => true,
            'message' => 'Riwayat percakapan berhasil dihapus'
        ]);
    }

    /**
     * Get conversation history for a session
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getHistory(Request $request): JsonResponse
    {
        $request->validate([
            'session_id' => 'required|string'
        ]);

        $history = $this->groqService->getHistory($request->input('session_id'));

        return response()->json([
            'success' => true,
            'data' => [
                'session_id' => $request->input('session_id'),
                'history' => $history,
                'count' => count($history)
            ]
        ]);
    }

    /**
     * Health check endpoint
     * 
     * @return JsonResponse
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'service' => 'Groq Chat API',
            'status' => 'healthy',
            'version' => '1.0.0',
            'timestamp' => now()->toIso8601String()
        ]);
    }
}
