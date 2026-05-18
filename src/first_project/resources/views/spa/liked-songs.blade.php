@extends('spa.layouts.app')

@section('content')
@php
    $playerQueueId = 'liked-songs-page';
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
    <div>
        <h1 class="font-headline font-extrabold text-4xl text-white tracking-tight">Titres likés</h1>
        <p class="text-on-surface-variant mt-1 text-sm font-medium">{{ $tracks->count() }} titre(s) aimés</p>
    </div>

    @if($tracks->isEmpty())
        <div class="flex flex-col items-center justify-center py-32 text-on-surface-variant">
            <span class="material-symbols-outlined text-6xl mb-4">favorite</span>
            <p class="font-bold text-lg">Aucun titre liké pour le moment</p>
            <p class="text-sm mt-1">Allez sur les titres pour ajouter vos favoris.</p>
        </div>
    @else
        <div class="border-b border-outline-variant/20 pb-2">
            <div class="grid grid-cols-[48px_1fr_1fr_1fr_100px] gap-4 px-4 text-on-surface-variant text-[11px] font-bold tracking-widest uppercase">
                <div class="text-center">#</div>
                <div>Titre</div>
                <div>Album</div>
                <div>Genre</div>
                <div class="flex justify-end pr-4">
                    <span class="material-symbols-outlined text-sm">schedule</span>
                </div>
            </div>
        </div>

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
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                    </button>
                </div>
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-10 h-10 rounded shadow-md bg-surface-container-high flex items-center justify-center overflow-hidden flex-shrink-0">
                        @if($track->album?->pochette)
                            <img class="w-full h-full object-cover" src="{{ $track->album->pochette }}" alt="{{ $track->titre }}"/>
                        @else
                            <span class="material-symbols-outlined text-on-surface-variant text-sm">music_note</span>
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
                    @else
                        —
                    @endif
                </div>
                <div class="text-sm text-on-surface-variant truncate">{{ $track->genre ?? '—' }}</div>
                <div class="flex items-center justify-end gap-3 text-on-surface-variant pr-4">
                    <button type="button"
                            class="opacity-0 group-hover:opacity-100 hover:text-white transition-all"
                            data-track-actions-trigger="1"
                            data-player-queue-id="{{ $playerQueueId }}"
                            data-player-index="{{ $index }}">
                        <span class="material-symbols-outlined text-base">more_horiz</span>
                    </button>
                    <span class="text-xs">{{ $track->liked_by_users_count }}</span>
                    <form method="POST" action="{{ route('app.tracks.like', $track->id) }}">
                        @csrf
                        @php $liked = in_array($track->id, $likedTrackIds ?? [], true); @endphp
                        <button type="submit"
                                class="material-symbols-outlined text-base opacity-0 group-hover:opacity-100 {{ $liked ? 'text-primary' : '' }} hover:text-primary transition-all"
                                style="{{ $liked ? "font-variation-settings: 'FILL' 1;" : '' }}">
                            favorite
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
