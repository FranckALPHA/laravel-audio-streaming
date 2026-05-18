@extends('spa.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-white">Soumettre un Album</h1>
        <a href="{{ route('app.home') }}" class="text-on-surface-variant hover:text-white flex items-center gap-2">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            Retour
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-500/10 border border-red-500 text-red-500 px-4 py-3 rounded-lg mb-6">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('app.submit-album.post') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="bg-surface-container rounded-xl p-6 space-y-4">
            <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                <i data-lucide="disc" class="w-5 h-5 text-primary"></i>
                Détails de l'Album
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Artiste</label>
                    <select name="artist_id" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                        @foreach($artists as $artist)
                            <option value="{{ $artist->id }}" {{ old('artist_id') == $artist->id ? 'selected' : '' }}>{{ $artist->nom_artiste }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Titre de l'album</label>
                    <div class="relative">
                        <i data-lucide="type" class="w-5 h-5 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="titre" value="{{ old('titre') }}" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg pl-10 pr-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Ex: Formule 7">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Année</label>
                    <div class="relative">
                        <i data-lucide="calendar" class="w-5 h-5 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="number" name="annee" value="{{ old('annee', date('Y')) }}" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg pl-10 pr-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Genre</label>
                    <div class="relative">
                        <i data-lucide="music-2" class="w-5 h-5 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <select name="genre" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg pl-10 pr-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                            <option value="">Sélectionner un genre</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre->nom }}" {{ old('genre') == $genre->nom ? 'selected' : '' }}>{{ $genre->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Pochette (Image)</label>
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-outline-variant rounded-lg cursor-pointer hover:border-primary hover:bg-surface-container-highest transition-colors">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i data-lucide="upload-cloud" class="w-8 h-8 text-on-surface-variant mb-2"></i>
                            <p class="text-sm text-on-surface-variant file-pochette-text">Choisir une image (JPG, PNG)</p>
                        </div>
                        <input type="file" name="pochette" accept="image/*" class="hidden">
                    </label>
                </div>
            </div>
        </div>

        <div class="bg-surface-container rounded-xl p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                    <i data-lucide="list-music" class="w-5 h-5 text-primary"></i>
                    Morceaux
                </h2>
                <button type="button" id="add-track-btn" class="flex items-center gap-2 bg-primary text-on-primary-container font-bold px-4 py-2 rounded-full hover:bg-primary-dim transition-all active:scale-95">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Ajouter un morceau
                </button>
            </div>

            <div id="tracks-container" class="space-y-4">
                <!-- Track items will be inserted here -->
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="flex items-center gap-2 bg-primary text-on-primary-container font-bold px-8 py-3 rounded-full hover:bg-primary-dim transition-all active:scale-95 text-lg shadow-lg shadow-primary/10">
                <i data-lucide="send" class="w-5 h-5"></i>
                Soumettre pour validation
            </button>
        </div>
    </form>
</div>

<!-- Template for a track row -->
<template id="track-template">
    <div class="track-row bg-surface-container-highest rounded-lg p-4 grid grid-cols-1 md:grid-cols-4 gap-4 relative border border-transparent hover:border-outline-variant transition-colors">
        <button type="button" class="remove-track-btn absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition-colors">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
        <div>
            <label class="block text-sm font-medium text-on-surface-variant mb-1">Titre</label>
            <div class="relative">
                <i data-lucide="music" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" class="track-titre w-full bg-surface border border-outline-variant rounded-lg pl-9 pr-3 py-1.5 text-white focus:outline-none focus:border-primary transition-colors" required placeholder="Titre du morceau">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-on-surface-variant mb-1">Durée (sec)</label>
            <div class="relative">
                <i data-lucide="clock" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="number" class="track-duree w-full bg-surface border border-outline-variant rounded-lg pl-9 pr-3 py-1.5 text-white focus:outline-none focus:border-primary transition-colors" required placeholder="Ex: 180">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-on-surface-variant mb-1">Genre</label>
            <div class="relative">
                <i data-lucide="tag" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                <select class="track-genre w-full bg-surface border border-outline-variant rounded-lg pl-9 pr-3 py-1.5 text-white focus:outline-none focus:border-primary transition-colors">
                    <option value="">Genre</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->nom }}">{{ $genre->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-on-surface-variant mb-1">Fichier Audio</label>
            <label class="flex items-center gap-2 bg-surface border border-outline-variant rounded-lg px-3 py-1.5 cursor-pointer hover:border-primary transition-colors h-[38px]">
                <i data-lucide="file-music" class="w-4 h-4 text-on-surface-variant"></i>
                <span class="text-sm text-on-surface-variant file-label-span truncate">Choisir le fichier</span>
                <input type="file" class="track-fichier hidden" required accept="audio/*">
            </label>
        </div>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tracksContainer = document.getElementById('tracks-container');
    const addTrackBtn = document.getElementById('add-track-btn');
    const trackTemplate = document.getElementById('track-template');

    let trackIndex = 0;

    function addTrackRow() {
        const clone = trackTemplate.content.cloneNode(true);
        const row = clone.querySelector('.track-row');
        
        row.querySelector('.track-titre').name = `tracks[${trackIndex}][titre]`;
        row.querySelector('.track-duree').name = `tracks[${trackIndex}][duree]`;
        row.querySelector('.track-genre').name = `tracks[${trackIndex}][genre]`;
        
        const fileInput = row.querySelector('.track-fichier');
        fileInput.name = `tracks[${trackIndex}][fichier]`;
        
        const labelSpan = row.querySelector('.file-label-span');
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                labelSpan.textContent = this.files[0].name;
                labelSpan.classList.remove('text-on-surface-variant');
                labelSpan.classList.add('text-white');
            } else {
                labelSpan.textContent = 'Choisir le fichier';
                labelSpan.classList.remove('text-white');
                labelSpan.classList.add('text-on-surface-variant');
            }
        });
        
        tracksContainer.appendChild(clone);
        trackIndex++;
        
        lucide.createIcons();
        
        const rows = tracksContainer.querySelectorAll('.track-row');
        const lastRow = rows[rows.length - 1];
        lastRow.querySelector('.remove-track-btn').addEventListener('click', function() {
            if (tracksContainer.querySelectorAll('.track-row').length > 1) {
                lastRow.remove();
            } else {
                alert('Vous devez ajouter au moins un morceau.');
            }
        });
    }

    // Add first row by default
    addTrackRow();

    addTrackBtn.addEventListener('click', addTrackRow);

    // Handle Pochette file label
    const pochetteInput = document.querySelector('input[name="pochette"]');
    const pochetteText = document.querySelector('.file-pochette-text');
    
    pochetteInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            pochetteText.textContent = this.files[0].name;
            pochetteText.classList.remove('text-on-surface-variant');
            pochetteText.classList.add('text-white');
        } else {
            pochetteText.textContent = 'Choisir une image (JPG, PNG)';
            pochetteText.classList.remove('text-white');
            pochetteText.classList.add('text-on-surface-variant');
        }
    });
});
</script>
@endsection
