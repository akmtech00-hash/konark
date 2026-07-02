<div class="h-full flex flex-col w-full bg-white relative">
    {{-- Header --}}
    <div class="h-16 bg-white/90 backdrop-blur-xl border-b border-gray-200 z-30 flex items-center justify-between px-6 shadow-sm">
        <div class="flex items-center space-x-4">
            <h2 class="text-xl font-bold text-gray-800 tracking-wide font-heading">File Manager</h2>
            
            <select wire:model.live="projectId" class="text-sm rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                <option value="">Select Project Workspace</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-row overflow-hidden bg-gray-50">
        @if($projectId && $this->getProjectRoot())
            
            {{-- Left Sidebar: File Explorer --}}
            <div class="w-72 bg-white border-r border-gray-200 flex flex-col h-full shrink-0">
                
                {{-- Explorer Toolbar --}}
                <div class="p-3 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Explorer</span>
                    <div class="flex space-x-1">
                        <button wire:click="confirmCreate('file')" class="p-1 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded" title="New File">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </button>
                        <button wire:click="confirmCreate('folder')" class="p-1 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded" title="New Folder">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h4l2 2h4a2 2 0 012 2v1M5 19h14a2 2 0 002-2v-5a2 2 0 00-2-2H9a2 2 0 00-2 2v5a2 2 0 01-2 2z"></path></svg>
                        </button>
                    </div>
                </div>

                {{-- Breadcrumbs / Go Up --}}
                <div class="px-3 py-2 border-b border-gray-100 flex items-center text-sm text-gray-600 truncate bg-white">
                    @if($currentPath)
                        <button wire:click="goUp" class="mr-2 text-indigo-500 hover:text-indigo-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                    @endif
                    <span class="truncate font-mono text-xs" title="/{{ $currentPath }}">/{{ $currentPath }}</span>
                </div>

                {{-- File List --}}
                <div class="flex-1 overflow-y-auto py-2">
                    @forelse($files as $item)
                        <div class="group flex items-center justify-between px-3 py-1.5 hover:bg-gray-100 cursor-pointer text-sm {{ $selectedFile === $item['path'] ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700' }}">
                            <div class="flex items-center space-x-2 truncate flex-1" 
                                 wire:click="{{ $item['type'] === 'folder' ? 'openFolder(\''.$item['path'].'\')' : 'openFile(\''.$item['path'].'\')' }}">
                                
                                @if($item['type'] === 'folder')
                                    <svg class="w-4 h-4 text-amber-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"></path></svg>
                                @else
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                @endif
                                
                                <span class="truncate">{{ $item['name'] }}</span>
                            </div>

                            <div class="opacity-0 group-hover:opacity-100 flex space-x-1 flex-shrink-0 ml-2">
                                <button wire:click.stop="confirmRename('{{ $item['path'] }}')" class="p-1 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded" title="Rename">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                </button>
                                <button wire:click.stop="deleteItem('{{ $item['path'] }}')" class="p-1 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded" onclick="confirm('Are you sure you want to delete this?') || event.stopImmediatePropagation()" title="Delete">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-8 text-center text-sm text-gray-400">
                            No items in this directory.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Right Panel: Code Editor --}}
            <div class="flex-1 flex flex-col h-full bg-white relative">
                @if($selectedFile)
                    <div class="h-10 border-b border-gray-200 flex items-center justify-between px-4 bg-gray-50">
                        <div class="flex items-center space-x-2 text-sm text-gray-600 font-mono truncate">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>{{ basename($selectedFile) }}</span>
                        </div>
                        <button wire:click="saveFile" class="px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-medium rounded shadow-sm transition-colors flex items-center space-x-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            <span>Save</span>
                        </button>
                    </div>
                    
                    @if(session()->has('success'))
                        <div class="absolute top-12 right-4 bg-emerald-100 border border-emerald-200 text-emerald-800 text-sm px-3 py-2 rounded shadow-md z-10" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="flex-1 p-0 overflow-hidden relative">
                        <textarea 
                            wire:model="fileContent" 
                            class="w-full h-full p-4 font-mono text-sm bg-slate-900 text-gray-100 focus:outline-none focus:ring-0 border-none resize-none"
                            spellcheck="false"
                            style="tab-size: 4;"
                        ></textarea>
                    </div>
                @else
                    <div class="flex-1 flex flex-col items-center justify-center text-gray-400">
                        <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <p>Select a file to view or edit</p>
                    </div>
                @endif
            </div>

        @else
            <div class="flex-1 flex flex-col items-center justify-center text-gray-500 space-y-4">
                <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                <h3 class="text-xl font-medium text-gray-700">No Project Selected</h3>
                <p class="text-sm text-gray-500">Please select a project workspace from the dropdown above, or create one in the chat interface.</p>
            </div>
        @endif
    </div>

    {{-- Modals --}}
    @if($showCreateModal)
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Create New {{ ucfirst($createType) }}</h3>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text" wire:model="newName" wire:keydown.enter="createItem" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="{{ $createType === 'file' ? 'example.php' : 'New Folder' }}" autofocus>
                @error('newName') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end space-x-2 mt-6">
                <button wire:click="$set('showCreateModal', false)" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button wire:click="createItem" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Create</button>
            </div>
        </div>
    </div>
    @endif

    @if($showRenameModal)
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Rename Item</h3>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">New Name</label>
                <input type="text" wire:model="renameNewName" wire:keydown.enter="renameItem" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" autofocus>
                @error('renameNewName') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end space-x-2 mt-6">
                <button wire:click="$set('showRenameModal', false)" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                <button wire:click="renameItem" class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Rename</button>
            </div>
        </div>
    </div>
    @endif
</div>
