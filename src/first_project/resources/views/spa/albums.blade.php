@extends('spa.layouts.app')

@section('content')

<div class="space-y-8">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-headline font-extrabold text-4xl text-white tracking-tight">Albums</h1>
            <p class="text-on-surface-variant mt-1 text-sm font-medium">{{ $albums->count() }} album(s)</p>
        </div>
    </div>

    @if($albums->isEmpty())
        <div class="flex flex-col items-center justify-center py-32 text-on-surface-variant">
            <i data-lucide="disc" class="w-16 h-16 mb-4"></i>
            <p class="font-bold text-lg">Aucun album disponible</p>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
            @foreach($albums as $album)
            <a href="{{ route('app.album', $album->id) }}"
               class="bg-surface-container p-4 rounded-xl hover:bg-surface-container-highest transition-all duration-200 cursor-pointer group block">
                <div class="relative mb-4 aspect-square">
                    @if($album->pochette)
                        <img class="w-full h-full object-cover rounded-lg shadow-xl" src="{{ $album->pochette }}" alt="{{ $album->titre }}"/>
                    @else
                        <div class="w-full h-full rounded-lg shadow-xl bg-surface-container-high flex items-center justify-center">
                            <i data-lucide="disc" class="w-12 h-12 text-on-surface-variant"></i>
                        </div>
                    @endif
                    <button class="absolute bottom-2 right-2 w-12 h-12 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-2xl opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <i data-lucide="play" class="w-6 h-6 fill-current"></i>
                    </button>
                </div>
                <h3 class="font-bold text-white mb-1 truncate group-hover:text-primary transition-colors">{{ $album->titre }}</h3>
                <p class="text-on-surface-variant text-xs font-medium">
                    {{ $album->annee ?? '' }}
                    @if($album->artist)
                        &bull; {{ $album->artist->nom_artiste }}
                    @endif
                </p>
            </a>
            @endforeach
        </div>
    @endif
</div>

@endsection
