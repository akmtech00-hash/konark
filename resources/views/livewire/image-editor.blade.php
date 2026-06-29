<div class="h-full flex flex-col">
    {{-- Content Area --}}
    <div class="flex-1 overflow-y-auto px-4 pt-24 lg:pt-6 pb-6">
        @if($generating)
            {{-- Loading State --}}
            <div class="max-w-3xl mx-auto animate-fade-in">
                <div class="flex items-start space-x-4">
                    <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center" style="background: linear-gradient(135deg, #4285F4, #34A853);">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="mb-3">
                            <span class="text-sm font-medium text-gray-700">Konark</span>
                        </div>
                        <div class="bg-white rounded-2xl rounded-tl-sm p-6">
                            <div class="flex items-center space-x-3">
                                <div class="flex space-x-1">
                                    <div class="w-2 h-2 rounded-full bg-gray-400 animate-pulse-soft"></div>
                                    <div class="w-2 h-2 rounded-full bg-gray-400 animate-pulse-soft" style="animation-delay: 0.2s;"></div>
                                    <div class="w-2 h-2 rounded-full bg-gray-400 animate-pulse-soft" style="animation-delay: 0.4s;"></div>
                                </div>
                                <span class="text-sm text-gray-600">Editing your image...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($generatedImage)
            {{-- Generated Image --}}
            <div class="max-w-3xl mx-auto space-y-6 animate-slide-up">
                {{-- User Prompt --}}
                <div class="flex items-start justify-end space-x-4">
                    <div class="max-w-md">
                        <div class="bg-indigo-500/10 rounded-2xl rounded-tr-sm overflow-hidden mb-2">
                            <img
                                src="{{ $previewUrl }}"
                                alt="Source image"
                                class="w-full max-h-48 object-cover"
                            />
                        </div>
                        <div class="bg-indigo-500/10 rounded-2xl rounded-tr-sm px-4 py-3">
                            <p class="text-sm text-gray-800">{{ $prompt }}</p>
                        </div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-gray-100 flex-shrink-0 flex items-center justify-center">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>

                {{-- AI Response --}}
                <div class="flex items-start space-x-4">
                    <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center" style="background: linear-gradient(135deg, #4285F4, #34A853);">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 max-w-lg">
                        <div class="mb-2">
                            <span class="text-sm font-medium text-gray-700">Konark</span>
                        </div>
                        <div class="bg-white rounded-2xl rounded-tl-sm overflow-hidden">
                            <img
                                src="{{ asset('storage/' . $generatedImage) }}"
                                alt="Edited image"
                                loading="lazy"
                                class="w-full"
                            />
                        </div>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <a
                                href="{{ asset('storage/' . $generatedImage) }}"
                                download
                                class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-full text-xs font-medium text-gray-600 hover:bg-gray-50 border border-gray-200 transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                <span>Download</span>
                            </a>
                            <button
                                wire:click="$set('generatedImage', null); $set('previewUrl', null); $set('uploadedImage', null);"
                                class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-full text-xs font-medium text-gray-600 hover:bg-gray-50 border border-gray-200 transition-colors"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                <span>Edit Again</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="max-w-2xl mx-auto text-center py-12">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full mx-auto mb-6 flex items-center justify-center shadow-lg" style="background: linear-gradient(135deg, #EA4335, #FBBC05);">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-slate-100 to-slate-400 mb-3 font-heading tracking-tight text-center">Edit an image</h1>
                <p class="text-gray-600 mb-8 sm:mb-10 text-base sm:text-lg text-center">Upload an image and describe how you want to transform it</p>

                {{-- Suggestion Chips --}}
                <div class="flex flex-wrap justify-center gap-2">
                    <button
                        type="button"
                        wire:click="$set('prompt', 'Change the background to a sunset beach')"
                        class="chip px-4 py-2 rounded-full bg-white border border-gray-200 text-sm text-gray-700 hover:bg-gray-50"
                    >
                        Change background
                    </button>
                    <button
                        type="button"
                        wire:click="$set('prompt', 'Make it look like a watercolor painting')"
                        class="chip px-4 py-2 rounded-full bg-white border border-gray-200 text-sm text-gray-700 hover:bg-gray-50"
                    >
                        Watercolor style
                    </button>
                    <button
                        type="button"
                        wire:click="$set('prompt', 'Add dramatic lighting and shadows')"
                        class="chip px-4 py-2 rounded-full bg-white border border-gray-200 text-sm text-gray-700 hover:bg-gray-50"
                    >
                        Dramatic lighting
                    </button>
                </div>
            </div>
        @endif
    </div>

    {{-- Input Area --}}
    <div class="flex-shrink-0 px-4 pb-6 pt-2">
        <div class="max-w-3xl mx-auto">
            @if($error)
                <div class="mb-3 bg-red-500/10 border border-red-200 rounded-xl px-4 py-3 flex items-start space-x-3">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-red-600">{{ $error }}</p>
                </div>
            @endif

            <form wire:submit="edit" class="relative">
                <div class="gemini-input  border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                    {{-- Image Upload Area --}}
                    <div class="px-4 pt-4">
                        @if($previewUrl)
                            <div class="relative inline-block mb-3">
                                <img src="{{ $previewUrl }}" alt="Preview" class="h-20 rounded-lg object-cover border border-gray-200" />
                                <button
                                    type="button"
                                    wire:click="$set('uploadedImage', null); $set('previewUrl', null);"
                                    class="absolute -top-2 -right-2 w-5 h-5 rounded-full bg-white text-white flex items-center justify-center hover:bg-gray-700"
                                >
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        @else
                            <label class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-gray-300 transition-colors mb-3">
                                <div class="flex items-center space-x-2 text-gray-500">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="text-sm">Upload image</span>
                                </div>
                                <input
                                    type="file"
                                    wire:model="uploadedImage"
                                    accept="image/*"
                                    class="hidden"
                                />
                            </label>
                        @endif
                        @error('uploadedImage')
                            <p class="text-xs text-red-400 mb-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <textarea
                        wire:model.live.debounce.300ms="prompt"
                        rows="1"
                        class="w-full px-4 pb-3 text-sm text-gray-800 placeholder-gray-400 focus:outline-none resize-none bg-transparent"
                        placeholder="Describe the edit you want to make..."
                        style="min-height: 24px; max-height: 200px;"
                        x-data
                        x-init="$nextTick(() => { $el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'; $el.addEventListener('input', () => { $el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'; }); })"
                    ></textarea>

                    {{-- Submit Row --}}
                    <div class="flex items-center justify-between px-4 pb-3 pt-1 border-t border-gray-100">
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-500">{{ strlen($prompt) }}/2000</span>
                        </div>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-9 h-9 rounded-full flex items-center justify-center transition-all disabled:opacity-40 disabled:cursor-not-allowed"
                            style="background: linear-gradient(135deg, #EA4335, #FBBC05)"
                        >
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>

            <p class="text-center text-xs text-gray-500 mt-3">
                Konark can make mistakes. Check important info.
            </p>
        </div>
    </div>
</div>
