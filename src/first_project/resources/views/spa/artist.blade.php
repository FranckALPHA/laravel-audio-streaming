@extends('spa.layouts.app')

@push('styles')
<style>
    .artist-hero-gradient {
        background: linear-gradient(to bottom, rgba(14, 14, 14, 0) 0%, rgba(14, 14, 14, 0.8) 70%, rgba(14, 14, 14, 1) 100%);
    }
</style>
@endpush

@section('content')
@php
    $playerQueueId = 'artist-' . $artist->id . '-popular';
    $playerQueue = $popular_tracks->map(function ($track) {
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
<!-- Artist Hero Section -->
<section class="relative w-full h-[512px] min-h-[400px] flex items-end pb-12 -mt-16 -mx-8 px-16">
    <div class="absolute inset-0 z-0">
        <img class="w-full h-full object-cover" alt="{{ $artist->nom_artiste }}"
             src="{{ $artist->image_url ?? 'https://lh3.googleusercontent.com/aida-public/AB6AXuDBOUtuCqYGky-kHs275JyVVzhBRvhnxj_AzvvVolVVMZQlupFuGZArhoe_uDmxATxoFlnXap_cU6ONB03FfS8PmbWKivkFn4TBVQjHSaN66WeMQBWaBIUELtt6TYMVShFOvKxTmaseCyBSOCWt2op0aX6VUzoDr8FYBgVz9Ta8ViQAn21IkEs_fU6ub1cskXz4RyW6wbxhnEp_L3qAi59nI2cVcoEXBqDeO10pJ9FsoQQpNVepEUPVSorbtcVC_06zZ_igh60uD3Y' }}"/>
        <div class="absolute inset-0 artist-hero-gradient"></div>
    </div>
    <div class="relative z-10 space-y-2">
        <div class="flex items-center gap-2">
            <i data-lucide="badge-check" class="text-blue-400 w-6 h-6 fill-current"></i>
            <span class="font-bold text-sm tracking-tight text-white/90">Verified Artist</span>
        </div>
        <h1 class="font-headline font-extrabold text-7xl lg:text-8xl tracking-tighter text-white">{{ $artist->nom_artiste }}</h1>
        <p class="font-body text-white font-semibold text-lg drop-shadow-md">
            {{ number_format($artist->nb_abonnes ?? 0, 0, ',', ' ') }} abonnés
            @if($artist->pays)
                &bull; {{ $artist->pays }}
            @endif
        </p>
    </div>
</section>

<!-- Artist Action Bar -->
<section class="py-8 flex items-center gap-8">
    <button type="button"
            data-player-play-first="{{ $playerQueueId }}"
            class="w-14 h-14 rounded-full bg-primary flex items-center justify-center text-on-primary-container shadow-lg hover:scale-105 transition-transform">
        <i data-lucide="play" class="w-8 h-8 fill-current"></i>
    </button>
    <button class="px-6 py-2 rounded-md border border-outline-variant/30 font-bold text-sm uppercase tracking-widest hover:border-white transition-colors">
        Follow
    </button>
    <button class="text-on-surface-variant hover:text-white transition-colors">
        <i data-lucide="more-horizontal" class="w-8 h-8"></i>
    </button>
</section>

<!-- Artist Content -->
<section class="space-y-12">

    <!-- Popular Tracks -->
    @if($popular_tracks->isNotEmpty())
    <div class="max-w-4xl">
        <h2 class="font-headline text-2xl font-bold mb-6">Popular</h2>
        <div class="space-y-1">
            @foreach($popular_tracks as $index => $track)
            <div class="group flex items-center gap-4 px-4 py-2 hover:bg-surface-variant rounded-lg transition-colors cursor-pointer"
                 data-player-queue-id="{{ $playerQueueId }}"
                 data-player-index="{{ $index }}">
                <span class="w-4 text-center text-on-surface-variant group-hover:hidden">{{ $index + 1 }}</span>
                <button type="button"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}"
                        data-player-trigger="1"
                        class="hidden group-hover:block hover:scale-110 transition-transform">
                    <i data-lucide="play" class="w-4 h-4 text-primary fill-current"></i>
                </button>
                <div class="w-10 h-10 rounded shadow-md bg-surface-container-high flex items-center justify-center overflow-hidden">
                    @if($track->album->pochette ?? false)
                        <img class="w-full h-full object-cover" src="{{ $track->album->pochette }}" alt="{{ $track->titre }}"/>
                    @else
                        <i data-lucide="music" class="w-5 h-5 text-on-surface-variant"></i>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-2 min-w-0">
                        <p class="font-semibold text-white truncate">{{ $track->titre }}</p>
                        @if($track->media_type === 'video')
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-primary/20 text-primary border border-primary/30">Vidéo</span>
                        @endif
                    </div>
                    <p class="text-xs text-on-surface-variant">{{ $track->album->titre ?? '' }}</p>
                </div>
                <button type="button"
                        class="text-on-surface-variant opacity-0 group-hover:opacity-100 hover:text-white transition-all"
                        data-track-actions-trigger="1"
                        data-player-queue-id="{{ $playerQueueId }}"
                        data-player-index="{{ $index }}">
                    <i data-lucide="more-horizontal" class="w-4 h-4"></i>
                </button>
                <span class="text-on-surface-variant text-sm font-medium">{{ number_format($track->nb_ecoutes ?? 0, 0, ',', ' ') }}</span>
                <span class="text-on-surface-variant text-sm font-medium ml-12">{{ $track->duree ?? '--:--' }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Discography -->
    @if($artist->albums->isNotEmpty())
    <div class="space-y-6">
        <div class="flex items-end justify-between">
            <h2 class="font-headline text-2xl font-bold">Discography</h2>
            <span class="text-on-surface-variant text-xs font-bold uppercase tracking-widest">{{ $artist->albums->count() }} albums</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            @foreach($artist->albums as $album)
            <a href="{{ route('app.album', $album->id) }}"
               class="bg-surface-container p-4 rounded-xl hover:bg-surface-container-highest transition-colors cursor-pointer group block">
                <div class="relative mb-4 aspect-square">
                    @if($album->pochette)
                        <img class="w-full h-full object-cover rounded-lg shadow-xl" src="{{ $album->pochette }}" alt="{{ $album->titre }}"/>
                    @else
                        <div class="w-full h-full rounded-lg shadow-xl bg-surface-container-high flex items-center justify-center">
                            <i data-lucide="disc" class="w-10 h-10 text-on-surface-variant"></i>
                        </div>
                    @endif
                    <button class="absolute bottom-2 right-2 w-12 h-12 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-2xl opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <i data-lucide="play" class="w-8 h-8 fill-current"></i>
                    </button>
                </div>
                <h3 class="font-bold text-white mb-1 truncate group-hover:text-primary transition-colors">{{ $album->titre }}</h3>
                <p class="text-on-surface-variant text-sm font-medium">{{ $album->annee }} &bull; {{ ucfirst($album->genre ?? 'Album') }}</p>
            </a>
            @endforeach
        </div>
    </div>
    @else
    <div class="text-center py-16 text-on-surface-variant">
        <i data-lucide="disc" class="w-12 h-12 mb-4 mx-auto block"></i>
        <p class="font-semibold">Aucun album disponible pour cet artiste.</p>
    </div>
    @endif

    <!-- Biographie -->
    @if($artist->biographie)
    <div class="max-w-3xl space-y-4 pb-8">
        <h2 class="font-headline text-2xl font-bold">À propos</h2>
        <p class="text-on-surface-variant leading-relaxed">{{ $artist->biographie }}</p>
    </div>
    @endif

</section>
<script type="application/json" id="player-queue-{{ $playerQueueId }}">{!! $playerQueue->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
