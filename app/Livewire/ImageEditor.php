<?php

namespace App\Livewire;

use App\Services\NvidiaImageService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ImageEditor extends Component
{
    use WithFileUploads;

    public $uploadedImage = null;
    public string $prompt = '';
    public string $negativePrompt = '';
    public ?string $generatedImage = null;
    public bool $generating = false;
    public ?string $error = null;
    public ?string $previewUrl = null;

    public function updatedUploadedImage(): void
    {
        if ($this->uploadedImage) {
            $this->previewUrl = $this->uploadedImage->temporaryUrl();
        }
    }

    public function edit(NvidiaImageService $service): void
    {
        $this->validate([
            'uploadedImage' => 'required|file|image|max:10240',
            'prompt' => 'required|string|min:3|max:2000',
        ]);

        $this->generating = true;
        $this->error = null;
        $this->generatedImage = null;

        try {
            $imageData = base64_encode(file_get_contents($this->uploadedImage->getRealPath()));
            $mimeType = $this->uploadedImage->getMimeType();
            $base64WithPrefix = 'data:' . $mimeType . ';base64,' . $imageData;

            $this->generatedImage = $service->editFromImage(
                imageBase64: $base64WithPrefix,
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
        return view('livewire.image-editor');
    }
}
