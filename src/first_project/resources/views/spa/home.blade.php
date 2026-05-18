@extends('spa.layouts.app')

@section('content')
<!-- Welcome Greeting -->
<section class="py-8">
    <h1 class="font-headline text-3xl font-extrabold tracking-tight mb-6">Good afternoon</h1>
    
    <!-- Quick Access Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach($quick_access as $item)
            <!-- Recently Played Row Item -->
            <div class="group flex items-center bg-white/10 hover:bg-white/20 transition-all rounded-lg overflow-hidden cursor-pointer">
                <div class="w-20 h-20 flex-shrink-0 relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/30 to-background z-10"></div>
                    @if(isset($item->cover_url) && $item->cover_url)
                        <img alt="{{ $item->titre ?? $item->nom }}" class="w-full h-full object-cover relative z-0" src="{{ $item->cover_url }}"/>
                    @else
                        <div class="w-full h-full bg-surface-container-high flex items-center justify-center relative z-0">
                            <i data-lucide="{{ isset($item->titre) ? 'disc' : 'list-music' }}" class="w-6 h-6 text-on-surface-variant"></i>
                        </div>
                    @endif
                </div>
                <div class="px-4 flex flex-col flex-grow">
                    <span class="font-bold text-sm">{{ $item->titre ?? $item->nom }}</span>
                    @if(isset($item->artist))
                        <span class="text-xs text-on-surface-variant">{{ $item->artist->nom_artiste }}</span>
                    @endif
                </div>
                <div class="pr-4 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="w-12 h-12 bg-primary text-on-primary-container rounded-full flex items-center justify-center shadow-lg transform hover:scale-105">
                        <i data-lucide="play" class="w-6 h-6 fill-current"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Recent Albums Section -->
<section class="py-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-headline text-2xl font-bold tracking-tight">Nouveaux Albums</h2>
        <a class="text-on-surface-variant font-bold text-sm hover:underline" href="#">Voir tout</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach($albums as $album)
            <div class="bg-surface-container hover:bg-surface-container-high p-4 rounded-xl transition-all group cursor-pointer">
                <div class="relative aspect-square mb-4 shadow-2xl rounded-lg overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/30 to-background z-10"></div>
                    @if($album->cover_url)
                        <img alt="{{ $album->titre }}" class="w-full h-full object-cover relative z-0" src="{{ $album->cover_url }}"/>
                    @else
                        <div class="w-full h-full bg-surface-container-high flex items-center justify-center relative z-0">
                            <i data-lucide="disc" class="w-8 h-8 text-on-surface-variant"></i>
                        </div>
                    @endif
                    <div class="absolute bottom-4 right-4 z-20 translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                        <button class="w-14 h-14 bg-primary text-on-primary-container rounded-full flex items-center justify-center shadow-xl shadow-black/40">
                            <i data-lucide="play" class="w-6 h-6 fill-current"></i>
                        </button>
                    </div>
                </div>
                <h3 class="font-bold text-base mb-1 truncate">{{ $album->titre }}</h3>
                <p class="text-sm text-on-surface-variant truncate">{{ $album->artist->nom_artiste }}</p>
            </div>
        @endforeach
    </div>
</section>

<!-- Recent Tracks Section -->
<section class="py-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-headline text-2xl font-bold tracking-tight">Morceaux Récents</h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($tracks as $track)
            <div class="bg-surface-container hover:bg-surface-container-high p-3 rounded-lg flex items-center gap-4 transition-all group cursor-pointer">
                <div class="w-12 h-12 bg-surface-container-highest rounded flex items-center justify-center flex-none">
                    <i data-lucide="music" class="w-6 h-6 text-white/20"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-white font-medium truncate">{{ $track->titre }}</h3>
                    <p class="text-on-surface-variant text-xs truncate">{{ $track->album->artist->nom_artiste }}</p>
                </div>
                <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                    <button class="w-8 h-8 bg-primary text-on-primary-container rounded-full flex items-center justify-center">
                        <i data-lucide="play" class="w-4 h-4 fill-current"></i>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Top Artists Section -->
<section class="py-12">
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-headline text-2xl font-bold tracking-tight">Artistes Populaires</h2>
        <a class="text-on-surface-variant font-bold text-sm hover:underline" href="{{ route('app.artists') }}">Voir tout</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
        @foreach($artists as $artist)
            <div class="bg-surface-container hover:bg-surface-container-high p-4 rounded-xl transition-all group cursor-pointer text-center">
                <div class="relative aspect-square mb-4 shadow-2xl rounded-full overflow-hidden mx-auto w-3/4">
                    @if($artist->image_url)
                        <img alt="{{ $artist->nom_artiste }}" class="w-full h-full object-cover" src="{{ $artist->image_url }}"/>
                    @else
                        <div class="w-full h-full bg-surface-container-high flex items-center justify-center">
                            <i data-lucide="user" class="w-12 h-12 text-on-surface-variant"></i>
                        </div>
                    @endif
                </div>
                <h3 class="font-bold text-base mb-1">{{ $artist->nom_artiste }}</h3>
                <p class="text-sm text-on-surface-variant">{{ $artist->pays ?? 'Artiste' }}</p>
            </div>
        @endforeach
    </div>
</section>

<script>
    // Initialize Lucide icons
    lucide.createIcons();
</script>
@endsection
