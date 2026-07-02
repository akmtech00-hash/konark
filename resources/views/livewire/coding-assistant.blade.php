<div class="h-full flex flex-row w-full bg-white relative" x-data="codingAssistant()" @applyfile="triggerFileEdit($event.detail.path, $event.detail.content, $event.target.id)">
    
    {{-- Mobile Header (Only visible on small/medium screens) --}}
    <div class="lg:hidden fixed top-0 left-0 right-0 h-16 bg-white/90 backdrop-blur-xl border-b border-gray-200 z-30 flex items-center justify-between px-4 shadow-sm">
        <a href="/" class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-lg overflow-hidden bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center shadow-md">
                <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-5 h-5 brightness-0 invert">
            </div>
            <span class="text-lg font-bold text-gray-800 tracking-wide font-heading">Konark Code</span>
        </a>
        <button @click="sidebarOpen = !sidebarOpen" class="p-2 -mr-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
    </div>

    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen" 
         x-transition.opacity.duration.300ms
         @click="sidebarOpen = false"
         class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 lg:hidden"
         style="display: none;"></div>

    {{-- Sidebar (Responsive Drawer on Mobile/Tablet) --}}
    <div 
        class="fixed inset-y-0 left-0 z-50 w-[260px] sm:w-[280px] bg-white border-r border-gray-100 flex flex-col shrink-0 h-screen transform transition-transform duration-300 lg:relative lg:translate-x-0 shadow-2xl lg:shadow-none"
        :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
    >
        {{-- Close button for mobile --}}
        <div class="lg:hidden absolute top-4 right-4 z-10">
            <button @click="sidebarOpen = false" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- Logo + New Chat --}}
        <div class="px-3 pt-3 pb-2 mt-2 md:mt-0">
            <div class="flex items-center justify-between mb-3">
                <a href="/" class="flex items-center space-x-2.5 px-2 py-1.5 rounded-xl hover:bg-white transition-colors">
                    <div class="w-8 h-8 rounded-lg overflow-hidden bg-blue-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                        <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-5 h-5 brightness-0 invert">
                    </div>
                    <span class="text-base font-semibold text-gray-800 tracking-wide font-heading">Konark</span>
                </a>
            </div>
            <button wire:click="clear" class="flex items-center space-x-2.5 w-full px-3 py-2.5 rounded-xl border border-gray-200 bg-white hover:border-gray-300 shadow-sm transition-all duration-200 group">
                <svg class="w-5 h-5 text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                </svg>
                <span class="text-sm font-semibold text-gray-700 transition-colors">New chat</span>
            </button>
        </div>

        {{-- Scrollable Container --}}
        <div class="flex-1 overflow-y-auto flex flex-col">
            {{-- Nav Links --}}
            <nav class="px-3 py-2 space-y-1 border-b border-gray-100">
                <a href="/" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 text-gray-600 hover:bg-white hover:text-gray-800">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456z"></path>
                    </svg>
                    <span>Generate</span>
                </a>
                <a href="/code" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 bg-indigo-500/15 text-indigo-600 shadow-[inset_2px_0_0_0_#818cf8]">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"></path>
                    </svg>
                    <span>Code</span>
                </a>
                <a href="/edit" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 text-gray-600 hover:bg-white hover:text-gray-800">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"></path>
                    </svg>
                    <span>Edit</span>
                </a>
                <a href="/history" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 text-gray-600 hover:bg-white hover:text-gray-800">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>History</span>
                </a>
                <a href="/files" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 text-gray-600 hover:bg-white hover:text-gray-800">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776"></path>
                    </svg>
                    <span>Files</span>
                </a>
            </nav>

            {{-- Project Workspace --}}
            <div class="p-3 border-b border-gray-100">
                <div class="flex items-center justify-between px-2 mb-2">
                    <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Workspace</h3>
                    <button wire:click="$set('showProjectModal', true)" class="text-indigo-500 hover:text-indigo-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    </button>
                </div>
                <div class="px-2">
                    <select wire:model.live="projectId" class="w-full text-sm rounded-lg border-gray-200 focus:border-indigo-500 focus:ring-indigo-500 bg-white">
                        <option value="">No Project Selected</option>
                        @foreach($this->projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Chats List --}}
            <div class="p-3">
                <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 px-2">Recent Chats</h3>
                <div class="space-y-1">
                    @forelse($this->chatSessions as $session)
                        <div class="group flex items-center justify-between px-3 py-2.5 rounded-xl cursor-pointer transition-all {{ $sessionId == $session->id ? 'bg-indigo-500/10 text-indigo-600 shadow-sm' : 'text-gray-600 hover:bg-white hover:text-gray-800' }}" wire:click="loadSession({{ $session->id }})">
                            <div class="flex items-center space-x-2 truncate">
                                <svg class="w-4 h-4 flex-shrink-0 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <span class="text-sm truncate">{{ $session->title }}</span>
                            </div>
                            <button wire:click.stop="deleteSession({{ $session->id }})" class="opacity-0 group-hover:opacity-100 p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-all flex-shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    @empty
                        <div class="px-3 py-4 text-center text-sm text-gray-400 italic">
                            No recent chats
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        {{-- Auth Section --}}
        <div class="p-4 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
            @auth
                <div class="flex items-center space-x-2 truncate">
                    <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-700 font-bold shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span class="text-sm font-medium text-gray-700 truncate">{{ auth()->user()->name }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Log out">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </button>
                </form>
            @else
                <div class="w-full flex justify-between space-x-2">
                    <button type="button" @click="$dispatch('open-auth-modal', { mode: 'login' })" class="flex-1 text-center py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all shadow-sm">
                        Log in
                    </button>
                    <button type="button" @click="$dispatch('open-auth-modal', { mode: 'register' })" class="flex-1 text-center py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-all shadow-sm">
                        Sign up
                    </button>
                </div>
            @endauth
        </div>
    </div>

    {{-- Main Chat Area --}}
    <div class="flex-1 flex flex-col h-full min-w-0 relative">
        {{-- Sidebar Toggle Button --}}
        <button @click="sidebarOpen = !sidebarOpen" class="absolute top-4 left-4 z-20 p-2 text-gray-500 hover:bg-gray-100 rounded-lg bg-white border border-gray-200 shadow-sm transition-all hidden lg:block" title="Toggle Sidebar">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
            </svg>
        </button>

        {{-- Content Area --}}
        <div class="flex-1 overflow-y-auto scroll-smooth pt-20 lg:pt-4" x-ref="chatContainer">
        @if(empty($messages) && !$loading)
            {{-- Empty State - Gemini Style --}}
            <div class="h-full flex flex-col items-center justify-center px-4">
                <div class="relative mb-6">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500 shadow-lg shadow-purple-200/50 flex items-center justify-center">
                        <img src="{{ asset('images/konark-logo.svg') }}" alt="Konark" class="w-9 h-9 sm:w-11 sm:h-11 brightness-0 invert">
                    </div>
                </div>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-medium text-gray-800 mb-3 sm:mb-4">Hello, there</h1>
                <p class="text-gray-600 mb-8 text-base sm:text-lg">How can I help you code today?</p>            </div>
        @else
            {{-- Messages - Refined Style --}}
            <div class="max-w-3xl mx-auto">
                @foreach($messages as $index => $msg)
                    @if($msg['role'] === 'user')
                        {{-- User Message - Right Aligned --}}
                        <div class="group py-5 animate-fade-in @if($editingIndex === $index) bg-amber-50/80 rounded-2xl mx-4 @endif">
                            <div class="px-4 sm:px-0">
                                <div class="flex justify-end">
                                    <div class="max-w-[85%] sm:max-w-[70%]">
                                        <div class="bg-white border border-gray-100 rounded-3xl px-5 py-3.5 shadow-lg shadow-black/50">
                                            @if(isset($msg['mode']))
                                                <div class="mb-1.5 flex items-center space-x-2">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium
                                                        {{ $msg['mode'] === 'code' ? 'bg-emerald-500/20 text-emerald-300' : '' }}
                                                        {{ $msg['mode'] === 'review' ? 'bg-purple-500/20 text-purple-300' : '' }}
                                                        {{ $msg['mode'] === 'bugs' ? 'bg-red-500/20 text-red-300' : '' }}
                                                        {{ $msg['mode'] === 'plan' ? 'bg-blue-500/20 text-blue-300' : '' }}
                                                    ">
                                                        {{ $modes[$msg['mode']]['label'] ?? $msg['mode'] }}
                                                    </span>
                                                    @if(isset($msg['language']) && $msg['language'] && $msg['mode'] === 'code')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium /10 text-gray-300">
                                                            {{ $languages[$msg['language']] ?? $msg['language'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                            <p class="text-[15px] text-gray-800 whitespace-pre-wrap leading-relaxed">{{ $msg['content'] }}</p>
                                        </div>
                                        {{-- Action Buttons --}}
                                        <div class="mt-2.5 flex items-center justify-end space-x-1.5 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                            <button
                                                type="button"
                                                wire:click="startEdit({{ $index }})"
                                                class="inline-flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg text-xs text-gray-600 hover:text-gray-700 hover:bg-gray-50 transition-colors"
                                                title="Edit message"
                                            >
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                                <span>Edit</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Assistant Message - Left Aligned --}}
                        <div class="group py-5 animate-slide-up">
                            <div class="px-4 sm:px-0">
                                <div class="flex items-start space-x-4">
                                    {{-- Assistant Avatar --}}
                                    <div class="flex-shrink-0 mt-0.5">
                                        <div class="w-9 h-9 rounded-xl bg-blue-600 shadow-lg shadow-indigo-200/50 flex items-center justify-center overflow-hidden">
                                            <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-5 h-5">
                                        </div>
                                    </div>
                                    {{-- Message Content --}}
                                    <div class="flex-1 min-w-0">
                                        <div class="mb-1.5">
                                            <span class="text-sm font-medium text-gray-700">Konark</span>
                                        </div>
                                        {{-- Thinking/Reasoning Section --}}
                                        @if(!empty($msg['thinking']))
                                            <div class="mb-3">
                                                <button
                                                    type="button"
                                                    x-on:click="toggleThinking({{ $index }})"
                                                    class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-gradient-to-r from-teal-500/10 to-cyan-500/10 text-teal-300 hover:from-teal-500/20 hover:to-cyan-500/20 transition-colors border border-teal-500/30 shadow-sm"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                                    </svg>
                                                    <span>Thinking process</span>
                                                    <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': expandedThinking[{{ $index }}] }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                                    </svg>
                                                </button>
                                                <div
                                                    x-show="expandedThinking[{{ $index }}]"
                                                    x-transition:enter="transition ease-out duration-300"
                                                    x-transition:enter-start="opacity-0 max-h-0"
                                                    x-transition:enter-end="opacity-100 max-h-[500px]"
                                                    x-transition:leave="transition ease-in duration-200"
                                                    x-transition:leave-start="opacity-100 max-h-[500px]"
                                                    x-transition:leave-end="opacity-0 max-h-0"
                                                    class="mt-2.5 overflow-hidden"
                                                >
                                                    <div class="bg-gradient-to-br from-teal-50 via-cyan-50 to-blue-50 border border-teal-200/50 rounded-2xl p-4 shadow-sm">
                                                        <div class="flex items-center space-x-2 mb-2">
                                                            <div class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-pulse"></div>
                                                            <span class="text-xs font-medium text-teal-600 uppercase tracking-wide">Reasoning</span>
                                                        </div>
                                                        <div class="text-sm text-teal-800/90 leading-relaxed whitespace-pre-wrap font-mono">{{ $msg['thinking'] }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        {{-- Main Response Content --}}
                                        <div class="text-[15px] text-gray-800 leading-[1.7]" x-html="formatCode(@js($msg['content']))"></div>

                                        {{-- Action Buttons --}}
                                        <div class="mt-3 flex items-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                            <button
                                                type="button"
                                                x-on:click="copyToClipboard(@js($msg['content']), $el)"
                                                class="inline-flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg text-xs text-gray-600 hover:text-gray-700 hover:bg-gray-50 transition-colors"
                                            >
                                                <svg class="w-3.5 h-3.5 copy-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                                </svg>
                                                <span class="copy-text">Copy</span>
                                            </button>
                                            @if($index > 0 && $messages[$index - 1]['role'] === 'user' && !$loading && $editingIndex < 0)
                                                <button
                                                    type="button"
                                                    wire:click="startEdit({{ $index - 1 }})"
                                                    class="inline-flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg text-xs text-gray-600 hover:text-gray-700 hover:bg-gray-50 transition-colors"
                                                    title="Edit the message that generated this response"
                                                >
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                    <span>Edit</span>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

                {{-- Streaming Response Display (Alpine.js - instant updates) --}}
                <div x-show="streamActive" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="py-5">
                    <div class="px-4 sm:px-0">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 mt-0.5">
                                <div class="w-9 h-9 rounded-xl bg-blue-600 shadow-lg shadow-indigo-200/50 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-5 h-5">
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="mb-1.5">
                                    <span class="text-sm font-medium text-gray-700">Konark</span>
                                </div>
                                {{-- Thinking --}}
                                <div x-show="streamThinking" class="mb-3">
                                    <button
                                        type="button"
                                        x-on:click="streamThinkingOpen = !streamThinkingOpen"
                                        class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-gradient-to-r from-teal-500/10 to-cyan-500/10 text-teal-300 hover:from-teal-500/20 hover:to-cyan-500/20 transition-colors border border-teal-500/30 shadow-sm"
                                    >
                                        <svg class="w-3.5 h-3.5 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                        </svg>
                                        <span x-text="streamThinking ? 'Thinking...' : 'Thinking'"></span>
                                        <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': streamThinkingOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                    <div x-show="streamThinkingOpen" x-transition class="mt-2.5">
                                        <div class="bg-gradient-to-br from-teal-50 via-cyan-50 to-blue-50 border border-teal-200/50 rounded-2xl p-4 shadow-sm">
                                            <div class="flex items-center space-x-2 mb-2">
                                                <div class="w-1.5 h-1.5 rounded-full bg-teal-500 animate-pulse"></div>
                                                <span class="text-xs font-medium text-teal-600 uppercase tracking-wide">Reasoning</span>
                                            </div>
                                            <div class="text-sm text-teal-800/90 leading-relaxed whitespace-pre-wrap font-mono"><span x-text="streamThinking"></span><span class="inline-block w-0.5 h-4 bg-teal-500 animate-pulse ml-0.5"></span></div>
                                        </div>
                                    </div>
                                </div>
                                {{-- Response --}}
                                <div x-show="streamResponse" class="text-[15px] text-gray-800 leading-[1.7]" x-html="formatCode(streamResponse)"></div>
                                {{-- Loading dots (before any content) --}}
                                <div x-show="!streamThinking && !streamResponse" class="flex items-center space-x-3">
                                    <div class="flex items-center space-x-1">
                                        <div class="w-2 h-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 animate-bounce" style="animation-delay: 0s;"></div>
                                        <div class="w-2 h-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 animate-bounce" style="animation-delay: 0.15s;"></div>
                                        <div class="w-2 h-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 animate-bounce" style="animation-delay: 0.3s;"></div>
                                    </div>
                                    <span class="text-sm text-gray-600">Preparing response...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Loading Indicator --}}
                @if($loading && !$isStreaming)
                    <div class="py-5 animate-fade-in">
                        <div class="px-4 sm:px-0">
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0 mt-0.5">
                                <div class="w-9 h-9 rounded-xl bg-blue-600 shadow-lg shadow-indigo-200/50 flex items-center justify-center overflow-hidden">
                                    <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-5 h-5">
                                </div>
                            </div>
                            <div class="flex-1 min-w-0 pt-1">
                                <div class="mb-2">
                                    <span class="text-sm font-medium text-gray-700">Konark</span>
                                    </div>
                                    <div class=" rounded-2xl p-4 shadow-sm border border-gray-100">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex items-center space-x-1.5">
                                                <div class="w-2 h-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 animate-bounce" style="animation-delay: 0s;"></div>
                                                <div class="w-2 h-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 animate-bounce" style="animation-delay: 0.15s;"></div>
                                                <div class="w-2 h-2 rounded-full bg-gradient-to-r from-indigo-500 to-purple-500 animate-bounce" style="animation-delay: 0.3s;"></div>
                                            </div>
                                            <span class="text-sm text-gray-600" x-data x-text="$wire.statusMessage || 'Thinking...'"></span>
                                        </div>
                                        <div class="mt-3 flex items-center space-x-3">
                                            <div class="flex items-center space-x-1.5">
                                                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span class="text-xs text-gray-600" x-data="{ elapsed: 0 }" x-init="setInterval(() => elapsed++, 1000)" x-text="elapsed + 's elapsed'"></span>
                                            </div>
                                            @if($language && $mode === 'code')
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-medium bg-gray-50 text-gray-600">
                                                    {{ $languages[$language] ?? $language }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Spacer for scroll --}}
                <div class="h-4" x-ref="bottomSpacer"></div>
            </div>
        @endif
    </div>

    {{-- Input Area - Gemini Style --}}
    <div class="flex-shrink-0 border-t border-gray-200/60 ">
        <div class="max-w-3xl mx-auto px-4 py-4">

            {{-- Edit Mode Banner --}}
            @if($editingIndex >= 0)
                <div class="mb-3 bg-gradient-to-r from-amber-50 via-orange-50 to-yellow-50 border border-amber-200/60 rounded-2xl px-4 py-3 flex items-center justify-between shadow-sm shadow-amber-100/30">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-400 to-orange-400 flex items-center justify-center shadow-md shadow-amber-200/50">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-amber-800 block">Editing message {{ $editingIndex + 1 }}</span>
                            <span class="text-xs text-amber-600/70 block">Press Enter to save or click ✕ to cancel</span>
                        </div>
                    </div>
                    <button
                        type="button"
                        wire:click="cancelEdit"
                        class="w-8 h-8 rounded-xl flex items-center justify-center text-amber-500 hover:text-amber-700 hover:bg-amber-100/80 transition-all duration-200"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Error Banner --}}
            @if($error)
                <div class="mb-3 bg-gradient-to-r from-red-50 via-rose-50 to-pink-50 border border-red-200/60 rounded-2xl px-4 py-3 flex items-start space-x-3 shadow-sm shadow-red-100/30">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-400 to-rose-500 flex items-center justify-center flex-shrink-0 mt-0.5 shadow-md shadow-red-200/50">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold text-red-800">Something went wrong</p>
                        <p class="text-sm text-red-600/80 mt-0.5">{{ $error }}</p>
                    </div>
                    <button
                        type="button"
                        wire:click="$set('error', null)"
                        class="w-7 h-7 rounded-lg flex items-center justify-center text-red-400 hover:text-red-600 hover:bg-red-500/20/80 transition-all duration-200 flex-shrink-0 mt-0.5"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Chat Input Box --}}
            <form wire:submit.prevent="send" class="relative">
                <div class="relative rounded-2xl transition-all duration-300"
                     x-data="{ isDropping: false }"
                     x-on:dragover.prevent="isDropping = true"
                     x-on:dragleave.prevent="isDropping = false"
                     x-on:drop.prevent="isDropping = false; if ($event.dataTransfer.files.length > 0) $wire.uploadMultiple('attachments', $event.dataTransfer.files)"
                     :class="isDropping ? 'bg-indigo-50/50 ring-2 ring-indigo-400 outline-dashed outline-2 outline-indigo-400' : 'bg-white'"
                >

                    {{-- Attachments Preview --}}
                    @if(!empty($attachments))
                        <div class="px-4 pt-3 flex flex-wrap gap-2">
                            @foreach($attachments as $index => $file)
                                <div class="flex items-center space-x-2 bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1.5">
                                    <svg class="w-4 h-4 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    <span class="text-xs text-gray-700 max-w-[150px] truncate" title="{{ $file->getClientOriginalName() }}">{{ $file->getClientOriginalName() }}</span>
                                    <button type="button" wire:click="removeAttachment({{ $index }})" class="text-gray-400 hover:text-red-500 transition-colors shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Upload Loading Indicator --}}
                    <div wire:loading wire:target="attachments" class="px-4 pt-3">
                        <div class="flex items-center space-x-2 text-indigo-500 text-xs font-medium bg-indigo-50/50 rounded-lg px-3 py-2 w-fit">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Processing file(s)...</span>
                        </div>
                    </div>

                    {{-- Textarea --}}
                    <div class="px-4 pt-3 pb-2 relative">
                        {{-- File Mention Dropdown --}}
                        <div x-show="showFileMention && filteredFiles.length > 0" 
                             @click.away="showFileMention = false"
                             class="absolute left-4 bottom-full mb-2 w-72 bg-white border border-gray-200 rounded-xl shadow-lg z-50 overflow-hidden"
                             style="display: none; max-height: 250px; overflow-y: auto;">
                            <div class="px-3 py-2 bg-gray-50 border-b border-gray-100 text-xs font-semibold text-gray-500">
                                Select a file
                            </div>
                            <ul>
                                <template x-for="file in filteredFiles" :key="file">
                                    <li>
                                        <button type="button" 
                                                @click="insertMention(file)" 
                                                class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-colors truncate">
                                            <span x-text="file"></span>
                                        </button>
                                    </li>
                                </template>
                            </ul>
                        </div>
                        
                        <textarea
                            wire:model.live.debounce.300ms="message"
                            rows="1"
                            class="w-full px-1 py-1 text-[15px] text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-0 focus-visible:outline-none border-none resize-none bg-transparent leading-relaxed"
                            placeholder="{{ $editingIndex >= 0 ? 'Edit your message...' : 'What can I help you build?' }}"
                            style="min-height: 24px; max-height: 200px;"
                            x-ref="textarea"
                            x-on:input="handleInput($event)"
                            x-init="autoResize($el)"
                            @keydown.escape="showFileMention = false"
                        ></textarea>
                    </div>

                    {{-- Separator line removed --}}

                    {{-- Bottom Toolbar --}}
                    <div class="flex flex-wrap items-center justify-between gap-2 px-3 py-2.5">
                        <div class="flex flex-wrap items-center gap-1">
                            {{-- Selected Project Indicator --}}
                            @if($projectId)
                                @php
                                    $selectedProject = collect($this->projects)->firstWhere('id', $projectId);
                                @endphp
                                @if($selectedProject)
                                    <div class="inline-flex items-center space-x-1 px-2.5 py-1 mr-1 rounded-md bg-indigo-50 border border-indigo-100 text-xs font-medium text-indigo-700" title="Selected Workspace Project">
                                        <svg class="w-3.5 h-3.5 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path></svg>
                                        <span class="truncate max-w-[120px]">{{ $selectedProject->name }}</span>
                                    </div>
                                @endif
                            @endif
                            {{-- Attachment Button --}}
                            <div class="relative">
                                <input type="file" wire:model.live="attachments" multiple class="hidden" id="file-upload" accept=".png,.jpg,.jpeg,.txt,.pdf,.docx,.csv">
                                <label for="file-upload" class="cursor-pointer inline-flex items-center justify-center p-1.5 rounded-lg transition-all duration-300 {{ !empty($attachments) ? 'text-indigo-600 bg-indigo-50' : 'text-gray-500 hover:text-indigo-500 hover:bg-indigo-50/50' }}" title="Attach files (Max 50MB)">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                    @if(!empty($attachments))
                                        <span class="absolute -top-1 -right-1 flex h-3 w-3 items-center justify-center rounded-full bg-indigo-500 text-[9px] font-bold text-white shadow-sm ring-2 ring-white">
                                            {{ count($attachments) }}
                                        </span>
                                    @endif
                                </label>
                            </div>
                            {{-- Clear --}}
                            @if(count($messages) > 0 && $editingIndex < 0 && !$loading)
                                <button
                                    type="button"
                                    wire:click="clear"
                                    class="inline-flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium text-gray-500 hover:text-red-400 hover:bg-red-500/10 transition-all duration-200"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    <span class="hidden sm:inline">Clear</span>
                                </button>
                            @endif

                            {{-- Model selector --}}
                            <div class="relative">
                                <select
                                    wire:model.live="selectedModel"
                                    class="appearance-none bg-transparent text-xs font-medium text-gray-600 hover:text-gray-700 hover:bg-gray-50/80 rounded-lg px-2.5 py-1.5 pr-7 border-0 focus:ring-0 focus:outline-none cursor-pointer transition-all duration-200"
                                    style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 20 20%27 fill=%27%239ca3af%27><path fill-rule=%27evenodd%27 d=%27M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z%27 clip-rule=%27evenodd%27/></svg>'); background-repeat: no-repeat; background-position: right 6px center; background-size: 14px;"
                                >
                                    @foreach($models as $modelId => $modelData)
                                        <option value="{{ $modelId }}">{{ $modelData['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Language selector (code mode) --}}
                            @if($mode === 'code')
                                <div class="relative">
                                    <select
                                        wire:model.live="language"
                                        class="appearance-none bg-transparent text-xs font-medium text-gray-600 hover:text-gray-700 hover:bg-gray-50/80 rounded-lg px-2.5 py-1.5 pr-7 border-0 focus:ring-0 focus:outline-none cursor-pointer transition-all duration-200"
                                        style="background-image: url('data:image/svg+xml;utf8,<svg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 20 20%27 fill=%27%239ca3af%27><path fill-rule=%27evenodd%27 d=%27M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z%27 clip-rule=%27evenodd%27/></svg>'); background-repeat: no-repeat; background-position: right 6px center; background-size: 14px;"
                                    >
                                        @foreach($languages as $key => $label)
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            {{-- Mode Dropdown (beside language) --}}
                            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                                <button
                                    type="button"
                                    x-on:click="open = !open"
                                    class="inline-flex items-center space-x-1.5 px-2.5 py-1.5 rounded-lg text-xs font-medium transition-all duration-200
                                        {{ $mode === 'code' ? 'text-emerald-600 hover:bg-emerald-500/10' : '' }}
                                        {{ $mode === 'review' ? 'text-purple-600 hover:bg-purple-500/10' : '' }}
                                        {{ $mode === 'bugs' ? 'text-red-600 hover:bg-red-500/10' : '' }}
                                        {{ $mode === 'plan' ? 'text-blue-600 hover:bg-indigo-500/10' : '' }}
                                        {{ !in_array($mode, ['code','review','bugs','plan']) ? 'text-gray-600 hover:bg-gray-50' : '' }}
                                    "
                                >
                                    @if($mode === 'code')
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                    @elseif($mode === 'review')
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @elseif($mode === 'bugs')
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    @elseif($mode === 'plan')
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path></svg>
                                    @endif
                                    <span>{{ $modes[$mode]['label'] ?? 'Mode' }}</span>
                                    <svg class="w-3 h-3 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>

                                {{-- Dropdown --}}
                                <div
                                    x-show="open"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                                    class="absolute left-0 bottom-full mb-2 w-56  rounded-xl shadow-2xl shadow-gray-200/60 border border-gray-100 z-50 overflow-hidden"
                                >
                                    <div class="p-1.5">
                                        <button
                                            type="button"
                                            x-on:click="$wire.set('mode', 'code'); open = false"
                                            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-left transition-colors duration-150 {{ $mode === 'code' ? 'bg-emerald-500/10 text-emerald-700' : 'text-gray-700 hover:bg-white' }}"
                                        >
                                            <div class="w-8 h-8 rounded-lg {{ $mode === 'code' ? 'bg-emerald-500/20' : 'bg-gray-50' }} flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 {{ $mode === 'code' ? 'text-emerald-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                            </div>
                                            <div>
                                                <span class="text-sm font-medium block">Write Code</span>
                                                <span class="text-xs {{ $mode === 'code' ? 'text-emerald-400/70' : 'text-gray-500' }} block">Generate code from description</span>
                                            </div>
                                        </button>
                                        <button
                                            type="button"
                                            x-on:click="$wire.set('mode', 'review'); open = false"
                                            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-left transition-colors duration-150 {{ $mode === 'review' ? 'bg-purple-500/10 text-purple-700' : 'text-gray-700 hover:bg-white' }}"
                                        >
                                            <div class="w-8 h-8 rounded-lg {{ $mode === 'review' ? 'bg-purple-500/20' : 'bg-gray-50' }} flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 {{ $mode === 'review' ? 'text-purple-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                            <div>
                                                <span class="text-sm font-medium block">Code Review</span>
                                                <span class="text-xs {{ $mode === 'review' ? 'text-purple-400/70' : 'text-gray-500' }} block">Review and suggest improvements</span>
                                            </div>
                                        </button>
                                        <button
                                            type="button"
                                            x-on:click="$wire.set('mode', 'bugs'); open = false"
                                            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-left transition-colors duration-150 {{ $mode === 'bugs' ? 'bg-red-500/10 text-red-700' : 'text-gray-700 hover:bg-white' }}"
                                        >
                                            <div class="w-8 h-8 rounded-lg {{ $mode === 'bugs' ? 'bg-red-500/20' : 'bg-gray-50' }} flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 {{ $mode === 'bugs' ? 'text-red-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </div>
                                            <div>
                                                <span class="text-sm font-medium block">Debug Bugs</span>
                                                <span class="text-xs {{ $mode === 'bugs' ? 'text-red-400/70' : 'text-gray-500' }} block">Find and fix errors</span>
                                            </div>
                                        </button>
                                        <button
                                            type="button"
                                            x-on:click="$wire.set('mode', 'plan'); open = false"
                                            class="w-full flex items-center space-x-3 px-3 py-2.5 rounded-lg text-left transition-colors duration-150 {{ $mode === 'plan' ? 'bg-indigo-500/10 text-blue-700' : 'text-gray-700 hover:bg-white' }}"
                                        >
                                            <div class="w-8 h-8 rounded-lg {{ $mode === 'plan' ? 'bg-indigo-500/20' : 'bg-gray-50' }} flex items-center justify-center flex-shrink-0">
                                                <svg class="w-4 h-4 {{ $mode === 'plan' ? 'text-blue-600' : 'text-gray-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                            </div>
                                            <div>
                                                <span class="text-sm font-medium block">Create Plan</span>
                                                <span class="text-xs {{ $mode === 'plan' ? 'text-indigo-400/70' : 'text-gray-500' }} block">Build a technical roadmap</span>
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Enhance Prompt Toggle --}}
                            <button
                                type="button"
                                wire:click="enhancePrompt"
                                wire:loading.attr="disabled"
                                class="relative p-1.5 rounded-lg transition-all duration-300 text-gray-500 hover:text-indigo-500 hover:bg-indigo-50/50 disabled:opacity-50 disabled:cursor-not-allowed"
                                title="Enhance prompt for fewer tokens"
                            >
                                <svg wire:loading.remove wire:target="enhancePrompt" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <svg wire:loading wire:target="enhancePrompt" class="w-4 h-4 animate-spin text-indigo-500" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </button>

                            {{-- Think Bulb Toggle --}}
                            @if($modelThinkingType !== 'none')
                                <button
                                    type="button"
                                    wire:click="$toggle('showThinking')"
                                    class="relative p-1.5 rounded-lg transition-all duration-300 {{ $showThinking ? 'text-amber-500 bg-amber-50 hover:bg-amber-100' : 'text-gray-500 hover:text-amber-500 hover:bg-amber-50/50' }}"
                                    title="{{ $showThinking ? 'Thinking enabled' : 'Thinking disabled' }}"
                                >
                                    @if($showThinking)
                                        <span class="absolute -inset-0.5 bg-amber-400/30 rounded-lg blur-sm animate-pulse"></span>
                                    @endif
                                    <svg class="w-4 h-4 relative z-10" fill="{{ $showThinking ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                    </svg>
                                </button>
                            @endif
                        </div>

                        <div class="flex items-center space-x-2.5">
                            {{-- Keyboard hint --}}
                            <span class="text-[11px] text-gray-500/70 hidden sm:inline select-none">
                                <kbd class="px-1.5 py-0.5 bg-gray-50 border border-gray-200/80 rounded text-[10px] font-mono text-gray-600">↑</kbd>
                                {{ $editingIndex >= 0 ? 'save' : 'send' }}
                            </span>

                            {{-- Send / Save Button --}}
                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                :disabled="$wire.loading"
                                class="group/btn relative w-10 h-10 rounded-xl flex items-center justify-center transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed disabled:shadow-none {{ $editingIndex >= 0
                                    ? 'bg-gradient-to-br from-amber-400 to-orange-500 hover:from-amber-500 hover:to-orange-600 shadow-lg shadow-amber-200/60 hover:shadow-xl hover:shadow-amber-300/50 hover:scale-105'
                                    : 'bg-gradient-to-br from-indigo-500 via-purple-500 to-indigo-600 hover:from-indigo-600 hover:via-purple-600 hover:to-indigo-700 shadow-lg shadow-indigo-200/60 hover:shadow-xl hover:shadow-indigo-300/50 hover:scale-105'
                                }}"
                            >
                                <span class="absolute inset-0 rounded-xl bg-white/20 opacity-0 group-hover/btn:opacity-100 transition-opacity duration-300"></span>
                                @if($editingIndex >= 0)
                                    <svg class="w-[18px] h-[18px] text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg class="w-[18px] h-[18px] text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                    </svg>
                                @endif
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <p class="text-center text-[11px] text-gray-500/60 mt-2.5 select-none">
                Konark AI can make mistakes. Check important info.
            </p>
        </div>
    </div>
