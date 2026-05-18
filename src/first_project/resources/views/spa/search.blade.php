@extends('spa.layouts.app')

@push('styles')
<style>
    .genre-card:hover img {
        transform: rotate(25deg) translate(10px, 10px);
        transition: transform 0.3s ease;
    }
    .genre-card img {
        transition: transform 0.3s ease;
    }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush

@section('content')
@php
    $playerQueueId = 'search-tracks';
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
<div class="space-y-10">

    {{-- ============================
         MODE RÉSULTATS DE RECHERCHE
    ============================= --}}
    @if($q)

    <div>
        <h1 class="font-headline font-extrabold text-3xl text-white tracking-tight mb-1">
            Résultats pour <span class="text-primary">"{{ $q }}"</span>
        </h1>
    </div>

    {{-- Artistes --}}
    @if($artists->isNotEmpty())
    <div class="space-y-4">
        <h2 class="font-headline text-xl font-bold text-on-surface-variant uppercase tracking-widest text-xs">Artistes</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($artists as $artist)
            <a href="{{ route('app.artist', $artist->id) }}"
               class="bg-surface-container p-4 rounded-xl hover:bg-surface-container-highest transition-all cursor-pointer group text-center block">
                <div class="relative mb-3 aspect-square mx-auto max-w-[110px]">
                    @if($artist->image_url)
                        <img class="w-full h-full object-cover rounded-full shadow-xl border-2 border-transparent group-hover:border-primary/30 transition-all"
                             src="{{ $artist->image_url }}" alt="{{ $artist->nom_artiste }}"/>
                    @else
                        <div class="w-full h-full rounded-full bg-surface-container-high flex items-center justify-center">
                            <i data-lucide="user" class="w-10 h-10 text-on-surface-variant"></i>
                        </div>
                    @endif
                </div>
                <p class="font-bold text-white text-sm truncate group-hover:text-primary transition-colors">{{ $artist->nom_artiste }}</p>
                <p class="text-on-surface-variant text-xs">Artiste</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Albums --}}
    @if($albums->isNotEmpty())
    <div class="space-y-4">
        <h2 class="font-headline text-xs font-bold text-on-surface-variant uppercase tracking-widest">Albums</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($albums as $album)
            <a href="{{ route('app.album', $album->id) }}"
               class="bg-surface-container p-4 rounded-xl hover:bg-surface-container-highest transition-all cursor-pointer group block">
                <div class="relative mb-3 aspect-square">
                    @if($album->pochette)
                        <img class="w-full h-full object-cover rounded-lg shadow-xl" src="{{ $album->pochette }}" alt="{{ $album->titre }}"/>
                    @else
                        <div class="w-full h-full rounded-lg bg-surface-container-high flex items-center justify-center">
                            <i data-lucide="disc" class="w-10 h-10 text-on-surface-variant"></i>
                        </div>
                    @endif
                    <button class="absolute bottom-2 right-2 w-10 h-10 rounded-full bg-primary flex items-center justify-center shadow-2xl opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <i data-lucide="play" class="w-5 h-5 text-on-primary fill-current"></i>
                    </button>
                </div>
                <p class="font-bold text-white text-sm truncate group-hover:text-primary transition-colors">{{ $album->titre }}</p>
                <p class="text-on-surface-variant text-xs">{{ $album->annee }} @if($album->artist) &bull; {{ $album->artist->nom_artiste }} @endif</p>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Pistes --}}
    @if($tracks->isNotEmpty())
    <div class="space-y-4">
        <h2 class="font-headline text-xs font-bold text-on-surface-variant uppercase tracking-widest">Titres</h2>
        <div class="flex flex-col gap-1 max-w-4xl">
            @foreach($tracks as $index => $track)
            <div class="group flex items-center gap-4 px-4 py-2 hover:bg-surface-variant rounded-lg transition-colors cursor-pointer"
                 data-player-queue-id="{{ $playerQueueId }}"
                 data-player-index="{{ $index }}">
                <span class="w-4 text-center text-on-surface-variant group-hover:hidden text-xs">{{ $index + 1 }}</span>
                <button type="button"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}"
                        data-player-trigger="1"
                        class="hidden group-hover:block hover:scale-110 transition-transform">
                    <i data-lucide="play" class="w-4 h-4 text-primary fill-current"></i>
                </button>
                <div class="w-10 h-10 rounded shadow-md bg-surface-container-high flex items-center justify-center overflow-hidden flex-shrink-0">
                    @if($track->album?->pochette)
                        <img class="w-full h-full object-cover" src="{{ $track->album->pochette }}" alt="{{ $track->titre }}"/>
                    @else
                        <i data-lucide="music" class="w-5 h-5 text-on-surface-variant"></i>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 min-w-0">
                        <p class="font-semibold text-white text-sm truncate">{{ $track->titre }}</p>
                        @if($track->media_type === 'video')
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-primary/20 text-primary border border-primary/30">Vidéo</span>
                        @endif
                    </div>
                    <p class="text-xs text-on-surface-variant truncate">
                        {{ $track->album?->artist?->nom_artiste ?? '' }}
                        @if($track->album) &bull; {{ $track->album->titre }} @endif
                    </p>
                </div>
                <button type="button"
                        class="text-on-surface-variant opacity-0 group-hover:opacity-100 hover:text-white transition-all"
                        data-track-actions-trigger="1"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}">
                    <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                </button>
                <span class="text-on-surface-variant text-xs font-medium ml-4">{{ $track->duree ?? '—' }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Aucun résultat --}}
    @if($artists->isEmpty() && $albums->isEmpty() && $tracks->isEmpty())
    <div class="flex flex-col items-center justify-center py-32 text-on-surface-variant">
        <i data-lucide="search-x" class="w-16 h-16 mb-4"></i>
        <p class="font-bold text-xl text-white">Aucun résultat pour "{{ $q }}"</p>
        <p class="text-sm mt-2">Vérifiez l'orthographe ou essayez un autre terme.</p>
    </div>
    @endif

    {{-- ============================
         MODE BROWSE (pas de recherche)
    ============================= --}}
    @else

    <div>
        <h1 class="font-headline font-extrabold text-3xl text-white tracking-tight mb-8">Browse All</h1>

        {{-- Genres --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 mb-12">

            {{-- Genres dynamiques de la BD --}}
            @foreach($genres as $genre)
            <div class="genre-card relative h-48 rounded-xl overflow-hidden cursor-pointer p-4 transition-transform hover:scale-[1.02]"
                 style="background-color: {{ $genre->color ?? '#5B21B6' }}">
                <h3 class="text-2xl font-headline font-extrabold tracking-tighter">{{ $genre->nom }}</h3>
                @if($genre->image)
                    <img class="absolute bottom-[-10px] right-[-20px] w-28 h-28 object-cover shadow-2xl rounded-lg -rotate-12"
                         src="{{ $genre->image }}" alt="{{ $genre->nom }}"/>
                @endif
            </div>
            @endforeach
        </div>

        {{-- Artistes suggérés --}}
        @if($artists->isNotEmpty())
        <div class="space-y-4 mb-10">
            <h2 class="font-headline text-2xl font-extrabold tracking-tight">Artistes populaires</h2>
            <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($artists as $artist)
                <a href="{{ route('app.artist', $artist->id) }}"
                   class="bg-surface-container p-4 rounded-xl hover:bg-surface-container-highest transition-all cursor-pointer group text-center block">
                    <div class="relative mb-3 aspect-square mx-auto max-w-[110px]">
                        @if($artist->image_url)
                            <img class="w-full h-full object-cover rounded-full shadow-xl group-hover:border-primary/30 border-2 border-transparent transition-all"
                                 src="{{ $artist->image_url }}" alt="{{ $artist->nom_artiste }}"/>
                        @else
                            <div class="w-full h-full rounded-full bg-surface-container-high flex items-center justify-center">
                                <i data-lucide="user" class="w-10 h-10 text-on-surface-variant"></i>
                            </div>
                        @endif
                    </div>
                    <p class="font-bold text-white text-sm truncate group-hover:text-primary transition-colors">{{ $artist->nom_artiste }}</p>
                    <p class="text-on-surface-variant text-xs">Artiste</p>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Albums récents --}}
        @if($albums->isNotEmpty())
        <div class="space-y-4">
            <h2 class="font-headline text-2xl font-extrabold tracking-tight">Albums récents</h2>
            <div class="flex gap-4 overflow-x-auto pb-4 scrollbar-hide">
                @foreach($albums as $album)
                <a href="{{ route('app.album', $album->id) }}"
                   class="flex-shrink-0 w-44 bg-surface-container rounded-xl p-4 hover:bg-surface-container-high transition-colors cursor-pointer group block">
                    <div class="relative aspect-square rounded-lg overflow-hidden mb-3 shadow-xl bg-surface-container-high flex items-center justify-center">
                        @if($album->pochette)
                            <img class="w-full h-full object-cover" src="{{ $album->pochette }}" alt="{{ $album->titre }}"/>
                        @else
                            <i data-lucide="disc" class="w-10 h-10 text-on-surface-variant"></i>
                        @endif
                        <button class="absolute bottom-2 right-2 w-10 h-10 bg-primary rounded-full flex items-center justify-center opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-300">
                            <i data-lucide="play" class="w-5 h-5 text-on-primary-container fill-current"></i>
                        </button>
                    </div>
                    <p class="font-bold text-sm truncate group-hover:text-primary transition-colors">{{ $album->titre }}</p>
                    <p class="text-xs text-on-surface-variant">{{ $album->artist?->nom_artiste ?? 'Album' }}</p>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    @endif

</div>
<script type="application/json" id="player-queue-{{ $playerQueueId }}">{!! $playerQueue->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
