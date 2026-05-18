@extends('spa.layouts.app')

@section('content')
<div class="p-6">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('app.moderation', ['tab' => 'genres']) }}" class="text-on-surface-variant hover:text-white transition-colors">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h1 class="text-3xl font-headline font-extrabold text-white">Modifier le Genre</h1>
        </div>

        <div class="bg-surface-container rounded-xl p-6">
            <form action="{{ route('app.moderation.genres.update', $genre->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Nom du genre</label>
                    <input type="text" name="nom" value="{{ $genre->nom }}" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Image (Fichier)</label>
                    <div class="flex items-center gap-4">
                        @if($genre->image)
                            <img src="{{ $genre->image }}" alt="{{ $genre->nom }}" class="w-12 h-12 rounded-lg object-cover">
                        @endif
                        <label class="cursor-pointer w-12 h-12 bg-surface-container-highest border border-outline-variant rounded-lg flex items-center justify-center hover:bg-surface-container-high transition-colors group" title="Uploader une image">
                            <i data-lucide="image-plus" class="w-6 h-6 text-on-surface-variant group-hover:text-primary transition-colors"></i>
                            <input type="file" name="image_file" class="hidden" accept="image/*" onchange="document.getElementById('edit-genre-file-name').textContent = this.files[0] ? this.files[0].name : 'Aucun fichier choisi'">
                        </label>
                        <span class="text-sm text-on-surface-variant" id="edit-genre-file-name">Aucun fichier choisi</span>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Ou Image URL</label>
                    <input type="text" name="image" value="{{ $genre->image }}" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Couleur</label>
                    <input type="color" name="color" value="{{ $genre->color ?? '#5B21B6' }}" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-2 py-1 text-white focus:outline-none focus:border-primary transition-colors h-10">
                </div>
                
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('app.moderation', ['tab' => 'genres']) }}" class="bg-surface-container-highest text-white font-bold px-4 py-2 rounded-full hover:bg-surface-container-high transition-all active:scale-95">
                        Annuler
                    </a>
                    <button type="submit" class="bg-primary text-on-primary-container font-bold px-4 py-2 rounded-full hover:bg-primary-dim transition-all active:scale-95 flex items-center gap-2">
                        <i data-lucide="check" class="w-5 h-5"></i>
                        Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