</div>

@script
<script>
    Livewire.on('messageSent', () => {
        setTimeout(() => {
            const container = document.querySelector('[x-ref="chatContainer"]');
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }
        }, 100);
    });
</script>
@endscript

    {{-- Project Modal --}}
    @if($showProjectModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-gray-900/75 backdrop-blur-sm transition-opacity" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        {{-- Backdrop click area --}}
        <div class="absolute inset-0" wire:click="$set('showProjectModal', false)"></div>
        
        {{-- Modal Content --}}
        <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-2xl p-6 overflow-hidden transform transition-all border border-gray-100">
            <div>
                <div class="mt-2 text-center sm:mt-3">
                    <h3 class="text-xl leading-6 font-semibold text-gray-900" id="modal-title">
                        Add Local Project Workspace
                    </h3>
                    <div class="mt-3">
                        <p class="text-sm text-gray-500 mb-5">
                            You can provide an absolute path to a project on this server, upload a ZIP of your code, or leave both blank to create a new empty workspace on the server.
                        </p>
                        <div class="space-y-4">
                            <div>
                                <label for="newProjectName" class="block text-sm font-medium text-gray-700 text-left mb-1">Project Name</label>
                                <input type="text" wire:model="newProjectName" id="newProjectName" class="block w-full border border-gray-300 rounded-lg shadow-sm py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors" placeholder="e.g. My Awesome Project">
                                @error('newProjectName') <span class="text-red-500 text-xs block mt-1 text-left">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="newProjectPath" class="block text-sm font-medium text-gray-700 text-left mb-1">Absolute Path (Optional for Server)</label>
                                <div class="flex">
                                    <input type="text" wire:model="newProjectPath" id="newProjectPath" class="block w-full border border-gray-300 rounded-l-lg shadow-sm py-2.5 px-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-colors" placeholder="e.g. /var/www/my-app or leave blank">
                                    <button type="button" wire:click="openDirectoryBrowser" class="inline-flex items-center px-4 py-2 border border-l-0 border-gray-300 rounded-r-lg bg-gray-50 text-sm font-medium text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500">
                                        Browse...
                                    </button>
                                </div>
                                @error('newProjectPath') <span class="text-red-500 text-xs block mt-1 text-left">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="relative flex items-center py-2">
                                <div class="flex-grow border-t border-gray-200"></div>
                                <span class="flex-shrink-0 mx-4 text-gray-400 text-sm">OR</span>
                                <div class="flex-grow border-t border-gray-200"></div>
                            </div>
                            
                            <div>
                                <label for="projectZip" class="block text-sm font-medium text-gray-700 text-left mb-1">Upload Project ZIP (Optional)</label>
                                <input type="file" wire:model="projectZip" id="projectZip" accept=".zip" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                                <div wire:loading wire:target="projectZip" class="text-sm text-indigo-600 mt-1">Uploading...</div>
                                @error('projectZip') <span class="text-red-500 text-xs block mt-1 text-left">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-6 sm:mt-8 sm:flex sm:flex-row-reverse">
                <button type="button" wire:click="addProject" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-5 py-2.5 bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto transition-colors">
                    Add Project
                </button>
                <button type="button" wire:click="$set('showProjectModal', false)" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-5 py-2.5 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto transition-colors">
                    Cancel
                </button>
            </div>
        </div>
    </div>
    @endif


</div>

<script>
function codingAssistant() {
    return {
        sidebarOpen: true,
        copiedMessage: null,
        expandedThinking: {},
        streamingAbort: null,
        streamThinking: '',
        streamResponse: '',
        streamActive: false,
        streamThinkingOpen: true,
        showFileMention: false,
        mentionQuery: '',
        cursorPosition: 0,
        get filteredFiles() {
            if (!this.showFileMention) return [];
            const files = this.$wire.projectFiles || [];
            if (!this.mentionQuery) return files.slice(0, 50);
            return files.filter(f => f.toLowerCase().includes(this.mentionQuery.toLowerCase())).slice(0, 50);
        },
        handleInput(e) {
            this.autoResize(e.target);
            const val = e.target.value;
            const cursorStart = e.target.selectionStart;
            let isMentioning = false;
            let query = '';
            for (let i = cursorStart - 1; i >= 0; i--) {
                if (val[i] === '@') {
                    isMentioning = true;
                    this.cursorPosition = i;
                    break;
                }
                if (/[\s]/.test(val[i])) {
                    break;
                }
                query = val[i] + query;
            }
            if (isMentioning) {
                this.showFileMention = true;
                this.mentionQuery = query;
            } else {
                this.showFileMention = false;
            }
        },
        insertMention(file) {
            const textarea = this.$refs.textarea;
            const val = textarea.value;
            const cursorStart = textarea.selectionStart;
            const before = val.substring(0, this.cursorPosition);
            let endOfWord = cursorStart;
            for (let i = cursorStart; i < val.length; i++) {
                if (/[\s]/.test(val[i])) break;
                endOfWord = i + 1;
            }
            const after = val.substring(endOfWord);
            const newText = before + '@' + file + ' ' + after;
            this.$wire.set('message', newText);
            this.showFileMention = false;
            this.mentionQuery = '';
            this.$nextTick(() => {
                textarea.focus();
                const newPos = this.cursorPosition + file.length + 2;
                textarea.selectionStart = textarea.selectionEnd = newPos;
                this.autoResize(textarea);
            });
        },
        init() {
            window.activeCodingAssistant = this;
            // Focus input on load
            this.$nextTick(() => {
                if (this.$refs.textarea) {
                    this.$refs.textarea.focus();
                }
            });

            Livewire.on('messageSent', () => {
                this.$nextTick(() => {
                    this.scrollToBottom();
                });
            });

            Livewire.on('startStream', (data) => {
                this.handleStream(data[0]);
            });
        },
        autoResize(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 200) + 'px';
        },
        scrollToBottom() {
            const container = this.$refs.chatContainer;
            if (container) {
                container.scrollTo({
                    top: container.scrollHeight,
                    behavior: 'smooth'
                });
            }
        },
        toggleThinking(index) {
            this.expandedThinking[index] = !this.expandedThinking[index];
        },
        async triggerFileEdit(path, b64Content, btnId) {
            const btn = document.getElementById(btnId);
            if (!btn) return;
            const originalText = btn.innerHTML;
            btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span class="font-medium font-sans text-sm">Applying...</span>`;
            btn.disabled = true;
            try {
                // Safely decode the base64 content
                const content = decodeURIComponent(escape(atob(b64Content)));
                await this.$wire.applyFileEdit(path, content);
                btn.innerHTML = `<svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span class="font-medium font-sans text-sm">Applied</span>`;
                btn.classList.replace('bg-indigo-600', 'bg-emerald-600');
                btn.classList.replace('hover:bg-indigo-500', 'hover:bg-emerald-500');
            } catch (err) {
                console.error(err);
                btn.innerHTML = originalText;
                btn.disabled = false;
                alert('Failed to apply file edit.');
            }
        },
        async handleStream(params) {
            const { message, images, mode, history, language, model, showThinking, project_id } = params;

            if (this.streamingAbort) {
                this.streamingAbort.abort();
            }
            this.streamingAbort = new AbortController();

            this.streamThinking = '';
            this.streamResponse = '';
            this.streamActive = true;
            this.streamThinkingOpen = true;
            this.$wire.startStream();

            try {
                const response = await fetch('/api/chat/stream', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
                        'Accept': 'text/event-stream',
                    },
                    body: JSON.stringify({ message, images, mode, history, language, model, showThinking, project_id }),
                    signal: this.streamingAbort.signal,
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }

                const reader = response.body.getReader();
                const decoder = new TextDecoder();
                let buffer = '';
                
                let accumulatedThinking = '';
                let accumulatedResponse = '';
                let lastUpdate = Date.now();

                while (true) {
                    const { done, value } = await reader.read();
                    if (done) {
                        if (accumulatedThinking) this.streamThinking += accumulatedThinking;
                        if (accumulatedResponse) this.streamResponse += accumulatedResponse;
                        this.$nextTick(() => this.scrollToBottom());
                        break;
                    }

                    buffer += decoder.decode(value, { stream: true });
                    const lines = buffer.split('\n');
                    buffer = lines.pop() || '';

                    for (const line of lines) {
                        const trimmed = line.trim();
                        if (!trimmed || !trimmed.startsWith('data: ')) continue;

                        const data = trimmed.slice(6);
                        if (data === '[DONE]') {
                            if (accumulatedThinking) this.streamThinking += accumulatedThinking;
                            if (accumulatedResponse) this.streamResponse += accumulatedResponse;
                            this.finalizeStream();
                            return;
                        }

                        try {
                            const parsed = JSON.parse(data);
                            if (parsed.error) {
                                this.$wire.streamError(parsed.error);
                                this.streamActive = false;
                                this.streamingAbort = null;
                                return;
                            }
                            if (parsed.type && parsed.content !== undefined) {
                                if (parsed.type === 'thinking') {
                                    accumulatedThinking += parsed.content;
                                } else if (parsed.type === 'content') {
                                    accumulatedResponse += parsed.content;
                                }
                            }
                        } catch (e) {
                            console.error('Parse error:', e, data);
                        }
                    }
                    
                    if (Date.now() - lastUpdate > 60) {
                        if (accumulatedThinking) {
                            this.streamThinking += accumulatedThinking;
                            accumulatedThinking = '';
                        }
                        if (accumulatedResponse) {
                            this.streamResponse += accumulatedResponse;
                            accumulatedResponse = '';
                        }
                        lastUpdate = Date.now();
                        this.$nextTick(() => this.scrollToBottom());
                    }
                }

                this.finalizeStream();
            } catch (error) {
                if (error.name === 'AbortError') return;
                console.error('Stream error:', error);
                this.$wire.streamError(error.message || 'Stream failed');
                this.streamActive = false;
                this.streamingAbort = null;
            }
        },
        finalizeStream() {
            const thinking = this.streamThinking;
            const content = this.streamResponse;
            this.streamActive = false;
            this.streamingAbort = null;
            this.$wire.finishStream(content, thinking);
        },
        formatCode(text) {
            if (!text) return '';

            let formatted = text;
            const codeBlocks = [];
            const tables = [];

            // 0. Extract <file_edit> blocks
            formatted = formatted.replace(/<file_edit\s+path="([^"]+)">([\s\S]*?)<\/file_edit>/g, (match, path, code) => {
                const id = 'fileedit-' + Math.random().toString(36).substr(2, 9);
                const btnId = 'btn-' + Math.random().toString(36).substr(2, 9);
                const safePath = this.escapeHtml(path);
                const safeCode = this.escapeHtml(code.trim());
                // Base64 encode the code to pass safely via HTML attributes
                const b64Code = btoa(unescape(encodeURIComponent(code.trim())));
                
                const html = `<div class="relative my-6 rounded-2xl overflow-hidden border border-indigo-200/60 shadow-xl shadow-indigo-200/40 bg-[#0d1117] group">
                    <div class="flex items-center justify-between px-4 py-3 bg-gradient-to-r from-indigo-900 to-gray-800 border-b border-indigo-700/60">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span class="text-sm text-indigo-100 font-mono font-medium">${safePath}</span>
                        </div>
                        <button id="${btnId}" onclick="this.dispatchEvent(new CustomEvent('applyfile', {detail: {path: '${safePath}', content: '${b64Code}'}, bubbles: true}))" class="inline-flex items-center px-4 py-1.5 rounded-lg text-sm bg-indigo-600 text-white hover:bg-indigo-500 transition-all duration-200 shadow-md">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            <span class="font-medium font-sans">Apply to File</span>
                        </button>
                    </div>
                    <pre class="p-5 overflow-x-auto"><code id="${id}" class="text-[13.5px] text-gray-100 font-mono leading-relaxed block">${safeCode}</code></pre>
                </div>`;
                
                codeBlocks.push(html);
                return `___CODEBLOCK_${codeBlocks.length - 1}___`;
            });

            // 1. Extract Code blocks
            formatted = formatted.replace(/```(\w+)?\n([\s\S]*?)```/g, (match, lang, code) => {
                const language = lang || 'text';
                const id = 'code-' + Math.random().toString(36).substr(2, 9);
                const isCommand = ['bash', 'sh', 'shell', 'cmd', 'powershell'].includes(language.toLowerCase());
                const headerText = isCommand ? 'Terminal' : language;
                
                const html = `<div class="relative my-6 rounded-2xl overflow-hidden border border-gray-200/60 shadow-xl shadow-gray-200/40 bg-[#0d1117] group">
                    <div class="flex items-center justify-between px-4 py-3 bg-gradient-to-r from-gray-900 to-gray-800 border-b border-gray-700/60">
                        <div class="flex items-center space-x-3">
                            <div class="flex space-x-1.5">
                                <div class="w-3 h-3 rounded-full bg-red-500/90 shadow-sm"></div>
                                <div class="w-3 h-3 rounded-full bg-yellow-500/90 shadow-sm"></div>
                                <div class="w-3 h-3 rounded-full bg-green-500/90 shadow-sm"></div>
                            </div>
                            <span class="text-xs text-gray-400 font-mono font-medium tracking-wider uppercase ml-2">${this.escapeHtml(headerText)}</span>
                        </div>
                        <button onclick="copyCodeBlock('${id}', this)" class="inline-flex items-center space-x-1.5 px-3 py-1.5 rounded-lg text-xs text-gray-400 hover:bg-gray-700/50 hover:text-white transition-all duration-200 focus:ring-2 focus:ring-indigo-500/50">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            <span class="font-medium font-sans">Copy</span>
                        </button>
                    </div>
                    <pre class="p-5 overflow-x-auto"><code id="${id}" class="text-[13.5px] text-gray-100 font-mono leading-relaxed block">${this.escapeHtml(code.trim())}</code></pre>
                </div>`;
                
                codeBlocks.push(html);
                return `___CODEBLOCK_${codeBlocks.length - 1}___`;
            });

            // 2. Extract Tables
            formatted = formatted.replace(/(?:\|.*\|\n?)+/g, (match) => {
                if (!match.includes('|-')) return match;
                
                const rows = match.trim().split('\n');
                let html = '<div class="overflow-x-auto my-6 rounded-xl border border-gray-200 shadow-sm"><table class="w-full text-sm text-left text-gray-700">';
                
                let isHead = true;
                rows.forEach((row, index) => {
                    if (row.match(/^\|[\s-:]+\|$/)) {
                        isHead = false;
                        html += '</thead><tbody class="divide-y divide-gray-100">';
                        return;
                    }
                    
                    let cells = row.split('|');
                    cells.shift();
                    cells.pop();
                    
                    if (cells.length === 0) return;
                    
                    if (isHead && index === 0) {
                        html += '<thead class="bg-gray-50 text-gray-700 uppercase font-semibold text-xs border-b border-gray-200"><tr>';
                        cells.forEach(cell => {
                            html += `<th class="px-6 py-4 whitespace-nowrap">${this.parseInline(cell.trim())}</th>`;
                        });
                        html += '</tr>';
                    } else if (!isHead) {
                        html += '<tr class="hover:bg-gray-50/50 transition-colors bg-white">';
                        cells.forEach(cell => {
                            html += `<td class="px-6 py-4">${this.parseInline(cell.trim())}</td>`;
                        });
                        html += '</tr>';
                    }
                });
                
                html += '</tbody></table></div>';
                tables.push(html);
                return `___TABLE_${tables.length - 1}___`;
            });

            // 3. Blockquotes
            formatted = formatted.replace(/^> (.+)$/gm, '<blockquote class="border-l-4 border-indigo-500 bg-indigo-50/50 pl-4 py-3 pr-4 my-5 rounded-r-xl text-gray-800 italic font-medium">$1</blockquote>');

            // 4. Headers
            formatted = formatted.replace(/^### (.+)$/gm, '<h3 class="text-lg font-bold text-gray-900 mt-8 mb-4 tracking-tight">$1</h3>');
            formatted = formatted.replace(/^## (.+)$/gm, '<h2 class="text-xl font-bold text-gray-900 mt-10 mb-4 tracking-tight">$1</h2>');
            formatted = formatted.replace(/^# (.+)$/gm, '<h1 class="text-2xl font-extrabold text-gray-900 mt-10 mb-5 tracking-tight">$1</h1>');
            
            // 5. Lists
            formatted = formatted.replace(/^- (.+)$/gm, '<li class="relative pl-6 py-1"><span class="absolute left-2 top-3 w-1.5 h-1.5 rounded-full bg-indigo-500"></span><span class="block text-gray-700 leading-relaxed">$1</span></li>');
            formatted = formatted.replace(/^\d+\. (.+)$/gm, '<li class="ml-6 list-decimal text-gray-700 leading-relaxed py-1 marker:text-indigo-600 marker:font-semibold">$1</li>');
            formatted = formatted.replace(/((?:<li[^>]*>.*<\/li>\n?)+)/g, '<ul class="my-4 space-y-2">$1</ul>');

            // 6. Inline styles (bold, italic, code, links, etc.)
            formatted = this.parseInline(formatted);

            // 7. Paragraphs and Line breaks
            formatted = formatted.replace(/\n\n/g, '</p><p class="mb-4 text-gray-700 leading-relaxed">');
            formatted = formatted.replace(/\n/g, '<br>');
            
            if (!formatted.startsWith('<p') && !formatted.startsWith('<div') && !formatted.startsWith('<ul') && !formatted.startsWith('<h') && !formatted.startsWith('<blockquote')) {
                formatted = '<p class="mb-4 text-gray-700 leading-relaxed">' + formatted + '</p>';
            }

            // 8. Re-inject Codes and Tables
            codeBlocks.forEach((html, i) => {
                formatted = formatted.replace(`___CODEBLOCK_${i}___`, html);
            });
            tables.forEach((html, i) => {
                formatted = formatted.replace(`___TABLE_${i}___`, html);
            });

            // Clean up any stray <br> next to block elements
            formatted = formatted.replace(/<br>\s*<(div|ul|h[1-6]|blockquote)/g, '<$1');
            formatted = formatted.replace(/<\/(div|ul|h[1-6]|blockquote)>\s*<br>/g, '</$1>');

            return formatted;
        },
        parseInline(text) {
            let res = text;
            res = res.replace(/`([^`]+)`/g, '<code class="px-1.5 py-0.5 bg-indigo-50 border border-indigo-100/50 rounded-md text-[13px] font-mono text-indigo-700 shadow-sm">$1</code>');
            res = res.replace(/\*\*([^*]+)\*\*/g, '<strong class="font-bold text-gray-900">$1</strong>');
            res = res.replace(/\*([^*]+)\*/g, '<em class="text-gray-800 italic">$1</em>');
            res = res.replace(/~~(.+?)~~/g, '<del class="text-gray-400 line-through">$1</del>');
            res = res.replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" target="_blank" class="text-indigo-600 hover:text-indigo-800 font-medium underline decoration-indigo-200 hover:decoration-indigo-600 underline-offset-4 transition-all">$1</a>');
            return res;
        },
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        },
        async copyToClipboard(text, button) {
            try {
                await navigator.clipboard.writeText(text);
                const icon = button.querySelector('.copy-icon');
                const label = button.querySelector('.copy-text');
                const originalSvg = icon.innerHTML;
                const originalText = label.textContent;

                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>';
                label.textContent = 'Copied!';
                button.classList.add('text-green-600');

                setTimeout(() => {
                    icon.innerHTML = originalSvg;
                    label.textContent = originalText;
                    button.classList.remove('text-green-600');
                }, 2000);
            } catch (e) {
                console.error('Failed to copy:', e);
            }
        }
    }
}

