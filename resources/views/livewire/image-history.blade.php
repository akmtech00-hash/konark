<div class="h-full overflow-y-auto">
    <div class="max-w-5xl mx-auto px-4 pt-24 lg:pt-8 pb-8">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Your creations</h1>
                <p class="text-sm text-gray-600 mt-1">{{ count($this->images) }} images generated</p>
            </div>
            @if(count($this->images) > 0)
                <button
                    wire:click="clearHistory"
                    wire:confirm="Are you sure you want to delete all images?"
                    class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 hover:bg-red-500/10 rounded-full transition-colors"
                >
                    Clear all
                </button>
            @endif
        </div>

        @if(count($this->images) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-4 sm:gap-6">
                @foreach($this->images as $image)
                    <div class="group relative card-hover bg-white rounded-2xl overflow-hidden border border-gray-100">
                        <div class="aspect-square overflow-hidden">
                            <img
                                src="{{ asset('storage/' . $image['path']) }}"
                                alt="{{ $image['name'] }}"
                                loading="lazy"
                                width="300"
                                height="300"
                                class="w-full h-full object-cover"
                            />
                        </div>
                        {{-- Hover Overlay --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                            <div class="absolute bottom-0 left-0 right-0 p-3 flex items-center justify-between">
                                <span class="text-xs text-white/80">
                                    {{ number_format($image['size'] / 1024, 1) }} KB
                                </span>
                                <div class="flex items-center space-x-1.5">
                                    <a
                                        href="{{ asset('storage/' . $image['path']) }}"
                                        download
                                        class="w-8 h-8 rounded-full /90 flex items-center justify-center text-gray-700 hover: transition-colors"
                                        title="Download"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                    </a>
                                    <button
                                        wire:click="deleteImage('{{ $image['path'] }}')"
                                        wire:confirm="Delete this image?"
                                        class="w-8 h-8 rounded-full /90 flex items-center justify-center text-gray-700 hover:bg-red-500/10 hover:text-red-600 transition-colors"
                                        title="Delete"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            {{-- Empty State --}}
            <div class="text-center py-20">
                <div class="w-20 h-20 rounded-full mx-auto mb-6 flex items-center justify-center bg-gray-50">
                    <svg class="w-10 h-10 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-medium text-gray-800 mb-2">No images yet</h3>
                <p class="text-gray-600 text-sm mb-6">
                    Your generated images will appear here
                </p>
                <a
                    href="/"
                    class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-full text-sm font-medium text-white transition-colors"
                    style="background: linear-gradient(135deg, #4285F4, #34A853);"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span>Start creating</span>
                </a>
            </div>
        @endif
    </div>
</div>
