@extends('spa.layouts.app')

@section('content')
@php
    $playerQueueId = 'playlist-' . $playlist->id;
    $playerQueue = $tracks->map(function ($track) {
        return [
            'id' => $track->id,
            'title' => $track->titre,
            'artist' => $track->album?->artist?->nom_artiste ?? 'Artiste inconnu',
            'album' => $track->album?->titre,
            'src' => $track->playable_url,
            'mediaType' => $track->media_type,
            'cover' => $track->album?->pochette,
            'duration' => is_numeric($track->duree) ? (int) $track->duree : null,
        ];
    })->values();
@endphp

<!-- Hero Header -->
<section class="pb-8 bg-gradient-to-b from-primary-container/20 to-surface flex flex-col md:flex-row items-end gap-8 -mt-16 -mx-8 px-8 pt-24">
    <div class="w-56 h-56 flex-shrink-0 shadow-2xl rounded-lg overflow-hidden relative"
         style="background: linear-gradient(135deg, {{ $playlist->theme_color ?? '#1DB954' }}44, {{ $playlist->theme_color ?? '#1DB954' }})">
        @if($playlist->cover_url)
            <img class="w-full h-full object-cover" src="{{ $playlist->cover_url }}" alt="{{ $playlist->nom }}"/>
        @else
            <div class="w-full h-full flex items-center justify-center">
                <i data-lucide="list-music" class="w-20 h-20 text-white/40"></i>
            </div>
        @endif
    </div>
    <div class="flex flex-col gap-2">
        <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-on-surface">Playlist {{ $playlist->est_publique ? '• Publique' : '• Privée' }}</span>
        <h1 class="text-5xl lg:text-7xl font-black font-headline tracking-tighter text-on-surface mb-2">{{ $playlist->nom }}</h1>
        @if($playlist->description)
            <p class="text-on-surface-variant text-sm max-w-xl">{{ $playlist->description }}</p>
        @endif
        <div class="flex items-center gap-2 mt-2 text-sm text-on-surface-variant font-medium">
            @if($playlist->user)
                <span class="text-white font-semibold">{{ $playlist->user->name }}</span>
                <span>&bull;</span>
            @endif
            <span>{{ $tracks->count() }} titre(s)</span>
            @if($playlist->date_creation)
                <span>&bull;</span>
                <span>{{ $playlist->date_creation->format('Y') }}</span>
            @endif
        </div>
    </div>
</section>

<!-- Action Bar -->
<section class="py-6 flex items-center gap-8">
    <button type="button"
            data-player-play-first="{{ $playerQueueId }}"
            class="w-14 h-14 bg-primary text-black rounded-full flex items-center justify-center shadow-lg hover:scale-110 active:scale-95 transition-all">
        <i data-lucide="play" class="w-8 h-8 fill-current"></i>
    </button>
    <form method="POST" action="{{ route('app.playlists.like', $playlist->id) }}" class="flex items-center gap-2">
        @csrf
        @php $playlistLiked = in_array($playlist->id, $likedPlaylistIds ?? [], true); @endphp
        <button type="submit"
                class="flex items-center justify-center {{ $playlistLiked ? 'text-primary' : 'text-on-surface-variant' }} hover:text-primary transition-colors">
            <i data-lucide="heart" class="w-8 h-8 {{ $playlistLiked ? 'fill-current' : '' }}"></i>
        </button>
        <span class="text-sm text-on-surface-variant">{{ $playlist->liked_by_users_count }} like(s)</span>
    </form>
    <button class="text-on-surface-variant hover:text-white transition-colors">
        <i data-lucide="more-horizontal" class="w-8 h-8"></i>
    </button>
</section>

<!-- Tracklist -->
<section>
    <div class="sticky top-16 z-30 bg-surface/90 backdrop-blur-sm border-b border-outline-variant/10 mb-4">
        <div class="grid grid-cols-[48px_1fr_1fr_100px] gap-4 py-3 px-4 text-on-surface-variant text-[11px] font-bold tracking-widest uppercase">
            <div class="text-center">#</div>
            <div>Titre</div>
            <div>Album</div>
            <div class="flex justify-end pr-4">
                <i data-lucide="clock" class="w-4 h-4"></i>
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-1">
        @forelse($tracks as $index => $track)
        <div class="group grid grid-cols-[48px_1fr_1fr_100px] gap-4 py-2 px-4 items-center rounded-lg hover:bg-surface-variant transition-colors cursor-pointer"
             data-player-queue-id="{{ $playerQueueId }}"
             data-player-index="{{ $index }}">
            <div class="text-center text-on-surface-variant group-hover:hidden text-sm">{{ $index + 1 }}</div>
            <div class="hidden group-hover:flex items-center justify-center text-primary">
                <button type="button"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}"
                        data-player-trigger="1"
                        class="hover:scale-110 transition-transform">
                    <i data-lucide="play" class="w-4 h-4 fill-current"></i>
                </button>
            </div>
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-10 h-10 rounded shadow-md bg-surface-container-high flex items-center justify-center overflow-hidden flex-shrink-0">
                    @if($track->album?->pochette)
                        <img class="w-full h-full object-cover" src="{{ $track->album->pochette }}" alt="{{ $track->titre }}"/>
                    @else
                        <i data-lucide="music" class="w-4 h-4 text-on-surface-variant"></i>
                    @endif
                </div>
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="text-sm font-semibold text-white truncate">{{ $track->titre }}</span>
                        @if($track->media_type === 'video')
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-primary/20 text-primary border border-primary/30">Vidéo</span>
                        @endif
                    </div>
                    @if($track->album?->artist)
                        <a href="{{ route('app.artist', $track->album->artist->id) }}"
                           class="text-xs text-on-surface-variant group-hover:text-white truncate transition-colors hover:underline">
                            {{ $track->album->artist->nom_artiste }}
                        </a>
                    @endif
                </div>
            </div>
            <div class="text-sm text-on-surface-variant group-hover:text-white truncate">
                @if($track->album)
                    <a href="{{ route('app.album', $track->album->id) }}" class="hover:underline">{{ $track->album->titre }}</a>
                @else
                    —
                @endif
            </div>
            <div class="flex items-center justify-end gap-4 text-on-surface-variant pr-4">
                <button type="button"
                        class="opacity-0 group-hover:opacity-100 hover:text-white transition-all"
                        data-track-actions-trigger="1"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}">
                    <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                </button>
                <span class="text-xs">{{ $track->liked_by_users_count }}</span>
                <form method="POST" action="{{ route('app.tracks.like', $track->id) }}">
                    @csrf
                    @php $likedTrack = in_array($track->id, $likedTrackIds ?? [], true); @endphp
                    <button type="submit"
                            class="opacity-0 group-hover:opacity-100 {{ $likedTrack ? 'text-primary' : '' }} hover:text-primary transition-all">
                        <i data-lucide="heart" class="w-4 h-4 {{ $likedTrack ? 'fill-current' : '' }}"></i>
                    </button>
                </form>
                <span class="text-sm">{{ $track->duree ?? '—' }}</span>
            </div>
        </div>
        @empty
        <div class="text-center py-16 text-on-surface-variant">
            <i data-lucide="music-2" class="w-12 h-12 mb-4 mx-auto block"></i>
            <p class="font-semibold">Cette playlist est vide.</p>
        </div>
        @endforelse
    </div>
</section>

<script type="application/json" id="player-queue-{{ $playerQueueId }}">{!! $playerQueue->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

@endsection
