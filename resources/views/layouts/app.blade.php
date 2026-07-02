<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? config('app.name') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/konark-icon.svg') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen font-sans antialiased text-gray-800 bg-gray-50 overflow-hidden" x-data="{ mobileMenuOpen: false }">
        <div class="flex h-screen w-full overflow-hidden relative">
            @if(!($hideSidebar ?? false))
            
            {{-- Mobile Header (Only visible on small/medium screens) --}}
            <div class="lg:hidden fixed top-0 left-0 right-0 h-16 bg-white/90 backdrop-blur-xl border-b border-gray-200 z-30 flex items-center justify-between px-4 shadow-sm">
                <a href="/" class="flex items-center space-x-2.5">
                    <div class="w-8 h-8 rounded-lg overflow-hidden bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center shadow-md">
                        <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-5 h-5 brightness-0 invert">
                    </div>
                    <span class="text-lg font-bold text-gray-800 tracking-wide font-heading">Konark</span>
                </a>
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 -mr-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            {{-- Mobile Backdrop --}}
            <div x-show="mobileMenuOpen" 
                 x-transition.opacity.duration.300ms
                 @click="mobileMenuOpen = false"
                 class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-40 lg:hidden"
                 style="display: none;"></div>

            {{-- Sidebar --}}
            <aside 
                class="fixed inset-y-0 left-0 z-50 w-[260px] sm:w-[280px] bg-white border-r border-gray-100 flex flex-col flex-shrink-0 h-screen transform transition-transform duration-300 lg:relative lg:translate-x-0 shadow-2xl lg:shadow-none"
                :class="{'translate-x-0': mobileMenuOpen, '-translate-x-full': !mobileMenuOpen}"
            >
                {{-- Close button for mobile --}}
                <div class="lg:hidden absolute top-4 right-4">
                    <button @click="mobileMenuOpen = false" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                {{-- Logo + New Chat --}}
                <div class="px-3 pt-3 pb-2 mt-2 md:mt-0">
                    <div class="flex items-center justify-between mb-3">
                        <a href="/" class="flex items-center space-x-2.5 px-2 py-1.5 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-8 h-8 rounded-lg overflow-hidden bg-blue-600 flex items-center justify-center shadow-lg shadow-indigo-500/20">
                                <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-5 h-5 brightness-0 invert">
                            </div>
                            <span class="text-base font-semibold text-gray-800 tracking-wide font-heading">Konark</span>
                        </a>
                    </div>
                    <a href="/code" class="flex items-center space-x-2.5 w-full px-3 py-2.5 rounded-xl border border-gray-200 hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 group">
                        <svg class="w-5 h-5 text-indigo-600 group-hover:text-indigo-700 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                        </svg>
                        <span class="text-sm font-semibold text-gray-700 group-hover:text-gray-900 transition-colors">New chat</span>
                    </a>
                </div>

                {{-- Nav Links --}}
                <nav class="flex-1 px-3 py-2 space-y-1 overflow-y-auto">
                    <a href="/" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('/') ? 'bg-indigo-500/10 text-indigo-600 shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.455 2.456L21.75 6l-1.036.259a3.375 3.375 0 00-2.455 2.456z"></path>
                        </svg>
                        <span>Generate</span>
                    </a>
                    <a href="/code" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('code') ? 'bg-indigo-500/10 text-indigo-600 shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5"></path>
                        </svg>
                        <span>Code</span>
                    </a>
                    <a href="/edit" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('edit') ? 'bg-indigo-500/10 text-indigo-600 shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"></path>
                        </svg>
                        <span>Edit</span>
                    </a>
                    <a href="/history" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('history') ? 'bg-indigo-500/10 text-indigo-600 shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>History</span>
                    </a>
                    <a href="/files" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 {{ request()->is('files') ? 'bg-indigo-500/10 text-indigo-600 shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776"></path>
                        </svg>
                        <span>Files</span>
                    </a>
                </nav>

                {{-- Footer --}}
                <div class="px-3 py-3 border-t border-gray-100">
                    <div class="flex items-center space-x-2.5 px-3 py-2 rounded-xl hover:bg-gray-50 transition-colors cursor-pointer">
                        <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-bold shadow-md shadow-indigo-500/20">
                            K
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-800 truncate">Konark User</p>
                        </div>
                    </div>
                </div>
            </aside>
            @endif

            {{-- Main Content --}}
            <main class="flex-1 flex flex-col h-full min-w-0 overflow-hidden relative z-10 w-full">
                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>

        <livewire:auth-modal />

        @livewireScripts
    </body>
</html>
