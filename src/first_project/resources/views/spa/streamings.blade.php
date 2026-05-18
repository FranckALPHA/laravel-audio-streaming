@extends('spa.layouts.app')

@section('content')
<div class="space-y-8">

    <div>
        <h1 class="font-headline font-extrabold text-4xl text-white tracking-tight">Historique d'écoute</h1>
        <p class="text-on-surface-variant mt-1 text-sm font-medium">{{ $streamings->count() }} session(s) enregistrée(s)</p>
    </div>

    @if($streamings->isEmpty())
        <div class="flex flex-col items-center justify-center py-32 text-on-surface-variant">
            <i data-lucide="history" class="w-16 h-16 mb-4"></i>
            <p class="font-bold text-lg">Aucun historique d'écoute</p>
            <p class="text-sm mt-1">Commencez à écouter de la musique !</p>
        </div>
    @else
        <!-- Stats rapides -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-surface-container rounded-xl p-4 text-center">
                <i data-lucide="headphones" class="w-8 h-8 text-primary mb-2 mx-auto block"></i>
                <p class="font-extrabold text-2xl text-white">{{ $streamings->count() }}</p>
                <p class="text-on-surface-variant text-xs mt-1">Écoutes totales</p>
            </div>
            <div class="bg-surface-container rounded-xl p-4 text-center">
                <i data-lucide="music" class="w-8 h-8 text-primary mb-2 mx-auto block"></i>
                <p class="font-extrabold text-2xl text-white">{{ $streamings->unique('track_id')->count() }}</p>
                <p class="text-on-surface-variant text-xs mt-1">Titres distincts</p>
            </div>
            <div class="bg-surface-container rounded-xl p-4 text-center">
                <i data-lucide="zap" class="w-8 h-8 text-primary mb-2 mx-auto block"></i>
                <p class="font-extrabold text-2xl text-white">{{ $streamings->where('qualite', 'haute')->count() }}</p>
                <p class="text-on-surface-variant text-xs mt-1">En haute qualité</p>
            </div>
            <div class="bg-surface-container rounded-xl p-4 text-center">
                <i data-lucide="download-cloud" class="w-8 h-8 text-primary mb-2 mx-auto block"></i>
                <p class="font-extrabold text-2xl text-white">{{ $streamings->where('en_cache', true)->count() }}</p>
                <p class="text-on-surface-variant text-xs mt-1">En cache</p>
            </div>
        </div>

        <!-- Liste des streamings -->
        <div>
            <h2 class="font-headline text-xl font-bold mb-4">Sessions récentes</h2>
            <div class="bg-surface-container rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-outline-variant/20 text-on-surface-variant text-xs uppercase tracking-widest font-bold">
                            <th class="text-left py-3 px-4">Titre</th>
                            <th class="text-left py-3 px-4">Qualité</th>
                            <th class="text-left py-3 px-4">Mode</th>
                            <th class="text-left py-3 px-4">Cache</th>
                            <th class="text-left py-3 px-4">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($streamings as $stream)
                        <tr class="border-b border-outline-variant/10 hover:bg-surface-container-highest transition-colors group">
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded bg-surface-container-high flex items-center justify-center overflow-hidden flex-shrink-0">
                                        @if($stream->track?->album?->pochette)
                                            <img class="w-full h-full object-cover" src="{{ $stream->track->album->pochette }}" alt="{{ $stream->track->titre }}"/>
                                        @else
                                            <i data-lucide="music" class="w-4 h-4 text-on-surface-variant"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-white">{{ $stream->track?->titre ?? 'Titre inconnu' }}</p>
                                        <p class="text-xs text-on-surface-variant">{{ $stream->track?->album?->artist?->nom_artiste ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="@if($stream->qualite === 'haute') text-primary @else text-on-surface-variant @endif font-medium capitalize">
                                    {{ $stream->qualite ?? '—' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-on-surface-variant capitalize">{{ $stream->mode_lecture ?? '—' }}</td>
                            <td class="py-3 px-4">
                                @if($stream->en_cache)
                                    <i data-lucide="check-circle" class="text-primary w-4 h-4 fill-current"></i>
                                @else
                                    <i data-lucide="cloud" class="text-on-surface-variant/30 w-4 h-4"></i>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-on-surface-variant text-xs">
                                {{ $stream->started_at?->format('d M Y, H:i') ?? '—' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