function copyCodeBlock(id, button) {
    const code = document.getElementById(id);
    if (code) {
        navigator.clipboard.writeText(code.textContent).then(() => {
            const original = button.innerHTML;
            button.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Copied!</span>';
            button.classList.add('text-emerald-400');
            setTimeout(() => {
                button.innerHTML = original;
                button.classList.remove('text-emerald-400');
            }, 2000);
        });
    }
}

document.addEventListener('livewire:initialized', () => {
    Livewire.on('updateUrl', (data) => {
        const session = data[0]?.session;
        const url = new URL(window.location);
        if (session) {
            url.searchParams.set('session', session);
        } else {
            url.searchParams.delete('session');
        }
        window.history.pushState({}, '', url);
    });
});
</script>
    </div>
</div>
<style>
@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-4px);
    }
}

.animate-bounce {
    animation: bounce 0.6s infinite;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slideUp 0.4s ease-out;
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    background: transparent;
}

::-webkit-scrollbar-thumb {
    background: #e5e7eb;
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: #d1d5db;
}

/* Thinking section animations */
.max-h-0 {
    max-height: 0;
}

.max-h-\[500px\] {
    max-height: 500px;
}

/* Pulse animation for thinking cursor */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.3;
    }
}

.animate-pulse {
    animation: pulse 1.5s ease-in-out infinite;
}

/* Smooth expand/collapse for thinking */
.overflow-hidden {
    overflow: hidden;
}

/* Group hover for message actions */
.group:hover .group-hover\:opacity-100 {
    opacity: 1;
}

/* Selection styling */
::selection {
    background-color: #e0e7ff;
    color: #3730a3;
}

/* Focus visible for accessibility */
button:focus-visible,
select:focus-visible {
    outline: 2px solid #818cf8;
    outline-offset: 2px;
}
</style>