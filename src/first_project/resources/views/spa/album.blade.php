@extends('spa.layouts.app')

@section('content')
@php
    $playerQueueId = 'album-' . $album->id;
    $playerQueue = $tracks->map(function ($track) use ($album) {
        return [
            'id' => $track->id,
            'title' => $track->titre,
            'artist' => $album->artist?->nom_artiste ?? 'Artiste inconnu',
            'album' => $album->titre,
            'src' => $track->playable_url,
            'mediaType' => $track->media_type,
            'cover' => $album->pochette,
            'duration' => is_numeric($track->duree) ? (int) $track->duree : null,
        ];
    })->values();
@endphp

<!-- Hero Header -->
<section class="pb-8 bg-gradient-to-b from-primary-container/30 to-surface flex flex-col md:flex-row items-end gap-8 -mt-16 -mx-8 px-8 pt-24">
    <div class="w-60 h-60 flex-shrink-0 shadow-2xl rounded-lg overflow-hidden group relative">
        @if($album->pochette)
            <img class="w-full h-full object-cover" src="{{ $album->pochette }}" alt="{{ $album->titre }}"/>
        @else
            <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                <i data-lucide="disc" class="w-16 h-16 text-on-surface-variant"></i>
            </div>
        @endif
        <div class="absolute inset-0 bg-black/20 group-hover:bg-black/0 transition-colors"></div>
    </div>
    <div class="flex flex-col gap-2">
        <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-on-surface">Album</span>
        <h1 class="text-5xl lg:text-7xl font-black font-headline tracking-tighter text-on-surface mb-2">{{ $album->titre }}</h1>
        <p class="text-on-surface-variant font-medium text-sm lg:text-base max-w-2xl">
            @if($album->artist)
                Par <a href="{{ route('app.artist', $album->artist->id) }}" class="text-white hover:underline font-semibold">{{ $album->artist->nom_artiste }}</a> &bull;
            @endif
            {{ $album->annee ?? '' }}
            @if($album->genre)
                &bull; {{ $album->genre }}
            @endif
        </p>
        <div class="flex items-center gap-2 mt-2 text-sm font-semibold text-on-surface-variant">
            <span>{{ $tracks->count() }} titre(s)</span>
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
    <button class="text-on-surface-variant hover:text-primary transition-colors">
        <i data-lucide="heart" class="w-8 h-8"></i>
    </button>
    <button class="text-on-surface-variant hover:text-white transition-colors">
        <i data-lucide="more-horizontal" class="w-8 h-8"></i>
    </button>
</section>

<!-- Tracklist -->
<section>
    <!-- Header de la table -->
    <div class="sticky top-16 z-30 bg-surface/90 backdrop-blur-sm border-b border-outline-variant/10 mb-4">
        <div class="grid grid-cols-[48px_1fr_1fr_100px] gap-4 py-3 px-4 text-on-surface-variant text-[11px] font-bold tracking-widest uppercase">
            <div class="text-center">#</div>
            <div>Titre</div>
            <div>Genre</div>
            <div class="flex justify-end pr-4">
                <i data-lucide="clock" class="w-4 h-4"></i>
            </div>
        </div>
    </div>

    <!-- Lignes de pistes -->
    <div class="flex flex-col gap-1">
        @forelse($tracks as $index => $track)
        <div class="group grid grid-cols-[48px_1fr_1fr_100px] gap-4 py-2 px-4 items-center rounded-lg hover:bg-surface-variant transition-colors cursor-pointer"
             data-player-queue-id="{{ $playerQueueId }}"
             data-player-index="{{ $index }}">
            <div class="text-center text-on-surface-variant group-hover:hidden">{{ $index + 1 }}</div>
            <div class="hidden group-hover:flex items-center justify-center text-primary">
                <button type="button"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}"
                        data-player-trigger="1"
                        class="hover:scale-110 transition-transform">
                    <i data-lucide="play" class="w-4 h-4 fill-current"></i>
                </button>
            </div>
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded shadow-md bg-surface-container-high flex items-center justify-center overflow-hidden flex-shrink-0">
                    @if($album->pochette)
                        <img class="w-full h-full object-cover" src="{{ $album->pochette }}" alt="{{ $track->titre }}"/>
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
                    @if($album->artist)
                        <span class="text-xs text-on-surface-variant group-hover:text-white truncate transition-colors">{{ $album->artist->nom_artiste }}</span>
                    @endif
                </div>
            </div>
            <div class="text-sm text-on-surface-variant group-hover:text-white truncate">{{ $track->genre ?? $album->genre ?? '—' }}</div>
            <div class="flex items-center justify-end gap-4 text-on-surface-variant pr-4">
                <button type="button"
                        class="opacity-0 group-hover:opacity-100 hover:text-white transition-all"
                        data-track-actions-trigger="1"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}">
                    <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                </button>
                <i data-lucide="heart" class="w-4 h-4 opacity-0 group-hover:opacity-100 hover:text-primary transition-all"></i>
                <span class="text-sm font-label">{{ $track->duree ?? '—' }}</span>
            </div>
        </div>
        @empty
        <div class="text-center py-16 text-on-surface-variant">
            <i data-lucide="music-2" class="w-12 h-12 mb-4 mx-auto block"></i>
            <p class="font-semibold">Aucun titre dans cet album.</p>
        </div>
        @endforelse
    </div>
</section>

<script type="application/json" id="player-queue-{{ $playerQueueId }}">{!! $playerQueue->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

@endsection
