@extends('spa.layouts.app')

@section('content')
<div class="space-y-8">

    <!-- En-tête -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-headline font-extrabold text-4xl text-white tracking-tight">Playlists</h1>
            <p class="text-on-surface-variant mt-1 text-sm font-medium">{{ $playlists->count() }} playlist(s)</p>
        </div>
        <button id="open-create-playlist"
                class="flex items-center gap-2 bg-primary text-on-primary-container font-bold px-5 py-2.5 rounded-full hover:scale-105 transition-transform text-sm">
            <span class="material-symbols-outlined text-lg">add</span>
            Créer une playlist
        </button>
    </div>

    @if($playlists->isEmpty())
        <div class="flex flex-col items-center justify-center py-32 text-on-surface-variant">
            <span class="material-symbols-outlined text-6xl mb-4">queue_music</span>
            <p class="font-bold text-lg">Aucune playlist disponible</p>
            <p class="text-sm mt-1">Créez votre première playlist !</p>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-6">
            @foreach($playlists as $playlist)
            <div class="bg-surface-container p-4 rounded-xl hover:bg-surface-container-highest transition-all duration-200 group">
                <a href="{{ route('app.playlist', $playlist->id) }}" class="block">
                    <div class="relative mb-4 aspect-square">
                        @if($playlist->cover_url)
                            <img class="w-full h-full object-cover rounded-lg shadow-xl" src="{{ $playlist->cover_url }}" alt="{{ $playlist->nom }}"/>
                        @else
                            <div class="w-full h-full rounded-lg shadow-xl flex items-center justify-center"
                                 style="background: linear-gradient(135deg, {{ $playlist->theme_color ?? '#1DB954' }}33, {{ $playlist->theme_color ?? '#1DB954' }}99)">
                                <span class="material-symbols-outlined text-5xl text-white/60">queue_music</span>
                            </div>
                        @endif
                        <button class="absolute bottom-2 right-2 w-12 h-12 rounded-full bg-primary flex items-center justify-center text-on-primary shadow-2xl opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                            <span class="material-symbols-outlined text-2xl" style="font-variation-settings: 'FILL' 1;">play_arrow</span>
                        </button>
                    </div>
                    <h3 class="font-bold text-white mb-1 truncate group-hover:text-primary transition-colors">{{ $playlist->nom }}</h3>
                    <p class="text-on-surface-variant text-xs font-medium">
                        {{ $playlist->est_publique ? 'Publique' : 'Privée' }}
                        @if($playlist->tracks_count)
                            &bull; {{ $playlist->tracks_count }} titre(s)
                        @endif
                    </p>
                </a>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-xs text-on-surface-variant">{{ $playlist->liked_by_users_count }} like(s)</span>
                    <form method="POST" action="{{ route('app.playlists.like', $playlist->id) }}">
                        @csrf
                        @php $liked = in_array($playlist->id, $likedPlaylistIds ?? [], true); @endphp
                        <button type="submit"
                                class="material-symbols-outlined text-xl {{ $liked ? 'text-primary' : 'text-on-surface-variant' }} hover:text-primary transition-colors"
                                style="{{ $liked ? "font-variation-settings: 'FILL' 1;" : '' }}">
                            favorite
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal création playlist -->
<div id="create-playlist-modal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-black/70 backdrop-blur-sm"></div>
    <div class="relative z-10 h-full w-full flex items-center justify-center p-6">
        <div class="w-full max-w-lg rounded-2xl bg-surface-container border border-outline-variant/20 shadow-2xl">
            <div class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/15">
                <h2 class="text-white font-bold text-lg">Nouvelle playlist</h2>
                <button id="close-create-playlist" class="text-on-surface-variant hover:text-white">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <form method="POST" action="{{ route('app.playlists.store') }}" class="px-6 py-6 space-y-4">
                @csrf
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest">Nom</label>
                    <input name="nom" required
                           class="mt-2 w-full bg-surface-container-highest border-none rounded-lg py-3 px-4 text-white focus:ring-1 focus:ring-primary/50"
                           placeholder="Ma playlist Afro" value="{{ old('nom') }}"/>
                    @error('nom')
                        <p class="text-error text-xs font-semibold mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="text-xs font-semibold text-on-surface-variant uppercase tracking-widest">Description</label>
                    <textarea name="description" rows="3"
                              class="mt-2 w-full bg-surface-container-highest border-none rounded-lg py-3 px-4 text-white focus:ring-1 focus:ring-primary/50"
                              placeholder="Ambiance chill, afrobeats, amapiano...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-error text-xs font-semibold mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <label class="inline-flex items-center gap-3 text-sm text-on-surface-variant">
                    <input type="checkbox" name="est_publique" value="1" class="rounded border-outline-variant/40 bg-surface-container-highest text-primary focus:ring-primary/50">
                    Rendre cette playlist publique
                </label>
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" id="cancel-create-playlist"
                            class="px-4 py-2 rounded-full text-on-surface-variant hover:text-white hover:bg-surface-container-high transition-colors">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-5 py-2 rounded-full bg-primary text-on-primary-container font-bold hover:scale-105 transition-transform">
                        Créer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('create-playlist-modal');
const openBtn = document.getElementById('open-create-playlist');
const closeBtn = document.getElementById('close-create-playlist');
const cancelBtn = document.getElementById('cancel-create-playlist');

function openModal() {
    modal.classList.remove('hidden');
}
function closeModal() {
    modal.classList.add('hidden');
}
openBtn?.addEventListener('click', openModal);
closeBtn?.addEventListener('click', closeModal);
cancelBtn?.addEventListener('click', closeModal);
modal?.addEventListener('click', function(e) {
    if (e.target === modal) closeModal();
});

@if(request('create'))
    openModal();
@endif
</script>
@endsection
