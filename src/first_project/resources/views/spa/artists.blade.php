@extends('spa.layouts.app')

@section('content')

<div class="space-y-8">
    <!-- En-tête -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-headline font-extrabold text-4xl text-white tracking-tight">Artistes</h1>
            <p class="text-on-surface-variant mt-1 text-sm font-medium">{{ $artists->count() }} artiste(s) dans la bibliothèque</p>
        </div>
    </div>

    <!-- Grille des artistes -->
    @if($artists->isEmpty())
        <div class="flex flex-col items-center justify-center py-32 text-on-surface-variant">
            <i data-lucide="users" class="w-16 h-16 mb-4"></i>
            <p class="font-bold text-lg">Aucun artiste trouvé</p>
            <p class="text-sm mt-1">La bibliothèque est vide pour le moment.</p>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
            @foreach($artists as $artist)
            <a href="{{ route('app.artist', $artist->id) }}"
               class="bg-surface-container p-4 rounded-xl hover:bg-surface-container-highest transition-all duration-200 cursor-pointer group text-center block">
                <div class="relative mb-4 aspect-square mx-auto max-w-[160px]">
                    @if($artist->image_url)
                        <img class="w-full h-full object-cover rounded-full shadow-2xl border-4 border-transparent group-hover:border-primary/30 transition-all duration-300"
                             src="{{ $artist->image_url }}" alt="{{ $artist->nom_artiste }}"/>
                    @else
                        <div class="w-full h-full rounded-full shadow-2xl border-4 border-transparent group-hover:border-primary/30 transition-all duration-300 bg-surface-container-high flex items-center justify-center">
                            <i data-lucide="user" class="w-12 h-12 text-on-surface-variant"></i>
                        </div>
                    @endif
                    <!-- Bouton play au survol -->
                    <button class="absolute bottom-1 right-1 w-10 h-10 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-2xl opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <i data-lucide="play" class="w-5 h-5 fill-current"></i>
                    </button>
                </div>
                <h3 class="font-bold text-white mb-1 truncate group-hover:text-primary transition-colors">{{ $artist->nom_artiste }}</h3>
                <p class="text-on-surface-variant text-sm font-medium">
                    Artiste
                    @if($artist->pays)
                        &bull; {{ $artist->pays }}
                    @endif
                </p>
                @if($artist->nb_abonnes)
                    <p class="text-on-surface-variant text-xs mt-1">
                        {{ number_format($artist->nb_abonnes, 0, ',', ' ') }} abonnés
                    </p>
                @endif
            </a>
            @endforeach
        </div>
    @endif
</div>

@endsection
