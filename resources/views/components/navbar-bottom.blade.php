{{-- resources/views/components/bottom-nav.blade.php --}}
<nav class="fixed bottom-0 left-0 right-0 z-50 lg:hidden bg-white border-t border-neutral-300 pb-safe shadow-[0_-4px_12px_rgba(0,0,0,0.05)]">
    <div class="flex items-center justify-around px-2 py-2">
        
        @php
            $navItems = [
                ['label' => 'Beranda', 'icon' => 'home', 'route' => 'home'],
                ['label' => 'Kampus', 'icon' => 'academic-cap', 'route' => 'kampus.index'],
                ['label' => 'Artikel', 'icon' => 'document-text', 'route' => 'artikel.index'],
                ['label' => 'Resource', 'icon' => 'document-download', 'route' => 'resource.index'],
                ['label' => 'FAQ', 'icon' => 'question-mark-circle', 'route' => 'faq.index'],
            ];
        @endphp

        @foreach($navItems as $item)
            @php
                $isActive = request()->routeIs($item['route']);
            @endphp
            
            <a href="{{ route($item['route']) }}" 
                wire:navigate 
                class="flex flex-col items-center gap-1 px-3 py-1.5 transition-all duration-100 active:scale-90 group">
                
                {{-- Icon Wrapper --}}
                <div class="{{ $isActive ? 'text-primary-500' : 'text-neutral-400 group-hover:text-neutral-600' }}">
                    {{-- Kita pake x-icon atom lo, Bos --}}
                    <x-icon size="sm" intent="inherit">
                        {{-- Logic buat nampilin icon berdasarkan nama --}}
                        @if($item['icon'] === 'home')
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        @elseif($item['icon'] === 'academic-cap')
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                        @elseif($item['icon'] === 'document-text')
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        @elseif($item['icon'] === 'document-download')
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                    </x-icon>
                </div>

                {{-- Label --}}
                <span class="text-[10px] font-bold uppercase tracking-tight {{ $isActive ? 'text-primary-500' : 'text-neutral-400' }}">
                    {{ $item['label'] }}
                </span>
            </a>
        @endforeach

    </div>
</nav>