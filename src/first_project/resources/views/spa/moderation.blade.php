@extends('spa.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold text-white">Tableau de Bord & Modération</h1>
        <a href="{{ route('app.home') }}" class="text-on-surface-variant hover:text-white flex items-center gap-2">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
            Retour
        </a>
    </div>

    @if(session('success'))
        <div class="bg-primary/10 border border-primary text-primary px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
            <i data-lucide="check-circle" class="w-5 h-5"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Card Albums -->
        <div class="bg-surface-container rounded-xl p-6 flex items-center gap-4">
            <div class="bg-primary/10 p-3 rounded-full text-primary">
                <i data-lucide="disc" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-on-surface-variant text-xs uppercase font-medium">Total Albums</p>
                <p class="text-2xl font-bold text-white">{{ $stats['total_albums'] }}</p>
                <p class="text-xs text-yellow-500 flex items-center gap-1">
                    <i data-lucide="clock" class="w-3 h-3"></i>
                    {{ $stats['pending_albums'] }} en attente
                </p>
            </div>
        </div>
        <!-- Card Morceaux -->
        <div class="bg-surface-container rounded-xl p-6 flex items-center gap-4">
            <div class="bg-primary/10 p-3 rounded-full text-primary">
                <i data-lucide="music" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-on-surface-variant text-xs uppercase font-medium">Total Morceaux</p>
                <p class="text-2xl font-bold text-white">{{ $stats['total_tracks'] }}</p>
                <p class="text-xs text-yellow-500 flex items-center gap-1">
                    <i data-lucide="clock" class="w-3 h-3"></i>
                    {{ $stats['pending_tracks'] }} en attente
                </p>
            </div>
        </div>
        <!-- Card Artistes -->
        <div class="bg-surface-container rounded-xl p-6 flex items-center gap-4">
            <div class="bg-primary/10 p-3 rounded-full text-primary">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-on-surface-variant text-xs uppercase font-medium">Artistes Certifiés</p>
                <p class="text-2xl font-bold text-white">{{ $allArtists->count() }}</p>
                <p class="text-xs text-yellow-500 flex items-center gap-1">
                    <i data-lucide="clock" class="w-3 h-3"></i>
                    {{ $stats['pending_artists'] }} en attente
                </p>
            </div>
        </div>
        <!-- Card Genres -->
        <div class="bg-surface-container rounded-xl p-6 flex items-center gap-4">
            <div class="bg-primary/10 p-3 rounded-full text-primary">
                <i data-lucide="tags" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-on-surface-variant text-xs uppercase font-medium">Genres Musicaux</p>
                <p class="text-2xl font-bold text-white">{{ $stats['total_genres'] }}</p>
                <p class="text-xs text-on-surface-variant">Disponibles</p>
            </div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-outline-variant mb-6">
        <nav class="flex gap-4">
            <a href="{{ route('app.moderation', ['tab' => 'dashboard']) }}" class="py-3 px-1 text-sm font-medium border-b-2 transition-colors {{ $activeTab == 'dashboard' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-white' }}">Tableau de bord</a>
            @if(auth()->user()->hasPermission('albums:read'))
            <a href="{{ route('app.moderation', ['tab' => 'albums']) }}" class="py-3 px-1 text-sm font-medium border-b-2 transition-colors {{ $activeTab == 'albums' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-white' }}">Albums</a>
            @endif
            @if(auth()->user()->hasPermission('tracks:read'))
            <a href="{{ route('app.moderation', ['tab' => 'tracks']) }}" class="py-3 px-1 text-sm font-medium border-b-2 transition-colors {{ $activeTab == 'tracks' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-white' }}">Morceaux</a>
            @endif
            @if(auth()->user()->hasPermission('artists:read'))
            <a href="{{ route('app.moderation', ['tab' => 'artists']) }}" class="py-3 px-1 text-sm font-medium border-b-2 transition-colors {{ $activeTab == 'artists' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-white' }}">Artistes</a>
            @endif
            @if(auth()->user()->hasPermission('genres:read'))
            <a href="{{ route('app.moderation', ['tab' => 'genres']) }}" class="py-3 px-1 text-sm font-medium border-b-2 transition-colors {{ $activeTab == 'genres' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-white' }}">Genres</a>
            @endif
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('app.moderation', ['tab' => 'users']) }}" class="py-3 px-1 text-sm font-medium border-b-2 transition-colors {{ $activeTab == 'users' ? 'border-primary text-primary' : 'border-transparent text-on-surface-variant hover:text-white' }}">Utilisateurs</a>
            @endif
        </nav>
    </div>

    <!-- Tab Content -->
    <div>
        @if($activeTab == 'dashboard')
            <div class="space-y-8">
                <!-- Quick Actions -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Create Artist -->
                    @if(auth()->user()->hasPermission('artists:create'))
                    <section class="bg-surface-container rounded-xl p-6">
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                            <i data-lucide="user-plus" class="w-5 h-5 text-primary"></i>
                            Ajouter un Artiste
                        </h2>
                        <form action="{{ route('app.moderation.artists.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant mb-1">Nom de l'artiste</label>
                                <input type="text" name="nom_artiste" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Ex: Fally Ipupa">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant mb-1">Pays</label>
                                <input type="text" name="pays" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Ex: RDC">
                            </div>
                            <button type="submit" class="w-full bg-primary text-on-primary-container font-bold px-4 py-2.5 rounded-full hover:bg-primary-dim transition-all active:scale-95 flex items-center justify-center gap-2">
                                <i data-lucide="check" class="w-5 h-5"></i>
                                Créer l'artiste
                            </button>
                        </form>
                    </section>
                    @endif

                    <!-- Create Genre -->
                    @if(auth()->user()->hasPermission('genres:create'))
                    <section class="bg-surface-container rounded-xl p-6">
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                            <i data-lucide="tag" class="w-5 h-5 text-primary"></i>
                            Ajouter un Genre
                        </h2>
                        <form action="{{ route('app.moderation.genres.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant mb-1">Nom du genre</label>
                                <input type="text" name="nom" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Ex: Amapiano">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant mb-1">Image (Fichier)</label>
                                <div class="flex items-center gap-4">
                                    <label class="cursor-pointer w-12 h-12 bg-surface-container-highest border border-outline-variant rounded-lg flex items-center justify-center hover:bg-surface-container-high transition-colors group" title="Uploader une image">
                                        <i data-lucide="image-plus" class="w-6 h-6 text-on-surface-variant group-hover:text-primary transition-colors"></i>
                                        <input type="file" name="image_file" class="hidden" accept="image/*" onchange="document.getElementById('genre-file-name').textContent = this.files[0] ? this.files[0].name : 'Aucun fichier choisi'">
                                    </label>
                                    <span class="text-sm text-on-surface-variant" id="genre-file-name">Aucun fichier choisi</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant mb-1">Ou Image URL</label>
                                <input type="text" name="image" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors" placeholder="Ex: https://...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-on-surface-variant mb-1">Couleur</label>
                                <input type="color" name="color" class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-2 py-1 text-white focus:outline-none focus:border-primary transition-colors h-10" value="#5B21B6">
                            </div>
                            <button type="submit" class="w-full bg-primary text-on-primary-container font-bold px-4 py-2.5 rounded-full hover:bg-primary-dim transition-all active:scale-95 flex items-center justify-center gap-2">
                                <i data-lucide="check" class="w-5 h-5"></i>
                                Créer le genre
                            </button>
                        </form>
                    </section>
                    @endif
                </div>

                <!-- Pending Requests Summary -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Pending Albums -->
                    <section class="bg-surface-container rounded-xl p-6">
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <i data-lucide="disc" class="w-5 h-5 text-primary"></i>
                                Albums en attente
                            </span>
                            <span class="text-sm text-yellow-500">{{ $stats['pending_albums'] }}</span>
                        </h2>
                        @php $pendingAlbums = $allAlbums->where('status', 'pending')->take(5); @endphp
                        @if($pendingAlbums->isEmpty())
                            <p class="text-on-surface-variant text-sm">Aucun album en attente.</p>
                        @else
                            <div class="space-y-3">
                                @foreach($pendingAlbums as $album)
                                    <div class="flex items-center justify-between bg-surface-container-highest p-3 rounded-lg">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $album->pochette ?? 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=100&q=80' }}" class="w-10 h-10 rounded object-cover">
                                            <div>
                                                <p class="text-white font-medium text-sm">{{ $album->titre }}</p>
                                                <p class="text-on-surface-variant text-xs">{{ $album->artist->nom_artiste }}</p>
                                            </div>
                                        </div>
                                        <a href="{{ route('app.moderation', ['tab' => 'albums', 'album_status' => 'pending']) }}" class="text-primary hover:underline text-xs">Gérer</a>
                                    </div>
                                @endforeach
                            </div>
                            @if($stats['pending_albums'] > 5)
                                <a href="{{ route('app.moderation', ['tab' => 'albums', 'album_status' => 'pending']) }}" class="text-primary hover:underline text-sm block mt-3 text-center">Voir tous</a>
                            @endif
                        @endif
                    </section>

                    <!-- Pending Artists -->
                    <section class="bg-surface-container rounded-xl p-6">
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <i data-lucide="user-check" class="w-5 h-5 text-primary"></i>
                                Artistes en attente
                            </span>
                            <span class="text-sm text-yellow-500">{{ $pendingArtists->count() }}</span>
                        </h2>
                        @if($pendingArtists->isEmpty())
                            <p class="text-on-surface-variant text-sm">Aucun profil artiste en attente.</p>
                        @else
                            <div class="space-y-3">
                                @foreach($pendingArtists->take(5) as $artist)
                                    <div class="flex items-center justify-between bg-surface-container-highest p-3 rounded-lg">
                                        <div>
                                            <p class="text-white font-medium text-sm">{{ $artist->nom_artiste }}</p>
                                            <p class="text-on-surface-variant text-xs">{{ $artist->pays ?? 'N/A' }}</p>
                                        </div>
                                        <a href="{{ route('app.moderation', ['tab' => 'artists']) }}" class="text-primary hover:underline text-xs">Gérer</a>
                                    </div>
                                @endforeach
                            </div>
                            @if($pendingArtists->count() > 5)
                                <a href="{{ route('app.moderation', ['tab' => 'artists']) }}" class="text-primary hover:underline text-sm block mt-3 text-center">Voir tous</a>
                            @endif
                        @endif
                    </section>
                </div>
            </div>
        @endif

        @if($activeTab == 'albums')
            <!-- Albums Tab -->
            <section class="bg-surface-container rounded-xl p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i data-lucide="disc" class="w-5 h-5 text-primary"></i>
                        Tous les Albums ({{ $allAlbums->count() }})
                    </h2>
                    
                    <!-- Filtres -->
                    <form action="{{ route('app.moderation') }}" method="GET" class="flex gap-2">
                        <input type="hidden" name="tab" value="albums">
                        @if($trackStatus)
                            <input type="hidden" name="track_status" value="{{ $trackStatus }}">
                        @endif
                        <select name="album_status" class="bg-surface-container-highest border border-outline-variant rounded-lg px-3 py-1.5 text-white text-sm focus:outline-none focus:border-primary">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ $albumStatus == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="approved" {{ $albumStatus == 'approved' ? 'selected' : '' }}>Approuvés</option>
                            <option value="rejected" {{ $albumStatus == 'rejected' ? 'selected' : '' }}>Rejetés</option>
                        </select>
                        <button type="submit" class="bg-primary text-on-primary-container font-bold px-3 py-1.5 rounded-lg hover:bg-primary-dim transition-all text-sm">
                            Filtrer
                        </button>
                    </form>
                </div>

                @if($allAlbums->isEmpty())
                    <div class="text-center py-8 text-on-surface-variant">
                        <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-2 opacity-20"></i>
                        <p>Aucun album trouvé.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($allAlbums as $album)
                            <div class="bg-surface-container-highest rounded-lg p-4 flex flex-col gap-4 border border-transparent hover:border-outline-variant transition-colors">
                                <div class="flex gap-4">
                                    <div class="relative flex-shrink-0">
                                        <img src="{{ $album->pochette ?? 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=300&q=80' }}" alt="{{ $album->titre }}" class="w-20 h-20 rounded-md object-cover shadow-lg">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-white font-bold truncate">{{ $album->titre }}</h3>
                                        <p class="text-on-surface-variant text-sm truncate">{{ $album->artist->nom_artiste }}</p>
                                        <p class="text-on-surface-variant text-xs mt-1">{{ $album->annee }} • {{ $album->genre }}</p>
                                        
                                        <!-- Status Badge -->
                                        <span class="inline-block mt-2 px-2 py-0.5 text-xs rounded-full 
                                            {{ $album->status == 'approved' ? 'bg-green-500/20 text-green-500' : '' }}
                                            {{ $album->status == 'pending' ? 'bg-yellow-500/20 text-yellow-500' : '' }}
                                            {{ $album->status == 'rejected' ? 'bg-red-500/20 text-red-500' : '' }}">
                                            {{ $album->status == 'approved' ? 'Approuvé' : '' }}
                                            {{ $album->status == 'pending' ? 'En attente' : '' }}
                                            {{ $album->status == 'rejected' ? 'Rejeté' : '' }}
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="flex gap-2 mt-auto">
                                    @if(auth()->user()->hasPermission('albums:update'))
                                        @if($album->status == 'pending')
                                            <form action="{{ route('app.moderation.albums.approve', $album->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="p-2 bg-primary/10 text-primary rounded-full hover:bg-primary/20 transition-all active:scale-95" title="Approuver">
                                                    <i data-lucide="check" class="w-5 h-5"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('app.moderation.albums.reject', $album->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="p-2 bg-surface-container border border-outline-variant text-white rounded-full hover:bg-surface-container-highest transition-all active:scale-95" title="Rejeter">
                                                    <i data-lucide="x" class="w-5 h-5"></i>
                                                </button>
                                            </form>
                                        @endif
                                        
                                        <a href="{{ route('app.moderation.albums.edit', $album->id) }}" class="p-2 bg-primary/10 text-primary rounded-full hover:bg-primary/20 transition-all active:scale-95" title="Modifier">
                                            <i data-lucide="edit-2" class="w-5 h-5"></i>
                                        </a>
                                    @endif
                                    
                                    @if(auth()->user()->hasPermission('albums:delete'))
                                        <form action="{{ route('app.moderation.albums.destroy', $album->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="p-2 bg-red-500/10 text-red-500 rounded-full hover:bg-red-500/20 transition-all active:scale-95" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet album ?')" title="Supprimer">
                                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex justify-between items-center mt-6">
                        <div class="text-white/50 text-sm">
                            Affichage de {{ $allAlbums->firstItem() }} à {{ $allAlbums->lastItem() }} sur {{ $allAlbums->total() }}
                        </div>
                        <div class="flex gap-2">
                            @if ($allAlbums->onFirstPage())
                                <span class="px-4 py-2 bg-surface-container text-white/30 rounded-lg cursor-not-allowed text-sm">Précédent</span>
                            @else
                                <a href="{{ $allAlbums->previousPageUrl() }}" class="px-4 py-2 bg-surface-container-highest text-white rounded-lg hover:bg-primary hover:text-on-primary transition-colors text-sm">Précédent</a>
                            @endif

                            @if ($allAlbums->hasMorePages())
                                <a href="{{ $allAlbums->nextPageUrl() }}" class="px-4 py-2 bg-surface-container-highest text-white rounded-lg hover:bg-primary hover:text-on-primary transition-colors text-sm">Suivant</a>
                            @else
                                <span class="px-4 py-2 bg-surface-container text-white/30 rounded-lg cursor-not-allowed text-sm">Suivant</span>
                            @endif
                        </div>
                    </div>
                @endif
            </section>
        @endif

        @if($activeTab == 'tracks')
            <!-- Tracks Tab -->
            <section class="bg-surface-container rounded-xl p-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                        <i data-lucide="music" class="w-5 h-5 text-primary"></i>
                        Tous les Morceaux ({{ $allTracks->count() }})
                    </h2>
                    
                    <!-- Filtres -->
                    <form action="{{ route('app.moderation') }}" method="GET" class="flex gap-2">
                        <input type="hidden" name="tab" value="tracks">
                        @if($albumStatus)
                            <input type="hidden" name="album_status" value="{{ $albumStatus }}">
                        @endif
                        <select name="track_status" class="bg-surface-container-highest border border-outline-variant rounded-lg px-3 py-1.5 text-white text-sm focus:outline-none focus:border-primary">
                            <option value="">Tous les statuts</option>
                            <option value="pending" {{ $trackStatus == 'pending' ? 'selected' : '' }}>En attente</option>
                            <option value="approved" {{ $trackStatus == 'approved' ? 'selected' : '' }}>Approuvés</option>
                            <option value="rejected" {{ $trackStatus == 'rejected' ? 'selected' : '' }}>Rejetés</option>
                        </select>
                        <button type="submit" class="bg-primary text-on-primary-container font-bold px-3 py-1.5 rounded-lg hover:bg-primary-dim transition-all text-sm">
                            Filtrer
                        </button>
                    </form>
                </div>

                @if($allTracks->isEmpty())
                    <div class="text-center py-8 text-on-surface-variant">
                        <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-2 opacity-20"></i>
                        <p>Aucun morceau trouvé.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-on-surface-variant">
                            <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                                <tr>
                                    <th class="px-4 py-3">Titre</th>
                                    <th class="px-4 py-3">Album / Artiste</th>
                                    <th class="px-4 py-3">Durée</th>
                                    <th class="px-4 py-3">Statut</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($allTracks as $track)
                                    <tr class="border-b border-outline-variant/50 hover:bg-surface-container-highest transition-colors">
                                        <td class="px-4 py-4 text-white font-medium">{{ $track->titre }}</td>
                                        <td class="px-4 py-4">
                                            @if($track->album)
                                                <p class="text-white">{{ $track->album->titre }}</p>
                                                <p class="text-xs">{{ $track->album->artist->nom_artiste }}</p>
                                            @else
                                                <span class="text-xs italic">Sans album</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4">{{ floor($track->duree / 60) }}:{{ str_pad($track->duree % 60, 2, '0', STR_PAD_LEFT) }}</td>
                                        <td class="px-4 py-4">
                                            <span class="inline-block px-2 py-0.5 text-xs rounded-full 
                                                {{ $track->status == 'approved' ? 'bg-green-500/20 text-green-500' : '' }}
                                                {{ $track->status == 'pending' ? 'bg-yellow-500/20 text-yellow-500' : '' }}
                                                {{ $track->status == 'rejected' ? 'bg-red-500/20 text-red-500' : '' }}">
                                                {{ $track->status == 'approved' ? 'Approuvé' : '' }}
                                                {{ $track->status == 'pending' ? 'En attente' : '' }}
                                                {{ $track->status == 'rejected' ? 'Rejeté' : '' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                @if(auth()->user()->hasPermission('tracks:update'))
                                                    @if($track->status == 'pending')
                                                        <form action="{{ route('app.moderation.tracks.approve', $track->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="p-1.5 bg-primary/10 text-primary rounded-full hover:bg-primary/20 transition-all active:scale-95" title="Approuver">
                                                                <i data-lucide="check" class="w-4 h-4"></i>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('app.moderation.tracks.reject', $track->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="p-1.5 bg-surface-container border border-outline-variant text-white rounded-full hover:bg-surface-container-highest transition-all active:scale-95" title="Rejeter">
                                                                <i data-lucide="x" class="w-4 h-4"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    <a href="{{ route('app.moderation.tracks.edit', $track->id) }}" class="p-1.5 bg-primary/10 text-primary rounded-full hover:bg-primary/20 transition-all active:scale-95" title="Modifier">
                                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                                    </a>
                                                @endif
                                                
                                                @if(auth()->user()->hasPermission('tracks:delete'))
                                                    <form action="{{ route('app.moderation.tracks.destroy', $track->id) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" class="p-1.5 bg-red-500/10 text-red-500 rounded-full hover:bg-red-500/20 transition-all active:scale-95" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce morceau ?')" title="Supprimer">
                                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="flex justify-between items-center mt-6">
                        <div class="text-white/50 text-sm">
                            Affichage de {{ $allTracks->firstItem() }} à {{ $allTracks->lastItem() }} sur {{ $allTracks->total() }}
                        </div>
                        <div class="flex gap-2">
                            @if ($allTracks->onFirstPage())
                                <span class="px-4 py-2 bg-surface-container text-white/30 rounded-lg cursor-not-allowed text-sm">Précédent</span>
                            @else
                                <a href="{{ $allTracks->previousPageUrl() }}" class="px-4 py-2 bg-surface-container-highest text-white rounded-lg hover:bg-primary hover:text-on-primary transition-colors text-sm">Précédent</a>
                            @endif

                            @if ($allTracks->hasMorePages())
                                <a href="{{ $allTracks->nextPageUrl() }}" class="px-4 py-2 bg-surface-container-highest text-white rounded-lg hover:bg-primary hover:text-on-primary transition-colors text-sm">Suivant</a>
                            @else
                                <span class="px-4 py-2 bg-surface-container text-white/30 rounded-lg cursor-not-allowed text-sm">Suivant</span>
                            @endif
                        </div>
                    </div>
                @endif
            </section>
        @endif

        @if($activeTab == 'artists')
            <!-- Artists Tab -->
            <section class="bg-surface-container rounded-xl p-6">
                <!-- List of certified artists and pending requests -->
                <div class="space-y-8">
                    <!-- Pending Artists -->
                    <div>
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                            <i data-lucide="user-check" class="w-5 h-5 text-primary"></i>
                            Demandes de Certification ({{ $pendingArtists->count() }})
                        </h2>

                        @if($pendingArtists->isEmpty())
                            <p class="text-on-surface-variant text-sm">Aucune demande en attente.</p>
                        @else
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($pendingArtists as $artist)
                                    <div class="bg-surface-container-highest rounded-lg p-4 flex flex-col gap-4 border border-transparent hover:border-outline-variant transition-colors">
                                        <div>
                                            <h3 class="text-white font-bold">{{ $artist->nom_artiste }}</h3>
                                            <p class="text-on-surface-variant text-sm">{{ $artist->pays ?? 'Pays non spécifié' }}</p>
                                            <p class="text-on-surface-variant text-xs mt-2 line-clamp-2">{{ $artist->biographie ?? 'Pas de biographie' }}</p>
                                        </div>
                                        
                                        <div class="flex gap-2 mt-auto">
                                            @if(auth()->user()->hasPermission('artists:update'))
                                                <form action="{{ route('app.moderation.artists.approve', $artist->id) }}" method="POST" class="flex-1">
                                                    @csrf
                                                    <button type="submit" class="w-full bg-primary text-on-primary-container font-bold px-3 py-2 rounded-full hover:bg-primary-dim transition-all active:scale-95 text-sm">
                                                        Certifier
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('app.artist', $artist->id) }}" class="flex-1 bg-surface-container border border-outline-variant text-white font-bold px-3 py-2 rounded-full hover:bg-surface-container-highest transition-all active:scale-95 text-sm text-center">
                                                Détails
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Certified Artists -->
                    <div>
                        <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                            <i data-lucide="users" class="w-5 h-5 text-primary"></i>
                            Artistes Certifiés ({{ $allArtists->count() }})
                        </h2>

                        @if($allArtists->isEmpty())
                            <p class="text-on-surface-variant text-sm">Aucun artiste certifié.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm text-on-surface-variant">
                                    <thead class="text-xs uppercase text-on-surface-variant border-b border-outline-variant">
                                        <tr>
                                            <th class="px-4 py-3">Nom</th>
                                            <th class="px-4 py-3">Pays</th>
                                            <th class="px-4 py-3 text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($allArtists as $artist)
                                            <tr class="border-b border-outline-variant/50 hover:bg-surface-container-highest transition-colors">
                                                <td class="px-4 py-4 text-white font-medium">
                                                    <a href="{{ route('app.artist', $artist->id) }}" class="hover:text-primary transition-colors">
                                                        {{ $artist->nom_artiste }}
                                                    </a>
                                                </td>
                                                <td class="px-4 py-4">{{ $artist->pays ?? 'N/A' }}</td>
                                                <td class="px-4 py-4 text-right">
                                                    <div class="flex justify-end gap-2">
                                                        @if(auth()->user()->hasPermission('artists:update'))
                                                            <a href="{{ route('app.moderation.artists.edit', $artist->id) }}" class="p-1.5 bg-primary/10 text-primary rounded-full hover:bg-primary/20 transition-all active:scale-95" title="Modifier">
                                                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                                                            </a>
                                                        @endif
                                                        @if(auth()->user()->hasPermission('artists:delete'))
                                                            <form action="{{ route('app.moderation.artists.destroy', $artist->id) }}" method="POST">
                                                                @csrf
                                                                <button type="submit" class="p-1.5 bg-red-500/10 text-red-500 rounded-full hover:bg-red-500/20 transition-all active:scale-95" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet artiste ?')" title="Supprimer">
                                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        @if($activeTab == 'genres')
            <!-- Genres Tab -->
            <section class="bg-surface-container rounded-xl p-6">
                <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                    <i data-lucide="tags" class="w-5 h-5 text-primary"></i>
                    Genres Musicaux ({{ $allGenres->count() }})
                </h2>

                @if($allGenres->isEmpty())
                    <p class="text-on-surface-variant text-sm">Aucun genre créé.</p>
                @else
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        @foreach($allGenres as $genre)
                            <div class="relative rounded-xl overflow-hidden group border border-transparent hover:border-outline-variant transition-colors" style="background-color: {{ $genre->color ?? '#5B21B6' }}; height: 120px;">
                                <div class="absolute inset-0 bg-gradient-to-br from-black/10 to-black/60"></div>
                                
                                @if($genre->image)
                                    <img src="{{ $genre->image }}" alt="{{ $genre->nom }}" class="absolute right-0 bottom-0 w-20 h-20 object-cover transform rotate-12 translate-x-4 translate-y-2 group-hover:scale-110 transition-transform duration-300">
                                @endif
                                
                                <div class="absolute inset-0 p-4 flex flex-col justify-between">
                                    <h3 class="text-white font-bold text-lg">{{ $genre->nom }}</h3>
                                    
                                    <div class="flex justify-between items-center mt-auto">
                                        <span class="text-xs text-white/70">{{ $genre->color ?? '#5B21B6' }}</span>
                                        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            @if(auth()->user()->hasPermission('genres:update'))
                                                <a href="{{ route('app.moderation.genres.edit', $genre->id) }}" class="p-1.5 bg-white/20 text-white rounded-full hover:bg-white/30 transition-all active:scale-95" title="Modifier">
                                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                                </a>
                                            @endif
                                            @if(auth()->user()->hasPermission('genres:delete'))
                                                <form action="{{ route('app.moderation.genres.destroy', $genre->id) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="p-1.5 bg-red-500/20 text-red-500 rounded-full hover:bg-red-500/30 transition-all active:scale-95" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce genre ?')" title="Supprimer">
                                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        @if($activeTab == 'users')
            <!-- Users Tab -->
            
            <!-- Ajouter un Modérateur Form -->
            <div class="bg-surface-container rounded-xl p-6 mb-6">
                <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5 text-primary"></i>
                    Créer un compte Modérateur
                </h2>
                <form action="{{ route('app.moderation.users.store-moderator') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-on-surface-variant mb-1">Nom</label>
                        <input type="text" name="name" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-on-surface-variant mb-1">Email</label>
                        <input type="email" name="email" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-on-surface-variant mb-1">Mot de passe</label>
                        <input type="password" name="password" required class="w-full bg-surface-container-highest border border-outline-variant rounded-lg px-4 py-2 text-white focus:outline-none focus:border-primary transition-colors">
                    </div>
                    <div>
                        <button type="submit" class="w-full bg-primary text-on-primary-container font-bold px-4 py-2 rounded-lg hover:bg-primary-dim transition-all active:scale-95 flex items-center justify-center gap-2">
                            <i data-lucide="plus" class="w-5 h-5"></i>
                            Créer
                        </button>
                    </div>
                    <div class="md:col-span-4 mt-2">
                        <label class="block text-sm font-medium text-on-surface-variant mb-2">Privilèges de modération :</label>
                        <div class="space-y-4">
                            <!-- Albums -->
                            <div class="flex items-center gap-4">
                                <span class="text-white font-medium w-24">Albums:</span>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="albums:read" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Lire</span>
                                </label>

                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="albums:update" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Modifier/Valider</span>
                                </label>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="albums:delete" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Supprimer</span>
                                </label>
                            </div>
                            <!-- Morceaux -->
                            <div class="flex items-center gap-4">
                                <span class="text-white font-medium w-24">Morceaux:</span>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="tracks:read" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Lire</span>
                                </label>

                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="tracks:update" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Modifier/Valider</span>
                                </label>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="tracks:delete" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Supprimer</span>
                                </label>
                            </div>
                            <!-- Artistes -->
                            <div class="flex items-center gap-4">
                                <span class="text-white font-medium w-24">Artistes:</span>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="artists:read" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Lire</span>
                                </label>

                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="artists:update" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Modifier/Valider</span>
                                </label>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="artists:delete" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Supprimer</span>
                                </label>
                            </div>
                            <!-- Genres -->
                            <div class="flex items-center gap-4">
                                <span class="text-white font-medium w-24">Genres:</span>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="genres:read" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Lire</span>
                                </label>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="genres:create" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Créer</span>
                                </label>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="genres:update" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Modifier/Valider</span>
                                </label>
                                <label class="flex items-center gap-2 text-white cursor-pointer">
                                    <input type="checkbox" name="permissions[]" value="genres:delete" class="rounded border-outline-variant text-primary focus:ring-primary bg-surface-container-highest">
                                    <span class="text-sm">Supprimer</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <section class="bg-surface-container rounded-xl p-6">
                <h2 class="text-xl font-semibold text-white mb-4 flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5 text-primary"></i>
                    Gestion des Utilisateurs ({{ $allUsers->total() }})
                </h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-on-surface-variant">
                        <thead class="text-xs uppercase bg-surface-container-highest text-on-surface-variant">
                            <tr>
                                <th class="px-6 py-3">Nom</th>
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Rôle</th>
                                <th class="px-6 py-3">Date d'inscription</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($allUsers as $user)
                                <tr class="border-b border-outline-variant hover:bg-surface-container-high transition-colors">
                                    <td class="px-6 py-4 font-medium text-white">{{ $user->name }}</td>
                                    <td class="px-6 py-4">{{ $user->email }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $user->role === 'admin' ? 'bg-primary/20 text-primary' : ($user->role === 'moderator' ? 'bg-violet-500/20 text-violet-300' : 'bg-surface-container-highest text-on-surface-variant') }}">
                                            {{ $user->role }}
                                        </span>
                                        @if($user->role === 'moderator' && $user->permissions)
                                            <div class="text-xs text-on-surface-variant mt-1 flex flex-wrap gap-1">
                                                @foreach($user->permissions as $perm)
                                                    <span class="bg-surface-container-highest px-1.5 py-0.5 rounded">{{ $perm }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ $user->created_at->format('d/m/Y') }}</td>
                                    <td class="px-6 py-4 text-right flex justify-end gap-2">
                                        @if($user->id !== auth()->user()->id)
                                            <form action="{{ route('app.moderation.users.toggle-role', $user->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="p-1.5 bg-primary/10 text-primary rounded-full hover:bg-primary/20 transition-all active:scale-95" title="{{ $user->role === 'admin' ? 'Passer en utilisateur' : 'Passer en admin' }}">
                                                    <i data-lucide="{{ $user->role === 'admin' ? 'user-minus' : 'user-plus' }}" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('app.moderation.users.destroy', $user->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="p-1.5 bg-red-500/10 text-red-500 rounded-full hover:bg-red-500/20 transition-all active:scale-95" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')" title="Supprimer">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-on-surface-variant italic">Vous</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $allUsers->links() }}
                </div>
            </section>
        @endif
    </div>
</div>
@endsection
