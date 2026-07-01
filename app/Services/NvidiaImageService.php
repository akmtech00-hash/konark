<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NvidiaImageService
{
    private ?string $imageApiKey;
    private ?string $editApiKey;

    public function __construct()
    {
        $this->imageApiKey = config('services.nvidia.image_api_key');
        $this->editApiKey = config('services.nvidia.edit_api_key');
    }

    public function generateFromText(
        string $prompt,
        ?string $size = '1024x1024',
        ?string $negativePrompt = null,
        ?int $steps = 30,
        ?int $seed = 0,
    ): string {
        [$width, $height] = explode('x', $size);

        $payload = [
            'model' => config('services.nvidia.image_model'),
            'prompt' => $prompt,
            'size' => $size,
            'response_format' => 'b64_json',
            'seed' => $seed,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->imageApiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])
            ->timeout(120)
            ->connectTimeout(5)
            ->retry(3, 1000)
            ->post(config('services.nvidia.image_url'), $payload);

        if ($response->failed()) {
            throw new \Exception('NVIDIA API error: ' . $response->body());
        }

        return $this->parseResponse($response->json());
    }

    public function editFromImage(
        string $imageBase64,
        string $prompt,
        ?string $size = '1024x1024',
        ?string $negativePrompt = null,
        ?int $steps = 30,
        ?int $seed = 0,
    ): string {
        [$width, $height] = explode('x', $size);

        $payload = [
            'model' => config('services.nvidia.edit_model'),
            'prompt' => $prompt,
            'image' => $imageBase64,
            'size' => $size,
            'response_format' => 'b64_json',
            'seed' => $seed,
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->editApiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])
            ->timeout(120)
            ->connectTimeout(5)
            ->retry(3, 1000)
            ->post(config('services.nvidia.edit_url'), $payload);

        if ($response->failed()) {
            throw new \Exception('NVIDIA API error: ' . $response->body());
        }

        return $this->parseResponse($response->json());
    }

    private function parseResponse(array $data): string
    {
        if (isset($data['artifacts'][0]['base64'])) {
            return $this->saveImage($data['artifacts'][0]['base64']);
        }

        if (isset($data['data'][0]['b64_json'])) {
            return $this->saveImage($data['data'][0]['b64_json']);
        }

        throw new \Exception('No image data in response');
    }

    private function saveImage(string $base64Data): string
    {
        $filename = 'generated/' . Str::uuid() . '.jpg';
        $binaryData = base64_decode($base64Data);

        Storage::disk('public')->put($filename, $binaryData);

        return $filename;
    }
}
