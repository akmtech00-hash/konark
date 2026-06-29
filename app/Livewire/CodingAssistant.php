<?php

namespace App\Livewire;

use App\Services\NemotronService;
use Livewire\Component;

class CodingAssistant extends Component
{
    public string $message = '';
    public string $mode = 'code';
    public string $language = '';
    public string $selectedModel = '';
    public array $messages = [];
    public bool $loading = false;
    public bool $isEnhancing = false;
    public ?string $error = null;

    // Chat History
    public ?int $sessionId = null;
    public string $sessionToken = '';

    // Edit functionality
    public int $editingIndex = -1;
    public string $editingContent = '';

    // Status tracking
    public string $statusMessage = '';
    public float $startTime = 0;

    // Streaming support
    public string $streamingContent = '';
    public bool $isStreaming = false;

    // Thinking/reasoning support
    public string $thinkingContent = '';
    public string $responseContent = '';
    public bool $isThinking = false;
    public bool $showThinking = true;
    public string $streamingMessageId = '';

    public array $modes = [
        'code' => ['label' => 'Write Code', 'icon' => 'code'],
        'review' => ['label' => 'Code Review', 'icon' => 'review'],
        'bugs' => ['label' => 'Debug Bugs', 'icon' => 'bugs'],
        'plan' => ['label' => 'Create Plan', 'icon' => 'plan'],
    ];

