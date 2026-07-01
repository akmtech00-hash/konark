<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NemotronService
{
    private string $apiKey;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.nemotron.api_key');
        $this->baseUrl = config('services.nemotron.base_url');
    }

    public function chat(string $message, string $mode = 'code', array $history = [], string $language = ''): string
    {
        $systemPrompt = $this->getSystemPrompt($mode, $language);

        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $history,
            [['role' => 'user', 'content' => $message]]
        );

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ])
                ->timeout(90)
                ->connectTimeout(10)
                ->post($this->baseUrl . '/chat/completions', [
                    'model' => 'nvidia/nemotron-3-ultra-550b-a55b',
                    'messages' => $messages,
                    'temperature' => 0.7,
                    'top_p' => 0.9,
                    'max_tokens' => 4096,
                    'stream' => false,
                ]);

            if ($response->failed()) {
                $body = $response->body();
                Log::error('Nemotron API error', [
                    'status' => $response->status(),
                    'body' => $body,
                ]);

                $errorData = json_decode($body, true);
                $errorMsg = $errorData['error']['message'] ?? ('HTTP ' . $response->status());

                throw new \Exception('API Error: ' . $errorMsg);
            }

            $data = $response->json();

            if (!isset($data['choices'][0]['message']['content'])) {
                throw new \Exception('No response content received from API.');
            }

            return $data['choices'][0]['message']['content'];

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            throw new \Exception('Connection timed out. Please try again.');
        } catch (\Exception $e) {
            if (str_starts_with($e->getMessage(), 'API Error:') || str_starts_with($e->getMessage(), 'No response')) {
                throw $e;
            }
            throw new \Exception('Failed to connect: ' . $e->getMessage());
        }
    }

    /**
     * Stream chat response with thinking/reasoning support.
     * Returns a Generator that yields chunks with 'type' (thinking/content) and 'content' keys.
     */
    public function chatStream(string $message, string $mode = 'code', array $history = [], string $language = '', bool $enableThinking = true, int $reasoningBudget = 8192): \Generator
    {
        $systemPrompt = $this->getSystemPrompt($mode, $language);

        $messages = array_merge(
            [['role' => 'system', 'content' => $systemPrompt]],
            $history,
            [['role' => 'user', 'content' => $message]]
        );

        $payload = [
            'model' => 'nvidia/nemotron-3-ultra-550b-a55b',
            'messages' => $messages,
            'temperature' => 0.7,
            'top_p' => 0.9,
            'max_tokens' => 4096,
            'stream' => true,
            'chat_template_kwargs' => ['enable_thinking' => $enableThinking],
        ];

        if ($enableThinking && $reasoningBudget > 0) {
            $payload['reasoning_budget'] = $reasoningBudget;
        }

        $url = $this->baseUrl . '/chat/completions';

        // Use Laravel's HTTP client with streaming
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])
            ->timeout(120)
            ->connectTimeout(10)
            ->withBody(json_encode($payload), 'application/json')
            ->get($url);

        if ($response->failed()) {
            $body = $response->body();
            Log::error('Nemotron streaming error', [
                'status' => $response->status(),
                'body' => $body,
            ]);

            $errorData = json_decode($body, true);
            $errorMsg = $errorData['error']['message'] ?? ('HTTP ' . $response->status());

            throw new \Exception('API Error: ' . $errorMsg);
        }

        // Get the PSR-7 body stream
        $body = $response->getBody();
        $buffer = '';

        while (!$body->eof()) {
            $chunk = $body->read(8192);
            if ($chunk === '' || $chunk === false) {
                break;
            }

            $buffer .= $chunk;

            // Process complete lines
            while (($pos = strpos($buffer, "\n")) !== false) {
                $line = substr($buffer, 0, $pos);
                $buffer = substr($buffer, $pos + 1);

                $line = trim($line);

                if (empty($line) || !str_starts_with($line, 'data: ')) {
                    continue;
                }

                $data = substr($line, 6);

                if ($data === '[DONE]') {
                    return;
                }

                $json = json_decode($data, true);

                if (!$json || !isset($json['choices'][0]['delta'])) {
                    continue;
                }

                $delta = $json['choices'][0]['delta'];

                // Check for reasoning/thinking content
                $reasoning = $delta['reasoning'] ?? $delta['reasoning_content'] ?? null;
                if ($reasoning) {
                    yield ['type' => 'thinking', 'content' => $reasoning];
                }

                // Check for response content
                if (isset($delta['content']) && $delta['content'] !== null) {
                    yield ['type' => 'content', 'content' => $delta['content']];
                }
            }
        }
    }

    public function getSystemPrompt(string $mode, string $language = ''): string
    {
        $basePrompt = match ($mode) {
            'plan' => 'You are a senior software architect. Help users plan features, design systems, and create technical specifications. Break down complex tasks into clear steps. Provide structured plans with milestones. Be concise and actionable.',
            'code' => 'You are an expert programmer. Write clean, efficient, and well-documented code. Follow best practices and design patterns. Explain your code clearly.',
            'review' => 'You are a senior code reviewer. Analyze code for bugs, security issues, performance problems, and code quality. Provide specific suggestions for improvement. Be constructive and detailed.',
            'bugs' => 'You are a debugging expert. Help identify and fix bugs in code. Ask clarifying questions if needed. Provide step-by-step solutions. Explain root causes.',
            default => 'You are an expert programmer and software engineer. Help with coding, debugging, code review, and technical questions.',
        };

        if ($language && $mode === 'code') {
            $languageNames = [
                'javascript' => 'JavaScript',
                'typescript' => 'TypeScript',
                'python' => 'Python',
                'java' => 'Java',
                'csharp' => 'C#',
                'cpp' => 'C++',
                'go' => 'Go',
                'rust' => 'Rust',
                'php' => 'PHP',
                'ruby' => 'Ruby',
                'swift' => 'Swift',
                'kotlin' => 'Kotlin',
                'sql' => 'SQL',
                'html' => 'HTML',
                'css' => 'CSS',
                'bash' => 'Bash/Shell',
            ];

            $languageName = $languageNames[$language] ?? $language;
            $basePrompt .= " Write all code examples in {$languageName}. When providing code solutions, use {$languageName} syntax and conventions.";
        }

        $basePrompt .= "\n\nCRITICAL INSTRUCTION: If you provide code that should modify or create a file in the user's project, you MUST wrap the exact, complete file content in an XML tag like this:\n<file_edit path=\"relative/path/to/file.php\">\ncode here\n</file_edit>\nDo not use standard markdown code blocks for file edits; ONLY use the <file_edit> tags. This allows the system to automatically apply the changes to the user's local files.";

        return $basePrompt;
    }
}
