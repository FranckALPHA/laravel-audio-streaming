<!-- Side Navigation Shell -->
<aside class="h-full w-64 fixed left-0 top-0 flex flex-col bg-[#131313] border-none font-['Plus_Jakarta_Sans'] text-sm tracking-tight z-50">
<div class="flex flex-col h-full p-6 pb-32 gap-y-6 overflow-y-auto">
<!-- Brand Logo -->
<div class="text-xl font-bold text-[#1DB954] tracking-tighter mb-2">
                AfroBit Style
            </div>
<!-- Main Navigation -->
<nav class="flex flex-col gap-y-4">
<a class="flex items-center gap-x-4 text-white font-bold cursor-pointer active:scale-95 transition-colors duration-200" href="{{ route('app.home') }}">
<i data-lucide="home" class="w-5 h-5"></i>
<span>{{ __('spa.home') }}</span>
</a>
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white cursor-pointer active:scale-95 transition-colors duration-200" href="{{ route('app.search') }}">
<i data-lucide="search" class="w-5 h-5"></i>
<span>{{ __('spa.search') }}</span>
</a>
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white cursor-pointer active:scale-95 transition-colors duration-200" href="{{ route('app.artists') }}">
<i data-lucide="library" class="w-5 h-5"></i>
<span>{{ __('spa.library') }}</span>
</a>
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white cursor-pointer active:scale-95 transition-colors duration-200" href="{{ route('app.submit-album') }}">
<i data-lucide="upload-cloud" class="w-5 h-5"></i>
<span>Soumettre</span>
</a>
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white cursor-pointer active:scale-95 transition-colors duration-200" href="{{ route('app.artist.create') }}">
<i data-lucide="user-plus" class="w-5 h-5"></i>
<span>Devenir Artiste</span>
</a>
@if(auth()->user()->role === 'admin')
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white cursor-pointer active:scale-95 transition-colors duration-200" href="{{ route('app.moderation') }}">
<i data-lucide="shield-check" class="w-5 h-5"></i>
<span>Modération</span>
</a>
@endif
</nav>
<!-- Playlist Section -->
<div class="mt-4 flex flex-col gap-y-4">
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white transition-colors duration-200" href="{{ route('app.liked-songs') }}">
<div class="w-6 h-6 bg-gradient-to-br from-indigo-700 to-blue-300 text-white flex items-center justify-center rounded-sm">
<i data-lucide="heart" class="w-4 h-4 fill-current"></i>
</div>
<span>{{ __('spa.liked_songs') }}</span>
</a>
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white transition-colors duration-200" href="{{ route('app.streamings') }}">
<div class="w-6 h-6 bg-[#006450] text-[#1DB954] flex items-center justify-center rounded-sm">
<i data-lucide="sparkles" class="w-4 h-4"></i>
</div>
<span>{{ __('spa.discover_weekly') }}</span>
</a>
</div>

<!-- User Playlists -->
<div class="mt-2 border-t border-outline-variant/15 pt-4">
<div class="flex items-center justify-between mb-2">
<span class="text-[11px] uppercase tracking-widest text-on-surface-variant font-bold">Mes playlists</span>
<a class="text-[11px] text-on-surface-variant hover:text-white transition-colors" href="{{ route('app.playlists') }}">Tout voir</a>
</div>
<div class="flex flex-col gap-y-2 max-h-56 overflow-y-auto pr-1">
@forelse(($sidebarPlaylists ?? collect()) as $playlist)
<a class="group flex items-center gap-3 rounded-lg px-2 py-2 bg-surface-container/40 hover:bg-surface-container-high transition-all" href="{{ route('app.playlist', $playlist->id) }}">
<div class="w-9 h-9 rounded-md bg-surface-container-highest flex items-center justify-center text-on-surface-variant group-hover:text-primary transition-colors">
<i data-lucide="list-music" class="w-4 h-4"></i>
</div>
<div class="min-w-0">
<p class="text-sm text-[#b3b3b3] group-hover:text-white truncate transition-colors">{{ $playlist->nom }}</p>
<p class="text-[11px] text-on-surface-variant">Playlist</p>
</div>
</a>
@empty
<p class="text-xs text-on-surface-variant">Aucune playlist pour le moment.</p>
@endforelse
</div>
</div>

<!-- Footer Tabs -->
<div class="mt-auto flex flex-col gap-y-4 pt-6 border-t border-outline-variant/15">
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white transition-colors duration-200" href="{{ route('app.albums') }}">
<i data-lucide="compass" class="w-5 h-5"></i>
<span>{{ __('spa.browse') }}</span>
</a>
<a class="flex items-center gap-x-4 text-[#b3b3b3] font-medium hover:text-white transition-colors duration-200" href="{{ route('app.settings') }}">
<i data-lucide="settings" class="w-5 h-5"></i>
<span>{{ __('spa.settings') }}</span>
</a>
</div>
</div>
</aside>
