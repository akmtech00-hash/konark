<?php

namespace App\Http\Controllers;

use App\Services\NemotronService;
use App\Services\ProjectContextService;
use App\Models\Project;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;

class ChatStreamController extends Controller
{
    public function stream(Request $request, NemotronService $service, ProjectContextService $projectContextService): StreamedResponse
    {
        Log::info('Stream endpoint hit', $request->all());

        $message = (string) ($request->input('message') ?? '');
        $mode = (string) ($request->input('mode') ?? 'code');
        $history = $request->input('history') ?? [];
        $language = (string) ($request->input('language') ?? '');
        $model = (string) ($request->input('model') ?? config('services.nemotron.default_model'));
        $showThinking = (bool) ($request->input('showThinking') ?? true);
        $images = $request->input('images') ?? [];
        $projectId = $request->input('project_id');

        $modelConfig = config('services.nemotron.models.' . $model);
        if (!$modelConfig) {
            $model = config('services.nemotron.default_model');
            $modelConfig = config('services.nemotron.models.' . $model);
        }

        $systemPrompt = $service->getSystemPrompt($mode, $language);

        if ($projectId) {
            $project = Project::find($projectId);
            if ($project) {
                $context = $projectContextService->getContext($project, $message);
                if (!empty($context)) {
                    $systemPrompt .= "\n\n=== PROJECT CONTEXT ===\n" . $context . "\n========================\nUse the above project context to answer the user's request accurately.";
                }
            }
        }

        $userContent = $message;
        if (!empty($images)) {
            $userContent = [['type' => 'text', 'text' => $message]];
            foreach ($images as $img) {
                $userContent[] = $img;
            }
        }

        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $history,
            [['role' => 'user', 'content' => $userContent]]
        );

        $payload = [
            'model' => $model,
            'messages' => $messages,
            'temperature' => $modelConfig['temperature'],
            'top_p' => $modelConfig['top_p'],
            'max_tokens' => $modelConfig['max_tokens'],
            'stream' => true,
        ];

        if ($showThinking) {
            $thinkingType = $modelConfig['thinking_type'];
            match ($thinkingType) {
                'budget' => $payload['chat_template_kwargs'] = ['enable_thinking' => true],
                'effort' => $payload['reasoning_effort'] = 'high',
                'toggle' => $payload['chat_template_kwargs'] = ['thinking' => true],
                default => null,
            };
        }

        $apiKey = config('services.nemotron.api_key');
        $url = config('services.nemotron.base_url') . '/chat/completions';

        $headers = [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'X-Accel-Buffering' => 'no',
        ];

        $response = new StreamedResponse(function () use ($payload, $apiKey, $url) {
            // Disable output buffering for real-time streaming
            while (ob_get_level()) {
                ob_end_clean();
            }
            ignore_user_abort(false);
            set_time_limit(120);
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $apiKey,
                    'Content-Type: application/json',
                ],
                CURLOPT_RETURNTRANSFER => false,
                CURLOPT_TIMEOUT        => 120,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_NOPROGRESS     => true,
                CURLOPT_WRITEFUNCTION  => function ($ch, $chunk) {
                    $lines = explode("\n", $chunk);

                    foreach ($lines as $line) {
                        $line = trim($line);

                        if (empty($line) || !str_starts_with($line, 'data: ')) {
                            continue;
                        }

                        $data = substr($line, 6);

                        if ($data === '[DONE]') {
                            echo "data: [DONE]\n\n";
                            if (ob_get_level() > 0) ob_flush();
                            flush();
                            continue;
                        }

                        $json = json_decode($data, true);

                        if (!$json || !isset($json['choices'][0]['delta'])) {
                            continue;
                        }

                        $delta = $json['choices'][0]['delta'];

                        $reasoning = $delta['reasoning'] ?? $delta['reasoning_content'] ?? null;
                        if ($reasoning) {
                            $out = json_encode(['type' => 'thinking', 'content' => $reasoning]);
                            echo "data: {$out}\n\n";
                            if (ob_get_level() > 0) ob_flush();
                            flush();
                        }

                        if (isset($delta['content']) && $delta['content'] !== null) {
                            $out = json_encode(['type' => 'content', 'content' => $delta['content']]);
                            echo "data: {$out}\n\n";
                            if (ob_get_level() > 0) ob_flush();
                            flush();
                        }
                    }

                    return strlen($chunk);
                },
            ]);

            curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);

            if ($httpCode >= 400) {
                $err = json_encode(['error' => 'API Error: HTTP ' . $httpCode]);
                echo "data: {$err}\n\n";
                if (ob_get_level() > 0) ob_flush();
                flush();
            }
        }, 200, $headers);

        return $response;
    }
}