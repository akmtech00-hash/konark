<?php

namespace App\Livewire;

use App\Services\NvidiaImageService;
use Livewire\Component;

class ImageGenerator extends Component
{
    public string $prompt = '';
    public string $negativePrompt = '';
    public ?string $generatedImage = null;
    public bool $generating = false;
    public ?string $error = null;

    public function generate(NvidiaImageService $service): void
    {
        $this->validate([
            'prompt' => 'required|string|min:3|max:2000',
        ]);

        $this->generating = true;
        $this->error = null;
        $this->generatedImage = null;

        try {
            $this->generatedImage = $service->generateFromText(
                prompt: $this->prompt,
                negativePrompt: $this->negativePrompt ?: null,
            );
        } catch (\Exception $e) {
            $this->error = $e->getMessage();
        } finally {
            $this->generating = false;
        }
    }

    public function render()
    {
        return view('livewire.image-generator');
    }
}
