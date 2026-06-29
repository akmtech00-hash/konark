<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class ImageHistory extends Component
{
    public function getImagesProperty(): array
    {
        $disk = Storage::disk('public');
        $files = $disk->files('generated');

        rsort($files);

        return array_map(fn($file) => [
            'path' => $file,
            'url' => $disk->url($file),
            'name' => basename($file),
            'size' => $disk->size($file),
            'time' => $disk->lastModified($file),
        ], $files);
    }

    public function deleteImage(string $path): void
    {
        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }

    public function clearHistory(): void
    {
        $disk = Storage::disk('public');
        $files = $disk->files('generated');
        if (!empty($files)) {
            $disk->delete($files);
        }
    }

    public function render()
    {
        return view('livewire.image-history');
    }
}
