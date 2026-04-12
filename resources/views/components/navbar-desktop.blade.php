{{-- resources/views/components/navbar.blade.php --}}
<nav class="hidden lg:block bg-white border-b border-neutral-300 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-8 h-20 flex items-center justify-between">
        
        {{-- Section: Logo & Menu --}}
        <div class="flex items-center gap-10">
            {{-- Logo --}}
            <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2 group">
                <div class="bg-primary-500 p-1.5 rounded-lg">
                    {{-- Logo SVG Saudiku --}}
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"/>
                    </svg>
                </div>
                <span class="font-display text-xl font-bold text-neutral-900">Saudiku</span>
            </a>

            {{-- Navigation Links --}}
            <div class="flex items-center gap-6">
                @php
                    $menus = [
                        ['label' => 'Kampus', 'route' => 'kampus.index'],
                        ['label' => 'Beasiswa', 'route' => 'beasiswa.index'],
                        ['label' => 'Artikel', 'route' => 'artikel.index'],
                        ['label' => 'Resource', 'route' => 'resource.index'],
                        ['label' => 'FAQ', 'route' => 'faq.index'],
                        ['label' => 'Layanan', 'route' => 'layanan.index'],
                    ];
                @endphp

                @foreach($menus as $menu)
                    <a href="{{ route($menu['route']) }}" 
                       wire:navigate
                       class="text-sm font-semibold transition-colors duration-200 {{ request()->routeIs($menu['route']) ? 'text-primary-500' : 'text-neutral-600 hover:text-primary-500' }}">
                        {{ $menu['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Section: Auth State --}}
        <div class="flex items-center gap-6">
            @guest
                {{-- Guest State --}}
                <a href="{{ route('login') }}" wire:navigate class="text-sm font-bold text-neutral-900 hover:text-primary-500 transition-colors">
                    Masuk
                </a>
                
                <x-button href="{{ route('register') }}" intent="primary" size="md">
                    Daftar
                </x-button>
            @endguest

            @auth
                {{-- Auth State with Dropdown --}}
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="flex items-center gap-3 p-1 rounded-full hover:bg-neutral-50 transition-all active:scale-95">
                        <x-avatar 
                            initials="{{ auth()->user()->getInitials() }}" 
                            intent="primary" 
                            size="sm" 
                        />
                        <span class="text-sm font-bold text-neutral-900">{{ auth()->user()->first_name }}</span>
                        <x-icon size="xs" intent="neutral" class="transition-transform duration-200" ::class="open ? 'rotate-180' : ''">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </x-icon>
                    </button>

                    {{-- Dropdown Menu --}}
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         class="absolute right-0 mt-2 w-48 bg-white border border-neutral-100 rounded-xl shadow-lg py-2 z-50">
                        
                        <a href="{{ route('profile.edit') }}" wire:navigate class="flex items-center px-4 py-2 text-sm text-neutral-700 hover:bg-neutral-50 hover:text-primary-500">
                            Profil Saya
                        </a>
                        <x-divider size="sm" class="my-1" />
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-danger-500 hover:bg-danger-50">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>

    </div>
</nav>