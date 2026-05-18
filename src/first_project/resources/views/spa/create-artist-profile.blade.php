@extends('spa.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-white">Créer mon Profil Artiste</h1>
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

    <form action="{{ route('app.artist.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="bg-surface-container rounded-xl p-6 space-y-4">
            <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                <i data-lucide="user" class="w-5 h-5 text-primary"></i>
                Informations Artiste
            </h2>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Nom d'artiste</label>
                    <div class="relative">
                        <i data-lucide="mic" class="w-5 h-5 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="nom_artiste" value="{{ old('nom_artiste') }}" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg pl-10 pr-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Ex: Burna Boy">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Pays</label>
                    <div class="relative">
                        <i data-lucide="globe" class="w-5 h-5 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input type="text" name="pays" value="{{ old('pays') }}" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg pl-10 pr-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Ex: Nigeria">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-on-surface-variant mb-1">Biographie</label>
                    <textarea name="biographie" rows="4" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Parlez-nous de vous...">{{ old('biographie') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="flex items-center gap-2 bg-primary text-on-primary-container font-bold px-8 py-3 rounded-full hover:bg-primary-dim transition-all active:scale-95 text-lg shadow-lg shadow-primary/10">
                <i data-lucide="check" class="w-5 h-5"></i>
                Créer mon profil
            </button>
        </div>
    </form>
</div>
@endsection
