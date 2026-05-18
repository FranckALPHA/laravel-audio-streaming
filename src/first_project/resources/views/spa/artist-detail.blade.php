@extends('spa.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8 px-4">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ url()->previous() ?? route('app.home') }}" class="text-on-surface-variant hover:text-white flex items-center gap-2 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            Retour
        </a>
    </div>

    <!-- Artist Header -->
    <div class="bg-surface-container rounded-xl p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        
        <div class="relative flex flex-col md:flex-row gap-6 items-start md:items-center">
            <!-- Avatar Placeholder or Icon -->
            <div class="w-24 h-24 bg-surface-container-highest rounded-full flex items-center justify-center border border-outline-variant">
                <i data-lucide="user" class="w-12 h-12 text-primary"></i>
            </div>
            
            <div class="flex-1">
                <div class="flex items-center gap-3">
                    <h1 class="text-4xl font-bold text-white">{{ $artist->nom_artiste }}</h1>
                    @if($artist->status == 'certified')
                        <span class="bg-primary/20 text-primary text-xs font-bold px-2.5 py-0.5 rounded-full flex items-center gap-1">
                            <i data-lucide="check" class="w-3 h-3"></i> Certifié
                        </span>
                    @else
                        <span class="bg-yellow-500/20 text-yellow-500 text-xs font-bold px-2.5 py-0.5 rounded-full">
                            En attente
                        </span>
                    @endif
                </div>
                
                @if($artist->pays)
                    <p class="text-on-surface-variant flex items-center gap-2 mt-1">
                        <i data-lucide="globe" class="w-4 h-4"></i>
                        {{ $artist->pays }}
                    </p>
                @endif
                
                @if($artist->biographie)
                    <p class="text-on-surface-variant mt-4 max-w-3xl text-sm leading-relaxed">
                        {{ $artist->biographie }}
                    </p>
                @endif
            </div>
            
            <!-- Actions for Admin -->
            @if(auth()->user()->role === 'admin' && $artist->status === 'pending')
                <div class="flex-none">
                    <form action="{{ route('app.moderation.artists.approve', $artist->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-primary text-on-primary-container font-bold px-6 py-3 rounded-full hover:bg-primary-dim transition-all active:scale-95 shadow-lg shadow-primary/10 flex items-center gap-2">
                            <i data-lucide="user-check" class="w-5 h-5"></i>
                            Certifier l'Artiste
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Albums List -->
        <div class="lg:col-span-1">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                <i data-lucide="disc" class="w-5 h-5 text-primary"></i>
                Albums ({{ $albums->count() }})
            </h2>
            
            @if($albums->isEmpty())
                <div class="bg-surface-container rounded-xl p-6 text-center text-on-surface-variant text-sm">
                    Aucun album pour le moment.
                </div>
            @else
                <div class="space-y-4">
                    @foreach($albums as $album)
                        <div class="bg-surface-container rounded-xl p-4 flex gap-4 items-center border border-transparent hover:border-outline-variant transition-colors">
                            <div class="w-16 h-16 bg-surface-container-highest rounded-lg flex items-center justify-center flex-none">
                                <i data-lucide="music" class="w-8 h-8 text-white/20"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-white font-medium truncate">{{ $album->titre }}</h3>
                                <p class="text-on-surface-variant text-xs mt-0.5">{{ $album->created_at->format('Y') }}</p>
                                <span class="text-xs font-bold mt-1 inline-block px-2 py-0.5 rounded {{ $album->status == 'approved' ? 'bg-green-500/20 text-green-500' : ($album->status == 'pending' ? 'bg-yellow-500/20 text-yellow-500' : 'bg-red-500/20 text-red-500') }}">
                                    {{ $album->status == 'approved' ? 'Approuvé' : ($album->status == 'pending' ? 'En attente' : 'Rejeté') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Tracks List -->
        <div class="lg:col-span-2">
            <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                <i data-lucide="music-2" class="w-5 h-5 text-primary"></i>
                Morceaux ({{ $tracks->count() }})
            </h2>
            
            @if($tracks->isEmpty())
                <div class="bg-surface-container rounded-xl p-6 text-center text-on-surface-variant text-sm">
                    Aucun morceau pour le moment.
                </div>
            @else
                <div class="bg-surface-container rounded-xl overflow-hidden">
                    <table class="w-full text-left text-sm text-on-surface-variant">
                        <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                            <tr>
                                <th class="px-6 py-3">Titre</th>
                                <th class="px-6 py-3">Album</th>
                                <th class="px-6 py-3">Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tracks as $track)
                                <tr class="border-b border-outline-variant/50 hover:bg-surface-container-highest transition-colors">
                                    <td class="px-6 py-4 text-white font-medium">{{ $track->titre }}</td>
                                    <td class="px-6 py-4">{{ $track->album->titre }}</td>
                                    <td class="px-6 py-4">
                                        <span class="text-xs font-bold px-2 py-0.5 rounded {{ $track->status == 'approved' ? 'bg-green-500/20 text-green-500' : ($track->status == 'pending' ? 'bg-yellow-500/20 text-yellow-500' : 'bg-red-500/20 text-red-500') }}">
                                            {{ $track->status == 'approved' ? 'Approuvé' : ($track->status == 'pending' ? 'En attente' : 'Rejeté') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
