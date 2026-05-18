@extends('spa.layouts.app')

@section('content')
<div class="p-6">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center gap-4 mb-6">
            <a href="{{ route('app.moderation', ['tab' => 'artists']) }}" class="text-on-surface-variant hover:text-white transition-colors">
                <i data-lucide="arrow-left" class="w-6 h-6"></i>
            </a>
            <h1 class="text-3xl font-headline font-extrabold text-white">Modifier l'Artiste</h1>
        </div>

        <div class="bg-surface-container rounded-xl p-6">
            <form action="{{ route('app.moderation.artists.update', $artist->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Nom de l'artiste</label>
                    <input type="text" name="nom_artiste" value="{{ $artist->nom_artiste }}" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Pays</label>
                    <input type="text" name="pays" value="{{ $artist->pays }}" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                </div>
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Biographie</label>
                    <textarea name="biographie" rows="4" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">{{ $artist->biographie }}</textarea>
                </div>
                
                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('app.moderation', ['tab' => 'artists']) }}" class="bg-surface-container-highest text-white font-bold px-4 py-2 rounded-full hover:bg-surface-container-high transition-all active:scale-95">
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
