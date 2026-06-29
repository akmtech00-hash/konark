<div class="min-h-screen flex items-center justify-center bg-slate-50 relative overflow-hidden p-4 sm:p-8">
    <!-- Premium background elements -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-gradient-to-br from-indigo-500/30 to-purple-500/30 rounded-full blur-3xl opacity-50 animate-pulse"></div>
    <div class="absolute top-1/2 -left-20 w-72 h-72 bg-gradient-to-tr from-blue-500/30 to-teal-400/30 rounded-full blur-3xl opacity-50"></div>

    <div class="w-full max-w-5xl bg-white/80 backdrop-blur-xl rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-white overflow-hidden flex flex-row-reverse relative z-10 my-8 sm:my-0">
        <!-- Right Side: Form -->
        <div class="w-full lg:w-1/2 p-6 sm:p-10 lg:p-16 flex flex-col justify-center relative">
            <div class="max-w-md w-full mx-auto space-y-8">
                <div>
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 shadow-xl shadow-indigo-500/20 flex items-center justify-center transform transition-all duration-300 hover:scale-105 hover:rotate-3">
                        <img src="{{ asset('images/konark-icon.svg') }}" alt="Konark" class="w-8 h-8 brightness-0 invert">
                    </div>
                    <h2 class="mt-8 text-3xl font-bold text-gray-900 tracking-tight">
                        Create an account
                    </h2>
                    <p class="mt-3 text-base text-gray-500">
                        Join us and persist your chat history, and much more.
                    </p>
                </div>
                
                <form wire:submit.prevent="register" class="mt-8 space-y-6">
                    <div class="space-y-5">
                        <div class="relative group">
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Full Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <input id="name" wire:model="name" type="text" autocomplete="name" required class="appearance-none block w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition-all duration-300 sm:text-sm shadow-sm placeholder-gray-400" placeholder="John Doe">
                            </div>
                            @error('name') <span class="text-sm text-red-500 font-medium mt-1.5 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="relative group">
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Email address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                    </svg>
                                </div>
                                <input id="email" wire:model="email" type="email" autocomplete="email" required class="appearance-none block w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition-all duration-300 sm:text-sm shadow-sm placeholder-gray-400" placeholder="you@example.com">
                            </div>
                            @error('email') <span class="text-sm text-red-500 font-medium mt-1.5 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="relative group">
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="password" wire:model="password" type="password" required autocomplete="new-password" class="appearance-none block w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition-all duration-300 sm:text-sm shadow-sm placeholder-gray-400" placeholder="••••••••">
                            </div>
                            @error('password') <span class="text-sm text-red-500 font-medium mt-1.5 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="relative group">
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2 transition-colors group-focus-within:text-indigo-600">Confirm Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400 group-focus-within:text-indigo-500 transition-colors" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <input id="password_confirmation" wire:model="password_confirmation" type="password" required autocomplete="new-password" class="appearance-none block w-full pl-11 pr-4 py-3.5 bg-gray-50/50 border border-gray-200 text-gray-900 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 focus:bg-white transition-all duration-300 sm:text-sm shadow-sm placeholder-gray-400" placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <div class="text-sm">
                            <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
                                Already have an account? Log in
                            </a>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" wire:loading.attr="disabled" class="group relative w-full flex justify-center py-3.5 px-4 border border-transparent text-sm font-semibold rounded-xl text-white bg-gray-900 hover:bg-indigo-600 shadow-md hover:shadow-xl hover:shadow-indigo-500/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden">
                            <span class="absolute inset-0 w-full h-full -mt-1 rounded-lg opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                            <span class="relative flex items-center gap-2">
                                Create Account
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </span>
                        </button>
                    </div>
                    
                    <div class="mt-6 flex items-center justify-center">
                        <div class="w-full border-t border-gray-200"></div>
                        <div class="px-4 text-xs text-gray-400 uppercase tracking-wider">or</div>
                        <div class="w-full border-t border-gray-200"></div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('code') }}" class="w-full flex items-center justify-center py-3.5 px-4 border-2 border-gray-200 text-sm font-semibold rounded-xl text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-all duration-300 group shadow-sm">
                            <svg class="w-5 h-5 mr-2 text-gray-400 group-hover:text-gray-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Continue as Guest
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Left Side: Decorative/Image (Hidden on mobile) -->
        <div class="hidden lg:block lg:w-1/2 relative bg-gray-900 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-tl from-indigo-600 via-purple-700 to-blue-800 opacity-90"></div>
            <!-- Dynamic shapes -->
            <div class="absolute inset-0" style="background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px); background-size: 32px 32px;"></div>
            <div class="absolute top-1/4 -left-20 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 -right-20 w-72 h-72 bg-indigo-500/30 rounded-full blur-3xl"></div>
            
            <div class="absolute inset-0 flex flex-col justify-center items-center text-center p-12 z-10">
                <div class="w-24 h-24 mb-8 text-white/80">
                    <svg class="w-full h-full drop-shadow-2xl" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" opacity="0.2"/>
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="text-4xl font-bold text-white mb-4 leading-tight">
                    Join our growing<br>community
                </h3>
                <p class="text-indigo-100 text-lg max-w-sm">
                    Unlock all features, save your progress, and get the most out of our AI tools by creating an account.
                </p>
                
                <div class="absolute top-12 right-12 w-24 h-24 bg-gradient-to-bl from-white/20 to-white/5 rounded-2xl backdrop-blur-md border border-white/10 transform -rotate-12 animate-[bounce_8s_infinite]"></div>
                <div class="absolute bottom-12 left-12 w-16 h-16 bg-gradient-to-tr from-purple-500/40 to-indigo-500/40 rounded-full backdrop-blur-md border border-white/10 animate-[bounce_6s_infinite_reverse]"></div>
            </div>
        </div>
    </div>
</div>
