@extends('spa.layouts.app')

@section('content')
@php
    $playerQueueId = 'tracks-page';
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
<div class="space-y-8">

    <!-- En-tête -->
    <div>
        <h1 class="font-headline font-extrabold text-4xl text-white tracking-tight">Tous les titres</h1>
        <p class="text-on-surface-variant mt-1 text-sm font-medium">{{ $tracks->count() }} titre(s) dans la bibliothèque</p>
    </div>

    @if($tracks->isEmpty())
        <div class="flex flex-col items-center justify-center py-32 text-on-surface-variant">
            <i data-lucide="music-2" class="w-16 h-16 mb-4"></i>
            <p class="font-bold text-lg">Aucun titre disponible</p>
        </div>
    @else
        <!-- En-tête table -->
        <div class="border-b border-outline-variant/20 pb-2">
            <div class="grid grid-cols-[48px_1fr_1fr_1fr_100px] gap-4 px-4 text-on-surface-variant text-[11px] font-bold tracking-widest uppercase">
                <div class="text-center">#</div>
                <div>Titre</div>
                <div>Album</div>
                <div>Genre</div>
                <div class="flex justify-end pr-4">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
            </div>
        </div>

        <!-- Lignes -->
        <div class="flex flex-col gap-1">
            @foreach($tracks as $index => $track)
            <div class="group grid grid-cols-[48px_1fr_1fr_1fr_100px] gap-4 py-2 px-4 items-center rounded-lg hover:bg-surface-variant transition-colors cursor-pointer"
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
                               class="text-xs text-on-surface-variant hover:text-white hover:underline truncate transition-colors">
                                {{ $track->album->artist->nom_artiste }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="text-sm text-on-surface-variant truncate">
                    @if($track->album)
                        <a href="{{ route('app.album', $track->album->id) }}" class="hover:underline hover:text-white transition-colors">
                            {{ $track->album->titre }}
                        </a>
                    @else —
                    @endif
                </div>
                <div class="text-sm text-on-surface-variant truncate">{{ $track->genre ?? '—' }}</div>
                <div class="flex items-center justify-end gap-3 text-on-surface-variant pr-4">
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
                        @php $liked = in_array($track->id, $likedTrackIds ?? [], true); @endphp
                        <button type="submit"
                                class="opacity-0 group-hover:opacity-100 {{ $liked ? 'text-primary' : '' }} hover:text-primary transition-all">
                            <i data-lucide="heart" class="w-4 h-4 {{ $liked ? 'fill-current' : '' }}"></i>
                        </button>
                    </form>
                    <span class="text-sm">{{ $track->duree ?? '—' }}</span>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<script type="application/json" id="player-queue-{{ $playerQueueId }}">{!! $playerQueue->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
