<div class="h-full flex flex-col relative">
    {{-- Content Area --}}
    <div class="flex-1 overflow-y-auto px-4 pt-24 lg:pt-6 pb-32">
        @if($generating)
            {{-- Loading State --}}
            <div class="max-w-3xl mx-auto animate-fade-in">
                <div class="flex items-start space-x-4">
                    <div class="w-8 h-8 rounded-lg overflow-hidden flex-shrink-0 bg-blue-600 p-1.5 shadow-lg shadow-indigo-500/20">
                        <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-full h-full brightness-0 invert">
                    </div>
                    <div class="flex-1">
                        <div class="mb-3">
                            <span class="text-sm font-semibold text-gray-800">Konark</span>
                        </div>
                        <div class="glass-panel rounded-2xl rounded-tl-sm p-6 relative overflow-hidden">
                            <div class="absolute inset-0 shimmer opacity-20"></div>
                            <div class="flex items-center space-x-3 relative z-10">
                                <div class="flex space-x-1.5">
                                    <div class="w-2 h-2 rounded-full bg-indigo-400 animate-bounce" style="animation-delay: 0s;"></div>
                                    <div class="w-2 h-2 rounded-full bg-indigo-400 animate-bounce" style="animation-delay: 0.15s;"></div>
                                    <div class="w-2 h-2 rounded-full bg-indigo-400 animate-bounce" style="animation-delay: 0.3s;"></div>
                                </div>
                                <span class="text-sm text-indigo-300 font-medium tracking-wide">Generating your masterpiece...</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($generatedImage)
            {{-- Generated Image --}}
            <div class="max-w-3xl mx-auto space-y-6 animate-slide-up">
                {{-- User Prompt --}}
                <div class="py-4">
                    <div class="px-4 sm:px-0">
                        <div class="flex justify-end">
                            <div class="max-w-[85%] sm:max-w-[70%]">
                                <div class="bg-indigo-500/20 border border-indigo-500/30 rounded-3xl rounded-tr-sm px-5 py-3 shadow-lg shadow-indigo-500/10">
                                    <p class="text-[15px] text-gray-900 whitespace-pre-wrap leading-relaxed">{{ $prompt }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- AI Response --}}
                <div class="py-4">
                    <div class="px-4 sm:px-0">
                        <div class="flex items-start space-x-4">
                            <div class="w-8 h-8 rounded-lg overflow-hidden flex-shrink-0 bg-blue-600 p-1.5 shadow-lg shadow-indigo-500/20">
                                <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-full h-full brightness-0 invert">
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="mb-2">
                                    <span class="text-sm font-semibold text-gray-800">Konark</span>
                                </div>
                                <div class="glass-panel rounded-2xl rounded-tl-sm overflow-hidden group relative">
                                    <img
                                        src="{{ asset('storage/' . $generatedImage) }}"
                                        alt="Generated image"
                                        loading="lazy"
                                        class="w-full transition-transform duration-700 hover:scale-105"
                                    />
                                    
                                    {{-- Overlay actions on hover --}}
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                                        <a
                                            href="{{ asset('storage/' . $generatedImage) }}"
                                            download
                                            class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-gray-100 hover:bg-white/30 backdrop-blur-md text-sm font-medium text-white transition-all duration-200 transform translate-y-4 group-hover:translate-y-0"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                            </svg>
                                            <span>Download</span>
                                        </a>
                                        <button
                                            wire:click="$set('generatedImage', null)"
                                            class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-gray-100 hover:bg-white/30 backdrop-blur-md text-sm font-medium text-white transition-all duration-200 transform translate-y-4 group-hover:translate-y-0"
                                            style="transition-delay: 50ms;"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                            </svg>
                                            <span>Regenerate</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Empty State --}}
            <div class="h-full flex flex-col items-center justify-center px-4 -mt-10">
                <div class="w-16 h-16 sm:w-20 sm:h-20 mb-6 sm:mb-8 rounded-2xl bg-blue-50 p-3 sm:p-4 border border-gray-200 shadow-[0_0_30px_rgba(99,102,241,0.2)]">
                    <img src="{{ asset('images/konark-logo.svg') }}" alt="Konark" class="w-full h-full brightness-0 invert opacity-90">
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-slate-100 to-slate-400 mb-3 font-heading tracking-tight text-center">Create with Konark</h1>
                <p class="text-gray-600 mb-8 sm:mb-10 text-base sm:text-lg text-center">What would you like to imagine today?</p>

                {{-- Suggestion Chips --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-w-2xl w-full px-4">
                    <button
                        type="button"
                        wire:click="$set('prompt', 'A serene Japanese garden with cherry blossoms and a koi pond, cinematic lighting, 8k resolution')"
                        class="group p-5 rounded-2xl glass-panel hover:bg-gray-50 hover:border-indigo-500/30 text-left transition-all duration-300 hover:shadow-[0_8px_30px_rgba(99,102,241,0.15)] hover:-translate-y-1"
                    >
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-indigo-500/10 flex items-center justify-center group-hover:bg-indigo-500/20 transition-colors border border-indigo-500/20">
                                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">Japanese garden</span>
                        </div>
                    </button>
                    <button
                        type="button"
                        wire:click="$set('prompt', 'A futuristic cyberpunk cityscape at night with neon lights, flying cars, unreal engine 5 render')"
                        class="group p-5 rounded-2xl glass-panel hover:bg-gray-50 hover:border-purple-500/30 text-left transition-all duration-300 hover:shadow-[0_8px_30px_rgba(168,85,247,0.15)] hover:-translate-y-1"
                    >
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-purple-500/10 flex items-center justify-center group-hover:bg-purple-500/20 transition-colors border border-purple-500/20">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">Cyberpunk city</span>
                        </div>
                    </button>
                    <button
                        type="button"
                        wire:click="$set('prompt', 'An astronaut floating in deep space with a highly detailed glowing nebula in the background')"
                        class="group p-5 rounded-2xl glass-panel hover:bg-gray-50 hover:border-cyan-500/30 text-left transition-all duration-300 hover:shadow-[0_8px_30px_rgba(6,182,212,0.15)] hover:-translate-y-1"
                    >
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-cyan-500/10 flex items-center justify-center group-hover:bg-cyan-500/20 transition-colors border border-cyan-500/20">
                                <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">Astronaut in space</span>
                        </div>
                    </button>
                    <button
                        type="button"
                        wire:click="$set('prompt', 'A magical underwater kingdom with glowing bioluminescent creatures and ancient ruins')"
                        class="group p-5 rounded-2xl glass-panel hover:bg-gray-50 hover:border-emerald-500/30 text-left transition-all duration-300 hover:shadow-[0_8px_30px_rgba(16,185,129,0.15)] hover:-translate-y-1"
                    >
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center group-hover:bg-emerald-500/20 transition-colors border border-emerald-500/20">
                                <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700 group-hover:text-gray-900 transition-colors">Underwater kingdom</span>
                        </div>
                    </button>
                </div>
            </div>
        @endif
    </div>

    {{-- Input Area (Floating) --}}
    <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-slate-900 via-slate-900/80 to-transparent pt-12 pb-6">
        <div class="max-w-3xl mx-auto">
            @if($error)
                <div class="mb-4 bg-red-500/10 border border-red-500/30 backdrop-blur-md rounded-xl px-4 py-3 flex items-start space-x-3 animate-fade-in shadow-lg shadow-red-500/10">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-red-200">{{ $error }}</p>
                </div>
            @endif

            <form wire:submit="generate" class="relative group shadow-2xl">
                <div class="relative glass-panel rounded-2xl focus-within:border-indigo-500/50 focus-within:shadow-[0_0_20px_rgba(99,102,241,0.15)] transition-all duration-300 overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/5 via-purple-500/5 to-pink-500/5 pointer-events-none"></div>
                    <textarea
                        wire:model.live.debounce.300ms="prompt"
                        rows="1"
                        class="w-full px-5 py-4 text-[15px] text-gray-900 placeholder-slate-400 focus:outline-none resize-none bg-transparent relative z-10"
                        placeholder="Describe the image you want to create..."
                        style="min-height: 24px; max-height: 200px;"
                        x-data
                        x-init="$nextTick(() => { $el.style.height = 'auto'; $el.style.height = $el.scrollHeight + 'px'; $el.addEventListener('input', () => { $el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 200) + 'px'; }); })"
                    ></textarea>

                    {{-- Bottom Bar --}}
                    <div class="flex items-center justify-between px-4 pb-3 pt-1 relative z-10">
                        <div class="flex items-center space-x-2">
                            <span class="text-xs text-gray-500">{{ strlen($prompt) }}/2000</span>
                        </div>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-10 h-10 rounded-xl flex items-center justify-center transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed bg-indigo-600 hover:bg-indigo-500 disabled:bg-slate-700 shadow-lg shadow-indigo-600/30 hover:shadow-indigo-500/50 hover:-translate-y-0.5"
                        >
                            <svg class="w-4.5 h-4.5 text-white transform translate-x-px" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>

            <p class="text-center text-xs text-gray-500 mt-4 tracking-wide font-medium">
                Konark AI can make mistakes. Please verify important information.
            </p>
        </div>
    </div>
</div>