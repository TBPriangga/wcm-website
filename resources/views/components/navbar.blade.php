<nav class="bg-white shadow-lg sticky top-0 z-50" x-data="{ open: false }">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-primary-500 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-lg">W</span>
                </div>
                <span class="text-xl font-bold text-neutral-500 hidden sm:block">WCM Website</span>
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>
                <a href="{{ route('daily-word.index') }}" class="nav-link {{ request()->routeIs('daily-word.*') ? 'active' : '' }}">
                    Renungan
                </a>
                <a href="{{ route('sermons.index') }}" class="nav-link {{ request()->routeIs('sermons.*') ? 'active' : '' }}">
                    Khotbah
                </a>
                <a href="{{ route('events.index') }}" class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}">
                    Event
                </a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                    Tentang
                </a>
            </div>

            <!-- Right Side -->
            <div class="flex items-center gap-2">
                @guest
                    <!-- Guest Links - Desktop -->
                    <div class="hidden md:flex items-center gap-3">
                        <a href="{{ route('login') }}" class="btn-outline">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary">
                            Daftar
                        </a>
                    </div>

                    <!-- Guest Links - Mobile -->
                    <div class="md:hidden flex items-center gap-2">
                        <a href="{{ route('login') }}" class="btn-outline text-sm py-2 px-3">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-3">
                            Daftar
                        </a>
                    </div>
                @else
                    <!-- Notification Icon -->
                    <a href="{{ route('notifications.index') }}" class="relative p-2 hover:bg-neutral-100 rounded-lg transition hidden md:flex items-center justify-center">
                        <svg class="w-6 h-6 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @php
                            $unreadCount = auth()->user()->notifications()->unread()->count();
                        @endphp
                        @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-error rounded-full">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                        @endif
                    </a>

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" class="flex items-center gap-2 p-2 hover:bg-neutral-100 rounded-lg transition">
                            @if(auth()->user()->photo_url)
                            <img src="{{ asset('storage/' . auth()->user()->photo_url) }}" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-100">
                            @else
                            <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center ring-2 ring-primary-100">
                                <span class="text-white font-semibold text-sm">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                            </div>
                            @endif
                            <svg class="w-4 h-4 text-neutral-400 hidden md:block transition-transform" :class="{ 'rotate-180': userMenuOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown Menu -->
                        <div 
                            x-show="userMenuOpen" 
                            @click.away="userMenuOpen = false"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl border border-neutral-200 py-2 z-50"
                            style="display: none;"
                        >
                            <!-- User Info -->
                            <div class="px-4 py-3 border-b border-neutral-200">
                                <p class="text-sm font-semibold text-neutral-500 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-neutral-400 truncate">{{ auth()->user()->email }}</p>
                            </div>

                            <!-- Menu Items -->
                            <a href="{{ route('profile.show') }}" class="flex items-center px-4 py-2 text-sm text-neutral-500 hover:bg-neutral-50 transition">
                                <svg class="w-4 h-4 mr-3 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profil
                            </a>

                            <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-neutral-500 hover:bg-neutral-50 transition md:hidden">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-3 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                    </svg>
                                    Notifikasi
                                </div>
                                @if($unreadCount > 0)
                                <span class="flex items-center justify-center min-w-[20px] h-5 px-2 text-xs font-bold text-white bg-error rounded-full">
                                    {{ $unreadCount }}
                                </span>
                                @endif
                            </a>

                            @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 text-sm text-neutral-500 hover:bg-neutral-50 transition">
                                <svg class="w-4 h-4 mr-3 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Admin Panel
                            </a>
                            @endif

                            <div class="border-t border-neutral-200 my-2"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-error hover:bg-red-50 transition">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                <!-- Mobile Menu Button -->
                <button @click="open = !open" class="md:hidden p-2 hover:bg-neutral-100 rounded-lg transition">
                    <svg x-show="!open" class="w-6 h-6 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="w-6 h-6 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="md:hidden border-t border-neutral-200 py-4"
             style="display: none;">
            <div class="space-y-1">
                <a href="{{ route('home') }}" class="block px-4 py-2 text-neutral-500 hover:bg-neutral-50 rounded-lg {{ request()->routeIs('home') ? 'bg-primary-50 text-primary-500 font-semibold' : '' }}">
                    Home
                </a>
                <a href="{{ route('daily-word.index') }}" class="block px-4 py-2 text-neutral-500 hover:bg-neutral-50 rounded-lg {{ request()->routeIs('daily-word.*') ? 'bg-primary-50 text-primary-500 font-semibold' : '' }}">
                    Renungan
                </a>
                <a href="{{ route('sermons.index') }}" class="block px-4 py-2 text-neutral-500 hover:bg-neutral-50 rounded-lg {{ request()->routeIs('sermons.*') ? 'bg-primary-50 text-primary-500 font-semibold' : '' }}">
                    Khotbah
                </a>
                <a href="{{ route('events.index') }}" class="block px-4 py-2 text-neutral-500 hover:bg-neutral-50 rounded-lg {{ request()->routeIs('events.*') ? 'bg-primary-50 text-primary-500 font-semibold' : '' }}">
                    Event
                </a>
                <a href="{{ route('about') }}" class="block px-4 py-2 text-neutral-500 hover:bg-neutral-50 rounded-lg {{ request()->routeIs('about') ? 'bg-primary-50 text-primary-500 font-semibold' : '' }}">
                    Tentang
                </a>
            </div>
        </div>
    </div>
</nav>