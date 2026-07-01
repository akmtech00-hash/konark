<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\File;

class ProjectContextService
{
    /**
     * Get relevant context from a project based on the user's prompt.
     * 
     * @param Project $project
     * @param string $prompt
     * @return string
     */
    public function getContext(Project $project, string $prompt): string
    {
        if ($project->type !== 'local' || !is_dir($project->storage_path)) {
            return '';
        }

        $explicitFiles = $this->extractExplicitFiles($prompt, $project->storage_path);
        
        $keywords = $this->extractKeywords($prompt);
        $relevantFiles = [];
        
        if (!empty($keywords)) {
            $relevantFiles = $this->searchFiles($project->storage_path, $keywords);
        }
        
        foreach ($explicitFiles as $file) {
            $relevantFiles[$file] = 9999;
        }
        
        arsort($relevantFiles);
        
        if (empty($relevantFiles)) {
            return '';
        }

        $context = "Project Context from " . $project->name . ":\n\n";
        
        $totalBytes = 0;
        $maxBytes = 20000; // Limit context size

        foreach ($relevantFiles as $filePath => $matches) {
            $content = file_get_contents($filePath);
            $relativePath = str_replace($project->storage_path . '/', '', $filePath);
            
            // Limit individual file content if it's too large, or just include it if it fits
            if ($totalBytes + strlen($content) > $maxBytes) {
                $content = substr($content, 0, $maxBytes - $totalBytes) . "\n...[TRUNCATED]";
            }
            
            $context .= "--- File: {$relativePath} ---\n{$content}\n\n";
            $totalBytes += strlen($content);
            
            if ($totalBytes >= $maxBytes) {
                break;
            }
        }

        return $context;
    }

    private function extractExplicitFiles(string $prompt, string $storagePath): array
    {
        $files = [];
        // Match @path/to/file.ext
        if (preg_match_all('/@([a-zA-Z0-9_\-\.\/]+)/', $prompt, $matches)) {
            foreach ($matches[1] as $match) {
                $cleanPath = str_replace(['../', '..\\'], '', $match);
                $fullPath = rtrim($storagePath, '/') . '/' . ltrim($cleanPath, '/');
                if (file_exists($fullPath) && is_file($fullPath)) {
                    $files[] = $fullPath;
                }
            }
        }
        return array_unique($files);
    }

    private function extractKeywords(string $prompt): array
    {
        // Simple extraction: remove common stop words and keep words > 3 chars
        $stopWords = ['this', 'that', 'with', 'from', 'what', 'where', 'when', 'create', 'update', 'delete', 'make', 'write', 'code'];
        $words = str_word_count(strtolower($prompt), 1);
        
        $keywords = array_filter($words, function($word) use ($stopWords) {
            return strlen($word) > 3 && !in_array($word, $stopWords);
        });

        // Also add PascalCase or camelCase identifiers found in the prompt
        preg_match_all('/\b([A-Z][a-z0-9]+[A-Z][a-z0-9]+|[a-z]+[A-Z][a-z0-9]+)\b/', $prompt, $matches);
        if (!empty($matches[0])) {
            $keywords = array_merge($keywords, array_map('strtolower', $matches[0]));
        }
        
        return array_unique(array_values($keywords));
    }

    private function searchFiles(string $path, array $keywords): array
    {
        $results = [];
        $allowedExtensions = ['php', 'js', 'ts', 'jsx', 'tsx', 'vue', 'py', 'java', 'cs', 'go', 'rs', 'html', 'css', 'json', 'md'];
        $ignoreDirs = ['vendor', 'node_modules', '.git', 'storage', 'public', 'build', 'dist'];

        try {
            $finder = new \Symfony\Component\Finder\Finder();
            $finder->files()
                ->in($path)
                ->exclude($ignoreDirs)
                ->ignoreDotFiles(true)
                ->ignoreVCS(true)
                ->name(array_map(fn($ext) => '*.' . $ext, $allowedExtensions));

            foreach ($finder as $file) {
                // Read a small portion of the file first to check for keywords
                // Or just read the whole file if they are small enough
                $content = $file->getContents();
                $contentLower = strtolower($content);
                
                $score = 0;
                foreach ($keywords as $keyword) {
                    $count = substr_count($contentLower, $keyword);
                    $score += $count;
                }

                if ($score > 0) {
                    $results[$file->getRealPath()] = $score;
                }
            }
        } catch (\Exception $e) {
            // If path doesn't exist or is unreadable
            return [];
        }

        // Sort by score descending
        arsort($results);
        
        // Return top 10 files
        return array_slice($results, 0, 10, true);
    }
}
