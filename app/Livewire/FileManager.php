<?php

namespace App\Livewire;

use App\Models\Project;
use Livewire\Component;
use Illuminate\Support\Facades\File;

class FileManager extends Component
{
    public $projects;
    public $projectId = '';
    public $currentPath = ''; // Relative to the project root
    public $files = [];
    
    // Editor
    public $selectedFile = '';
    public $fileContent = '';
    public $isModified = false;
    
    // Modals
    public $showCreateModal = false;
    public $createType = 'file'; // file or folder
    public $newName = '';
    
    public $showRenameModal = false;
    public $renameOldPath = '';
    public $renameNewName = '';

    public function mount()
    {
        $this->loadProjects();
    }

    public function loadProjects()
    {
        $this->projects = Project::orderBy('name')->get();
        if ($this->projects->count() > 0) {
            $this->projectId = $this->projects->first()->id;
            $this->loadDirectory();
        }
    }

    public function updatedProjectId()
    {
        $this->currentPath = '';
        $this->selectedFile = '';
        $this->fileContent = '';
        $this->loadDirectory();
    }

    public function getProjectRoot()
    {
        if (!$this->projectId) return null;
        $project = Project::find($this->projectId);
        if (!$project || !is_dir($project->path)) return null;
        return rtrim($project->path, DIRECTORY_SEPARATOR);
    }

    private function getSafePath($relativePath)
    {
        $root = $this->getProjectRoot();
        if (!$root) return null;
        
        $relativePath = ltrim($relativePath, '/\\');
        
        // Prevent directory traversal
        if (strpos($relativePath, '..') !== false) {
            return null;
        }
        
        return $relativePath === '' ? $root : $root . DIRECTORY_SEPARATOR . $relativePath;
    }

    public function openFolder($path)
    {
        $this->currentPath = ltrim($path, '/');
        $this->loadDirectory();
    }

    public function goUp()
    {
        if (empty($this->currentPath)) return;
        
        $parts = explode('/', $this->currentPath);
        array_pop($parts);
        $this->currentPath = implode('/', $parts);
        $this->loadDirectory();
    }

    public function loadDirectory()
    {
        $root = $this->getProjectRoot();
        if (!$root) {
            $this->files = [];
            return;
        }

        $targetDir = $this->getSafePath($this->currentPath);
        if (!$targetDir || !is_dir($targetDir)) {
            $this->currentPath = '';
            $targetDir = $root;
        }

        $items = [];
        foreach (File::directories($targetDir) as $dir) {
            $items[] = [
                'type' => 'folder',
                'name' => basename($dir),
                'path' => $this->currentPath ? $this->currentPath . '/' . basename($dir) : basename($dir),
            ];
        }
        
        foreach (File::files($targetDir) as $file) {
            $items[] = [
                'type' => 'file',
                'name' => $file->getFilename(),
                'path' => $this->currentPath ? $this->currentPath . '/' . $file->getFilename() : $file->getFilename(),
                'size' => $file->getSize(),
                'extension' => $file->getExtension(),
            ];
        }

        // Sort folders first, then files
        usort($items, function ($a, $b) {
            if ($a['type'] === $b['type']) {
                return strcasecmp($a['name'], $b['name']);
            }
            return $a['type'] === 'folder' ? -1 : 1;
        });

        $this->files = $items;
    }

    public function openFile($path)
    {
        $targetFile = $this->getSafePath($path);
        
        if ($targetFile && is_file($targetFile)) {
            $this->selectedFile = $path;
            
            // Only load text-based files
            $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $binaryExtensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'pdf', 'zip', 'tar', 'gz', 'mp3', 'mp4'];
            
            if (in_array($ext, $binaryExtensions)) {
                $this->fileContent = "// Binary file cannot be displayed inline.";
            } else {
                $this->fileContent = File::get($targetFile);
            }
            $this->isModified = false;
        }
    }

    public function saveFile()
    {
        if (!$this->selectedFile) return;
        
        $targetFile = $this->getSafePath($this->selectedFile);
        if ($targetFile && is_file($targetFile)) {
            File::put($targetFile, $this->fileContent);
            $this->isModified = false;
            session()->flash('success', 'File saved successfully.');
        }
    }

    public function confirmCreate($type)
    {
        $this->createType = $type;
        $this->newName = '';
        $this->showCreateModal = true;
    }

    public function createItem()
    {
        $this->validate(['newName' => 'required|string|max:255']);
        
        $relativePath = $this->currentPath ? $this->currentPath . '/' . $this->newName : $this->newName;
        $targetPath = $this->getSafePath($relativePath);
        
        if ($targetPath) {
            if ($this->createType === 'folder') {
                if (!File::exists($targetPath)) {
                    File::makeDirectory($targetPath, 0755, true);
                }
            } else {
                if (!File::exists($targetPath)) {
                    File::put($targetPath, '');
                    $this->openFile($relativePath);
                }
            }
            $this->loadDirectory();
        }
        
        $this->showCreateModal = false;
        $this->newName = '';
    }

    public function confirmRename($path)
    {
        $this->renameOldPath = $path;
        $this->renameNewName = basename($path);
        $this->showRenameModal = true;
    }

    public function renameItem()
    {
        $this->validate(['renameNewName' => 'required|string|max:255']);
        
        $oldTargetPath = $this->getSafePath($this->renameOldPath);
        
        // Calculate new path
        $dir = dirname($this->renameOldPath);
        if ($dir === '.') $dir = '';
        $newRelativePath = $dir ? $dir . '/' . $this->renameNewName : $this->renameNewName;
        $newTargetPath = $this->getSafePath($newRelativePath);
        
        if ($oldTargetPath && $newTargetPath && File::exists($oldTargetPath)) {
            File::move($oldTargetPath, $newTargetPath);
            if ($this->selectedFile === $this->renameOldPath) {
                $this->selectedFile = $newRelativePath;
            }
            $this->loadDirectory();
        }
        
        $this->showRenameModal = false;
    }

    public function deleteItem($path)
    {
        $targetPath = $this->getSafePath($path);
        if ($targetPath && File::exists($targetPath)) {
            if (is_dir($targetPath)) {
                File::deleteDirectory($targetPath);
            } else {
                File::delete($targetPath);
                if ($this->selectedFile === $path) {
                    $this->selectedFile = '';
                    $this->fileContent = '';
                }
            }
            $this->loadDirectory();
        }
    }

    public function render()
    {
        return view('livewire.file-manager');
    }
}