    public array $languages = [
        '' => 'Auto-detect',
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

    public function mount(): void
    {
        $this->sessionToken = session()->getId();
        $sessionId = request()->query('session');

        if ($sessionId) {
            $query = \App\Models\ChatSession::where('id', $sessionId);
            if (auth()->check()) {
                $query->where('user_id', auth()->id());
            } else {
                $query->where('session_token', $this->sessionToken)->whereNull('user_id');
            }
            
            $chatSession = $query->first();

            if ($chatSession) {
                $this->sessionId = $chatSession->id;
                $dbMessages = $chatSession->messages()->orderBy('id', 'asc')->get();
                $this->messages = [];
                foreach ($dbMessages as $msg) {
                    $this->messages[] = [
                        'id' => $msg->id,
                        'role' => $msg->role,
                        'content' => $msg->content,
                        'mode' => $msg->mode,
                        'language' => $msg->language,
                        'thinking' => $msg->thinking_content,
                    ];
                }
            }
        }
    }

    public function boot(): void
    {
        if (empty($this->selectedModel)) {
            $this->selectedModel = config('services.nemotron.default_model');
        }
    }

    public function getModelsProperty(): array
    {
        return config('services.nemotron.models', []);
    }

    public function getModelConfigProperty(): ?array
    {
        return config('services.nemotron.models.' . $this->selectedModel);
    }

    public function getModelThinkingTypeProperty(): string
    {
        return $this->modelConfig['thinking_type'] ?? 'none';
    }

    public function send(): void
    {
        // If we're in edit mode, handle differently
        if ($this->editingIndex >= 0) {
            $this->handleEdit();
            return;
        }

        $this->validate([
            'message' => 'required|string|min:1|max:4000',
        ]);

        $userMessage = $this->message;

        if (!$this->sessionId) {
            $title = mb_substr($userMessage, 0, 50) . (mb_strlen($userMessage) > 50 ? '...' : '');
            $chatSession = \App\Models\ChatSession::create([
                'session_token' => $this->sessionToken,
                'user_id' => auth()->id(),
                'title' => $title,
            ]);
            $this->sessionId = $chatSession->id;
            // Add query param to URL to persist session on reload
            $this->dispatch('updateUrl', ['session' => $this->sessionId]);
            $this->dispatch('sessionCreated');
        }

        $dbMsg = \App\Models\ChatMessage::create([
            'chat_session_id' => $this->sessionId,
            'role' => 'user',
            'content' => $userMessage,
            'mode' => $this->mode,
            'language' => $this->language,
        ]);

        $this->messages[] = [
            'id' => $dbMsg->id,
            'role' => 'user',
            'content' => $userMessage,
            'mode' => $this->mode,
            'language' => $this->language,
        ];
        $this->message = '';
        $this->loading = true;
        $this->error = null;
        $this->startTime = microtime(true);
        $this->statusMessage = $this->getInitialStatusMessage();
        $this->thinkingContent = '';
        $this->responseContent = '';

        // Dispatch event to start streaming from JavaScript
        $this->dispatch('startStream', [
            'message' => $userMessage,
            'mode' => $this->mode,
            'history' => array_map(fn($msg) => [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ], array_slice($this->messages, 0, -1)),
            'language' => $this->language,
            'model' => $this->selectedModel,
            'showThinking' => $this->showThinking,
        ]);
    }

    public function enhancePrompt(NemotronService $service): void
    {
        if (empty(trim($this->message))) {
            return;
        }

        $this->isEnhancing = true;
        $this->error = null;

        try {
            $systemPrompt = "You are an expert prompt engineer. Your task is to take the user's input and rewrite it into a highly concise, token-optimized prompt for an LLM. Remove all fluff, pleasantries, and unnecessary words. Keep the exact technical intent and requirements. Respond ONLY with the enhanced prompt text, nothing else.";
            
            $enhanced = $service->chat(
                $this->message,
                'code',
                [['role' => 'user', 'content' => $systemPrompt]],
                ''
            );

            // Clean up any quotes if the model wraps it
            $enhanced = trim($enhanced, " \t\n\r\0\x0B\"'");
            
            $this->message = $enhanced;
        } catch (\Exception $e) {
            $this->error = "Failed to enhance prompt: " . $e->getMessage();
        } finally {
            $this->isEnhancing = false;
        }
    }

    public function handleEdit(): void
    {
        $this->validate([
            'message' => 'required|string|min:1|max:4000',
        ]);

        // Update the message content at the editing index in DB
        $msgData = $this->messages[$this->editingIndex];
        if (isset($msgData['id'])) {
            \App\Models\ChatMessage::where('id', $msgData['id'])->update([
                'content' => $this->message,
                'mode' => $this->mode,
                'language' => $this->language,
            ]);
            
            // Delete subsequent messages from DB
            $subsequentIds = array_column(array_slice($this->messages, $this->editingIndex + 1), 'id');
            if (!empty($subsequentIds)) {
                \App\Models\ChatMessage::whereIn('id', $subsequentIds)->delete();
            }
        }

        // Update the message content at the editing index
        $this->messages[$this->editingIndex]['content'] = $this->message;
        $this->messages[$this->editingIndex]['mode'] = $this->mode;
        $this->messages[$this->editingIndex]['language'] = $this->language;

        // Remove all messages after the edited one
        $this->messages = array_slice($this->messages, 0, $this->editingIndex + 1);

        // Clear edit state
        $editingIndex = $this->editingIndex;
        $this->editingIndex = -1;
        $this->editingContent = '';
        $this->message = '';
        $this->loading = true;
        $this->error = null;
        $this->startTime = microtime(true);
        $this->statusMessage = $this->getInitialStatusMessage();
        $this->thinkingContent = '';
        $this->responseContent = '';

        // Dispatch event to start streaming from JavaScript
        $userMessage = $this->messages[$editingIndex]['content'];
        $this->dispatch('startStream', [
            'message' => $userMessage,
            'mode' => $this->mode,
            'history' => array_map(fn($msg) => [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ], array_slice($this->messages, 0, -1)),
            'language' => $this->language,
            'model' => $this->selectedModel,
            'showThinking' => $this->showThinking,
        ]);
    }

    public function startEdit(int $index): void
    {
        // If editing an assistant message, find the user message before it
        if ($this->messages[$index]['role'] === 'assistant' && $index > 0 && $this->messages[$index - 1]['role'] === 'user') {
            $index = $index - 1;
        }

        if ($this->messages[$index]['role'] !== 'user') {
            return;
        }

        $this->editingIndex = $index;
        $this->editingContent = $this->messages[$index]['content'];
        $this->message = $this->editingContent;

        if (isset($this->messages[$index]['mode'])) {
            $this->mode = $this->messages[$index]['mode'];
        }
        if (isset($this->messages[$index]['language'])) {
            $this->language = $this->messages[$index]['language'];
        }
    }

    public function cancelEdit(): void
    {
        $this->editingIndex = -1;
        $this->editingContent = '';
        $this->message = '';
    }

    /**
     * Start streaming response from the API.
     * Called from JavaScript after setting up the message.
     */
    public function startStream(): void
    {
        $this->isStreaming = true;
        $this->thinkingContent = '';
        $this->responseContent = '';
        $this->isThinking = false;
        $this->streamingMessageId = uniqid('stream_');
    }

    /**
     * Complete the streaming response with final content from JavaScript.
     */
    public function finishStream(string $content, string $thinking = ''): void
    {
        $this->isStreaming = false;
        $this->isThinking = false;
        $this->loading = false;
        $this->statusMessage = '';

        $dbMsg = null;
        if ($this->sessionId) {
            $dbMsg = \App\Models\ChatMessage::create([
                'chat_session_id' => $this->sessionId,
                'role' => 'assistant',
                'content' => $content,
                'thinking_content' => $thinking,
            ]);
        }

        $this->messages[] = [
            'id' => $dbMsg ? $dbMsg->id : null,
            'role' => 'assistant',
            'content' => $content,
            'thinking' => $thinking,
        ];

        $this->thinkingContent = '';
        $this->responseContent = '';

        $this->dispatch('messageSent');
    }

    /**
     * Handle streaming error.
     */
    public function streamError(string $message): void
    {
        $this->isStreaming = false;
        $this->isThinking = false;
        $this->loading = false;
        $this->statusMessage = '';
        $this->error = $message;
        $this->streamingContent = '';
        $this->thinkingContent = '';
        $this->responseContent = '';
    }

    /**
     * Toggle thinking visibility.
     */
    public function toggleThinking(): void
    {
        $this->showThinking = !$this->showThinking;
    }

    public function clear(): void
    {
        $this->messages = [];
        $this->error = null;
        $this->editingIndex = -1;
        $this->editingContent = '';
        $this->statusMessage = '';
        $this->sessionId = null;
        
        $this->dispatch('updateUrl', ['session' => null]);
    }

    public function getChatSessionsProperty()
    {
        if (auth()->check()) {
            return \App\Models\ChatSession::where('user_id', auth()->id())
                ->orderBy('updated_at', 'desc')
                ->get();
        }

        return \App\Models\ChatSession::where('session_token', session()->getId())
            ->whereNull('user_id')
            ->orderBy('updated_at', 'desc')
            ->get();
    }

    public function loadSession($id)
    {
        return redirect()->to(route('code', ['session' => $id]));
    }

    public function deleteSession($id)
    {
        $query = \App\Models\ChatSession::where('id', $id);
        
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->where('session_token', session()->getId())->whereNull('user_id');
        }
        
        $query->delete();
        
        if ($this->sessionId == $id) {
            $this->clear();
        }
    }

    public function getElapsedSeconds(): float
    {
        if ($this->startTime === 0.0) {
            return 0;
        }
        return microtime(true) - $this->startTime;
    }

    public function getEstimatedTime(): float
    {
        return match($this->mode) {
            'code' => 15.0,
            'review' => 20.0,
            'bugs' => 18.0,
            'plan' => 25.0,
            default => 15.0,
        };
    }

    private function getInitialStatusMessage(): string
    {
        $lang = $this->language ? $this->languages[$this->language] : '';

        return match($this->mode) {
            'code' => 'Writing ' . ($lang ?: 'code') . '...',
            'review' => 'Analyzing code for issues...',
            'bugs' => 'Debugging and identifying errors...',
            'plan' => 'Creating technical plan...',
            default => 'Processing...',
        };
    }

    public function render()
    {
        return view('livewire.coding-assistant', [
            'models' => $this->models,
            'modelThinkingType' => $this->modelThinkingType,
        ]);
    }
}
