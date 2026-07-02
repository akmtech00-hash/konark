<?php

namespace App\Livewire;

use App\Services\NemotronService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Computed;

class CodingAssistant extends Component
{
    use WithFileUploads;

    public $attachments = [];
    public string $message = '';
    public string $mode = 'code';
    public string $language = '';
    public string $selectedModel = '';
    public array $messages = [];
    public bool $loading = false;
    public bool $isEnhancing = false;
    public ?string $error = null;
    
    // Project Management
    public ?int $projectId = null;
    public string $newProjectName = '';
    public string $newProjectPath = '';
    public bool $showProjectModal = false;
    public array $projectFiles = [];
    public $projectZip; // For uploading a project zip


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
                $this->projectId = $chatSession->project_id;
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
                
                if ($this->projectId) {
                    $this->loadProjectFiles();
                }
            }
        }
    }

    public function updatedProjectId($value): void
    {
        $this->loadProjectFiles();
    }

    public function loadProjectFiles(): void
    {
        $this->projectFiles = [];
        if (!$this->projectId) {
            return;
        }

        $project = \App\Models\Project::find($this->projectId);
        if (!$project || $project->type !== 'local' || !is_dir($project->storage_path)) {
            return;
        }

        $allowedExtensions = ['php', 'js', 'ts', 'jsx', 'tsx', 'vue', 'py', 'java', 'cs', 'go', 'rs', 'html', 'css', 'json', 'md'];
        $ignoreDirs = ['vendor', 'node_modules', '.git', 'storage', 'public', 'build', 'dist'];

        try {
            $finder = new \Symfony\Component\Finder\Finder();
            $finder->files()
                ->in($project->storage_path)
                ->exclude($ignoreDirs)
                ->ignoreDotFiles(true)
                ->ignoreVCS(true)
                ->name(array_map(fn($ext) => '*.' . $ext, $allowedExtensions));

            $files = [];
            foreach ($finder as $file) {
                $files[] = $file->getRelativePathname();
            }
            // Limit to 5000 for UI performance to prevent huge payloads, but allow enough for typical projects
            $this->projectFiles = array_slice($files, 0, 5000);
        } catch (\Exception $e) {
            // Silently fail if directory is unreadable
            $this->projectFiles = [];
        }
    }

    public function boot(): void
    {
        if (empty($this->selectedModel)) {
            $this->selectedModel = config('services.nemotron.default_model');
        }
    }

    #[Computed]
    public function models(): array
    {
        return config('services.nemotron.models', []);
    }

    #[Computed]
    public function modelConfig(): ?array
    {
        return config('services.nemotron.models.' . $this->selectedModel);
    }

    #[Computed]
    public function modelThinkingType(): string
    {
        return $this->modelConfig['thinking_type'] ?? 'none';
    }

    #[Computed]
    public function projects()
    {
        if (auth()->check()) {
            return \App\Models\Project::where('user_id', auth()->id())->get();
        }
        return \App\Models\Project::whereNull('user_id')->get();
    }

    public function addProject()
    {
        $this->validate([
            'newProjectName' => 'required|string|max:255',
            'newProjectPath' => 'nullable|string',
            'projectZip' => 'nullable|file|mimes:zip|max:102400', // max 100MB
        ]);
        
        if (empty($this->newProjectPath) || $this->projectZip) {
            // Generate a server-side path for the project
            $path = storage_path('app/projects/' . auth()->id() . '/' . uniqid('proj_'));
            if (!is_dir($path)) {
                mkdir($path, 0755, true);
            }
            
            if ($this->projectZip) {
                $zip = new \ZipArchive;
                if ($zip->open($this->projectZip->getRealPath()) === true) {
                    $zip->extractTo($path);
                    $zip->close();
                } else {
                    $this->addError('projectZip', 'Failed to extract the ZIP file.');
                    return;
                }
            }
        } else {
            $path = $this->newProjectPath;
            
            // Expand tilde for Linux/Mac
            if (str_starts_with($path, '~/')) {
                $home = getenv('HOME');
                if (!$home) {
                    // fallback for shared hosting if HOME is not set
                    $home = $_SERVER['HOME'] ?? __DIR__;
                }
                $path = $home . '/' . substr($path, 2);
            }
            
            if (!is_dir($path)) {
                try {
                    if (!mkdir($path, 0755, true) && !is_dir($path)) {
                        $this->addError('newProjectPath', "Failed to create directory at: $path");
                        return;
                    }
                } catch (\Exception $e) {
                    $this->addError('newProjectPath', "Path not found and could not create it on the server: $path. Note: If this app is hosted remotely, provide a server path.");
                    return;
                }
            }
        }

        $project = \App\Models\Project::create([
            'user_id' => auth()->id(),
            'name' => $this->newProjectName,
            'storage_path' => $path,
            'type' => 'local',
        ]);
        
        $this->projectId = $project->id;
        $this->showProjectModal = false;
        $this->newProjectName = '';
        $this->newProjectPath = '';
        $this->projectZip = null;
    }

    public function openDirectoryBrowser()
    {
        try {
            if (!function_exists('shell_exec')) {
                $this->addError('newProjectPath', 'Local folder picking is not supported (shell_exec is disabled). Please enter the path manually.');
                return;
            }
            
            if (PHP_OS_FAMILY !== 'Darwin') {
                $this->addError('newProjectPath', 'The folder browser is only supported when the server is running on macOS. Since this is hosted on ' . PHP_OS_FAMILY . ', please type the absolute server path manually.');
                return;
            }
            
            // Trigger the native Mac folder picker and get the absolute path
            // Using SystemUIServer ensures the dialog comes to the front
            $path = \shell_exec("osascript -e 'tell application \"SystemUIServer\" to activate' -e 'tell application \"SystemUIServer\" to POSIX path of (choose folder)' 2>/dev/null");
            
            if ($path) {
                // Remove the trailing newline and assign to the input field
                $this->newProjectPath = trim($path);
            }
        } catch (\Exception $e) {
            // User cancelled or not on a Mac, fail silently
        }
    }

    public function applyFileEdit($relativePath, $content)
    {
        \Log::info("applyFileEdit started", ['relative' => $relativePath, 'project_id' => $this->projectId]);

        if (!$this->projectId) {
            \Log::error("applyFileEdit: No project selected");
            $this->dispatch('fileEditError', ['message' => 'No project selected.']);
            return;
        }

        $project = \App\Models\Project::find($this->projectId);
        if (!$project || $project->type !== 'local') {
            \Log::error("applyFileEdit: Invalid or non-local project", ['project' => $project]);
            $this->dispatch('fileEditError', ['message' => 'Invalid or non-local project.']);
            return;
        }

        // Prevent directory traversal
        $normalizedRelative = str_replace(['../', '..\\'], '', $relativePath);
        $absolutePath = rtrim($project->storage_path, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($normalizedRelative, DIRECTORY_SEPARATOR);
        
        \Log::info("applyFileEdit resolved path", ['absolute' => $absolutePath]);

        try {
            $dir = dirname($absolutePath);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            file_put_contents($absolutePath, $content);
            \Log::info("applyFileEdit success", ['absolute' => $absolutePath]);
            $this->dispatch('fileEditSuccess', ['path' => $relativePath]);
        } catch (\Exception $e) {
            \Log::error("applyFileEdit exception: " . $e->getMessage());
            $this->dispatch('fileEditError', ['message' => 'Failed to write file: ' . $e->getMessage()]);
        }
    }

    public function send(): void
    {
        // If we're in edit mode, handle differently
        if ($this->editingIndex >= 0) {
            $this->handleEdit();
            return;
        }

        $this->validate([
            'message' => 'required_without:attachments|nullable|string|max:4000',
            'attachments.*' => 'nullable|file|mimes:png,jpg,jpeg,txt,pdf,docx,csv|max:51200',
        ]);

        $extractedText = '';
        $images = [];

        if (!empty($this->attachments)) {
            list($extractedText, $images) = $this->processAttachments();
        }

        $userMessage = $this->message ?? '';
        if ($extractedText) {
            $userMessage .= "\n\n" . $extractedText;
        }

        if (!$this->sessionId) {
            $title = mb_substr($userMessage, 0, 50) . (mb_strlen($userMessage) > 50 ? '...' : '');
            $chatSession = \App\Models\ChatSession::create([
                'session_token' => $this->sessionToken,
                'user_id' => auth()->id(),
                'title' => $title,
                'project_id' => $this->projectId,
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
        $this->attachments = [];
        $this->loading = true;
        $this->error = null;
        $this->startTime = microtime(true);
        $this->statusMessage = $this->getInitialStatusMessage();
        $this->thinkingContent = '';
        $this->responseContent = '';

        // Dispatch event to start streaming from JavaScript
        $this->dispatch('startStream', [
            'message' => $userMessage,
            'images' => $images,
            'mode' => $this->mode,
            'history' => array_map(fn($msg) => [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ], array_slice($this->messages, 0, -1)),
            'language' => $this->language,
            'model' => $this->selectedModel,
            'showThinking' => $this->showThinking,
            'project_id' => $this->projectId,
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
            'images' => [],
            'mode' => $this->mode,
            'history' => array_map(fn($msg) => [
                'role' => $msg['role'],
                'content' => $msg['content'],
            ], array_slice($this->messages, 0, -1)),
            'language' => $this->language,
            'model' => $this->selectedModel,
            'showThinking' => $this->showThinking,
            'project_id' => $this->projectId,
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

    public function removeAttachment($index): void
    {
        if (isset($this->attachments[$index])) {
            unset($this->attachments[$index]);
            $this->attachments = array_values($this->attachments);
        }
    }

    private function processAttachments(): array
    {
        $extractedText = '';
        $images = [];

        foreach ($this->attachments as $file) {
            $extension = strtolower($file->getClientOriginalExtension());
            $path = $file->getRealPath();
            $filename = $file->getClientOriginalName();

            if (in_array($extension, ['png', 'jpg', 'jpeg'])) {
                $mime = $file->getMimeType();
                $base64 = base64_encode(file_get_contents($path));
                $images[] = [
                    'type' => 'image_url',
                    'image_url' => [
                        'url' => "data:{$mime};base64,{$base64}"
                    ]
                ];
            } else {
                $text = '';
                try {
                    if ($extension === 'pdf') {
                        $parser = new \Smalot\PdfParser\Parser();
                        $pdf = $parser->parseFile($path);
                        $text = $pdf->getText();
                    } elseif ($extension === 'docx') {
                        $phpWord = \PhpOffice\PhpWord\IOFactory::load($path, 'Word2007');
                        foreach ($phpWord->getSections() as $section) {
                            foreach ($section->getElements() as $element) {
                                if (method_exists($element, 'getText')) {
                                    $text .= $element->getText() . "\n";
                                } elseif ($element instanceof \PhpOffice\PhpWord\Element\TextRun) {
                                    foreach ($element->getElements() as $textElement) {
                                        if (method_exists($textElement, 'getText')) {
                                            $text .= $textElement->getText();
                                        }
                                    }
                                    $text .= "\n";
                                }
                            }
                        }
                    } elseif (in_array($extension, ['txt', 'csv'])) {
                        $text = file_get_contents($path);
                    }
                    
                    if (mb_strlen($text) > 30000) {
                        $text = mb_substr($text, 0, 30000) . "\n...[TRUNCATED DUE TO LENGTH]...";
                    }

                    $extractedText .= "\n\n--- Attached File: {$filename} ---\n{$text}\n---------------------------\n";
                } catch (\Exception $e) {
                    \Log::error("Failed to parse attachment {$filename}: " . $e->getMessage());
                }
            }
        }

        return [$extractedText, $images];
    }

    public function render()
    {
        return view('livewire.coding-assistant', [
            'models' => $this->models,
            'modelThinkingType' => $this->modelThinkingType,
        ]);
    }
}
