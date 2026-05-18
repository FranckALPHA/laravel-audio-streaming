<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Playlist;
use App\Models\Artist;
use App\Models\Album;
use App\Models\Track;
use App\Models\Abonnement;
use App\Models\Streaming;

class AppController extends Controller
{
    public function home()
    {
        $albums = Album::where('status', 'approved')->latest()->limit(10)->get();
        $tracks = Track::where('status', 'approved')->with('album.artist')->latest()->limit(10)->get();
        $artists = Artist::where('status', 'certified')->limit(10)->get();
        
        // On utilise les albums pour les accès rapides si dispo, sinon playlists
        $quick_access = Album::where('status', 'approved')->inRandomOrder()->limit(6)->get();
        if ($quick_access->isEmpty()) {
            $quick_access = Playlist::inRandomOrder()->limit(6)->get();
        }

        return view('spa.home', compact('albums', 'tracks', 'artists', 'quick_access'));
    }

    public function artists()
    {
        $artists = Artist::all();

        return view('spa.artists', compact('artists'));
    }

    public function search(Request $request)
    {
        $q = $request->input('q', '');

        if ($q) {
            // Mode recherche : filtrer artistes, albums et tracks
            $artists = Artist::where('nom_artiste', 'LIKE', "%{$q}%")
                             ->orWhere('pays', 'LIKE', "%{$q}%")
                             ->limit(12)->get();

            $albums = Album::with('artist')
                           ->where('titre', 'LIKE', "%{$q}%")
                           ->orWhere('genre', 'LIKE', "%{$q}%")
                           ->limit(10)->get();

            $tracks = Track::with('album.artist')
                           ->where('titre', 'LIKE', "%{$q}%")
                           ->orWhere('genre', 'LIKE', "%{$q}%")
                           ->limit(10)->get();

            $playlists = Playlist::where('nom', 'LIKE', "%{$q}%")->limit(8)->get();

            $genres = collect();
        } else {
            // Mode browse : afficher les genres et suggestions aléatoires
            $artists   = Artist::inRandomOrder()->limit(12)->get();
            $albums    = Album::with('artist')->inRandomOrder()->limit(8)->get();
            $playlists = Playlist::inRandomOrder()->limit(8)->get();
            $tracks    = collect();
            $genres    = \App\Models\Genre::all();
        }

        return view('spa.search', compact('artists', 'albums', 'playlists', 'tracks', 'genres', 'q'));
    }

    public function albums()
    {
        $albums = Album::with('artist')->get();

        return view('spa.albums', compact('albums'));
    }

    public function album($id)
    {
        $album  = Album::with('artist', 'tracks')->findOrFail($id);
        $tracks = $album->tracks;

        return view('spa.album', compact('album', 'tracks'));
    }

    public function artist($id)
    {
        $artist = Artist::with('albums.tracks')->findOrFail($id);

        // Les 5 pistes les plus écoutées, toutes albums confondus
        $popular_tracks = $artist->albums
            ->flatMap(fn($album) => $album->tracks->map(fn($track) => $track->setAttribute('album', $album)))
            ->sortByDesc('nb_ecoutes')
            ->take(5)
            ->values();

        return view('spa.artist', compact('artist', 'popular_tracks'));
    }

    public function playlists()
    {
        $playlists = Playlist::withCount(['tracks', 'likedByUsers'])
                             ->where(function($q) {
                                 $q->where('est_publique', true)
                                   ->orWhere('user_id', auth()->id());
                             })
                             ->get();

        $likedPlaylistIds = auth()->user()->likedPlaylists()->pluck('playlists.id')->all();

        return view('spa.playlists', compact('playlists', 'likedPlaylistIds'));
    }

    public function storePlaylist(Request $request)
    {
        $data = $request->validate([
            'nom'         => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'est_publique'=> ['nullable', 'boolean'],
        ]);

        $playlist = Playlist::create([
            'user_id'      => auth()->id(),
            'nom'          => $data['nom'],
            'description'  => $data['description'] ?? null,
            'est_publique' => (bool)($data['est_publique'] ?? false),
            'date_creation'=> now(),
        ]);

        return redirect()->route('app.playlist', $playlist->id)
                         ->with('success', 'Playlist créée avec succès.');
    }

    public function playlist($id)
    {
        $playlist = Playlist::with(['user'])
            ->withCount('likedByUsers')
            ->findOrFail($id);
        $this->authorize('view', $playlist);

        $tracks = $playlist->tracks()
            ->with('album.artist')
            ->withCount('likedByUsers')
            ->get();

        $likedPlaylistIds = auth()->user()
            ->likedPlaylists()
            ->where('playlists.id', $playlist->id)
            ->pluck('playlists.id')
            ->all();

        $likedTrackIds = auth()->user()
            ->likedTracks()
            ->whereIn('tracks.id', $tracks->pluck('id'))
            ->pluck('tracks.id')
            ->all();

        return view('spa.playlist', compact('playlist', 'tracks', 'likedPlaylistIds', 'likedTrackIds'));
    }

    public function tracks()
    {
        $tracks = Track::with('album.artist')
            ->withCount('likedByUsers')
            ->orderBy('titre')
            ->get();

        $likedTrackIds = auth()->user()->likedTracks()->pluck('tracks.id')->all();

        return view('spa.tracks', compact('tracks', 'likedTrackIds'));
    }

    public function likedSongs()
    {
        $tracks = auth()->user()
            ->likedTracks()
            ->with('album.artist')
            ->withCount('likedByUsers')
            ->orderBy('titre')
            ->get();

        $likedTrackIds = $tracks->pluck('id')->all();

        return view('spa.liked-songs', compact('tracks', 'likedTrackIds'));
    }

    public function abonnements()
    {
        $abonnements = Abonnement::where('user_id', auth()->id())
                                 ->orderByDesc('date_debut')
                                 ->get();

        return view('spa.abonnements', compact('abonnements'));
    }

    public function streamings()
    {
        $streamings = Streaming::with('track.album.artist')
                               ->where('user_id', auth()->id())
                               ->orderByDesc('started_at')
                               ->limit(100)
                               ->get();

        return view('spa.streamings', compact('streamings'));
    }

    public function togglePlaylistLike($id)
    {
        $playlist = Playlist::findOrFail($id);
        $this->authorize('view', $playlist);
        auth()->user()->likedPlaylists()->toggle($playlist->id);

        return back();
    }

    public function toggleTrackLike($id)
    {
        $track = Track::findOrFail($id);
        auth()->user()->likedTracks()->toggle($track->id);

        return back();
    }

    public function addTrackToPlaylist(Request $request, $id)
    {
        $playlist = Playlist::findOrFail($id);
        $this->authorize('update', $playlist);

        $data = $request->validate([
            'track_id' => ['required', 'exists:tracks,id'],
        ]);

        $playlist->tracks()->syncWithoutDetaching([$data['track_id']]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Titre ajouté à la playlist.',
            ]);
        }

        return back()->with('success', 'Titre ajouté à la playlist.');
    }

    public function submitAlbum()
    {
        $userArtist = \App\Models\Artist::where('user_id', auth()->id())->first();
        
        if (auth()->user()->role === 'admin') {
            $artists = \App\Models\Artist::all();
        } else {
            if (!$userArtist) {
                return redirect()->route('app.artist.create')->with('info', 'Vous devez créer un profil artiste avant de soumettre un album.');
            }
            if ($userArtist->status !== 'certified') {
                return redirect()->route('app.home')->with('info', 'Votre profil artiste est en attente de certification.');
            }
            $artists = collect([$userArtist]);
        }
        
        $genres = \App\Models\Genre::all();
        return view('spa.submit-album', compact('artists', 'genres'));
    }

    public function storeAlbum(Request $request)
    {
        $data = $request->validate([
            'artist_id' => ['required', 'exists:artists,id'],
            'titre' => ['required', 'string', 'max:255'],
            'annee' => ['required', 'integer'],
            'pochette' => ['nullable', 'image', 'max:2048'],
            'genre' => ['nullable', 'string', 'exists:genres,nom'],
            'tracks' => ['required', 'array', 'min:1'],
            'tracks.*.titre' => ['required', 'string', 'max:255'],
            'tracks.*.duree' => ['required', 'integer', 'min:1'],
            'tracks.*.genre' => ['nullable', 'string', 'exists:genres,nom'],
            'tracks.*.fichier' => ['required', 'file', 'mimes:mp3,wav,ogg', 'max:10240'],
        ]);

        $tracksData = $data['tracks'];
        unset($data['tracks']);

        $album = \Illuminate\Support\Facades\DB::transaction(function () use ($data, $tracksData, $request) {
            if ($request->hasFile('pochette')) {
                $pochettePath = $request->file('pochette')->store('pochettes', 'public');
                $data['pochette'] = '/storage/' . $pochettePath;
            }

            $album = Album::create($data);

            foreach ($tracksData as $index => $trackData) {
                $file = $request->file("tracks.{$index}.fichier");
                $filePath = $file->store('tracks', 'public');
                
                $album->tracks()->create([
                    'titre' => $trackData['titre'],
                    'duree' => $trackData['duree'],
                    'genre' => $trackData['genre'] ?? null,
                    'url_fichier' => '/storage/' . $filePath,
                ]);
            }

            return $album;
        });

        return redirect()->route('app.home')->with('success', 'Album soumis avec succès pour validation.');
    }

    public function storeArtist(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $data = $request->validate([
            'nom_artiste' => ['required', 'string', 'max:255', 'unique:artists,nom_artiste'],
            'biographie' => ['nullable', 'string'],
            'pays' => ['nullable', 'string', 'max:255'],
        ]);

        $data['status'] = 'certified';

        Artist::create($data);

        return back()->with('success', 'Artiste créé avec succès.');
    }

    public function storeGenre(Request $request)
    {
        if (!auth()->user()->hasPermission('genres:create')) {
            abort(403, 'Accès non autorisé.');
        }

        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:genres,nom'],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'color' => ['nullable', 'string', 'max:7'],
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('genres', 'public');
            $data['image'] = '/storage/' . $path;
        }

        unset($data['image_file']);

        \App\Models\Genre::create($data);

        return back()->with('success', 'Genre musical créé avec succès.');
    }

    public function destroyGenre($id)
    {
        if (!auth()->user()->hasPermission('genres:delete')) abort(403);

        $genre = \App\Models\Genre::findOrFail($id);
        $genre->delete();

        return back()->with('success', 'Genre musical supprimé avec succès.');
    }

    public function destroyArtist($id)
    {
        if (!auth()->user()->hasPermission('artists:delete')) abort(403);

        $artist = \App\Models\Artist::findOrFail($id);
        $artist->delete();

        return back()->with('success', 'Artiste supprimé avec succès.');
    }

    public function createArtistProfile()
    {
        $existing = \App\Models\Artist::where('user_id', auth()->id())->first();
        if ($existing) {
            return redirect()->route('app.home')->with('info', 'Vous avez déjà un profil artiste.');
        }
        return view('spa.create-artist-profile');
    }

    public function storeArtistProfile(Request $request)
    {
        $existing = \App\Models\Artist::where('user_id', auth()->id())->first();
        if ($existing) {
            return redirect()->route('app.home')->with('info', 'Vous avez déjà un profil artiste.');
        }

        $data = $request->validate([
            'nom_artiste' => ['required', 'string', 'max:255', 'unique:artists,nom_artiste'],
            'biographie' => ['nullable', 'string'],
            'pays' => ['nullable', 'string', 'max:255'],
        ]);

        $artist = new \App\Models\Artist();
        $artist->nom_artiste = $data['nom_artiste'];
        $artist->biographie = $data['biographie'] ?? null;
        $artist->pays = $data['pays'] ?? null;
        $artist->user_id = auth()->id();
        $artist->status = 'pending';
        $artist->save();

        return redirect()->route('app.home')->with('success', 'Votre profil artiste a été créé et est en attente de certification.');
    }

    public function showArtist($id)
    {
        $artist = \App\Models\Artist::findOrFail($id);
        $albums = Album::where('artist_id', $artist->id)->get();
        $tracks = Track::whereIn('album_id', $albums->pluck('id'))->get();
        
        return view('spa.artist-detail', compact('artist', 'albums', 'tracks'));
    }

    public function approveArtist($id)
    {
        if (!auth()->user()->hasPermission('artists:update')) abort(403);

        $artist = \App\Models\Artist::findOrFail($id);
        $artist->status = 'certified';
        $artist->save();

        return back()->with('success', 'Profil artiste certifié avec succès.');
    }

    public function moderation(Request $request)
    {
        $user = auth()->user();
        if ($user->role !== 'admin' && $user->role !== 'moderator') {
            abort(403, 'Accès réservé aux administrateurs et modérateurs.');
        }

        if ($user->role === 'moderator' && (empty($user->permissions) || !is_array($user->permissions))) {
            abort(403, 'Vous n\'avez aucun privilège de modération.');
        }

        $activeTab = $request->query('tab', 'dashboard');

        if ($activeTab === 'users' && $user->role !== 'admin') {
            abort(403, 'Seuls les administrateurs peuvent gérer les utilisateurs.');
        }

        if ($activeTab !== 'dashboard' && $activeTab !== 'users' && $user->role === 'moderator') {
            if (!auth()->user()->hasPermission($activeTab . ':read')) {
                abort(403, 'Vous n\'avez pas la permission d\'accéder à cet onglet.');
            }
        }

        $albumStatus = $request->query('album_status');
        $trackStatus = $request->query('track_status');

        $albumsQuery = Album::with('artist');
        if ($albumStatus) {
            $albumsQuery->where('status', $albumStatus);
        }
        $allAlbums = $albumsQuery->paginate(12, ['*'], 'albums_page')->withQueryString();

        $tracksQuery = Track::with('album.artist');
        if ($trackStatus) {
            $tracksQuery->where('status', $trackStatus);
        }
        $allTracks = $tracksQuery->paginate(20, ['*'], 'tracks_page')->withQueryString();

        $pendingArtists = \App\Models\Artist::where('status', 'pending')->get();
        $allArtists = \App\Models\Artist::where('status', 'certified')->get();
        $allGenres = \App\Models\Genre::all();
        $allUsers = \App\Models\User::paginate(20, ['*'], 'users_page')->withQueryString();
        
        // Stats
        $stats = [
            'total_albums' => Album::count(),
            'pending_albums' => Album::where('status', 'pending')->count(),
            'total_tracks' => Track::count(),
            'pending_tracks' => Track::where('status', 'pending')->count(),
            'pending_artists' => \App\Models\Artist::where('status', 'pending')->count(),
            'total_genres' => \App\Models\Genre::count(),
            'total_users' => \App\Models\User::count(),
        ];
        
        $activeTab = $request->query('tab', 'dashboard');
        
        return view('spa.moderation', compact('allAlbums', 'allTracks', 'pendingArtists', 'allArtists', 'allGenres', 'allUsers', 'albumStatus', 'trackStatus', 'stats', 'activeTab'));
    }

    public function approveAlbum($id)
    {
        if (!auth()->user()->hasPermission('albums:update')) abort(403);
        $album = Album::findOrFail($id);
        $album->update(['status' => 'approved']);
        $album->tracks()->where('status', 'pending')->update(['status' => 'approved']);
        return back()->with('success', 'Album approuvé !');
    }

    public function rejectAlbum($id)
    {
        if (!auth()->user()->hasPermission('albums:update')) abort(403);
        $album = Album::findOrFail($id);
        $album->update(['status' => 'rejected']);
        $album->tracks()->where('status', 'pending')->update(['status' => 'rejected']);
        return back()->with('success', 'Album rejeté !');
    }

    public function approveTrack($id)
    {
        if (!auth()->user()->hasPermission('tracks:update')) abort(403);
        Track::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Morceau approuvé !');
    }

    public function rejectTrack($id)
    {
        if (!auth()->user()->hasPermission('tracks:update')) abort(403);
        Track::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Morceau rejeté !');
    }

    public function destroyAlbum($id)
    {
        if (!auth()->user()->hasPermission('albums:delete')) abort(403);
        $album = Album::findOrFail($id);
        $album->tracks()->delete();
        $album->delete();
        return back()->with('success', 'Album supprimé avec succès.');
    }

    public function destroyTrack($id)
    {
        if (!auth()->user()->hasPermission('tracks:delete')) abort(403);
        Track::findOrFail($id)->delete();
        return back()->with('success', 'Morceau supprimé avec succès.');
    }

    public function editAlbum($id)
    {
        if (!auth()->user()->hasPermission('albums:update')) abort(403);
        $album = Album::findOrFail($id);
        return view('spa.edit_album', compact('album'));
    }

    public function editTrack($id)
    {
        if (!auth()->user()->hasPermission('tracks:update')) abort(403);
        $track = Track::findOrFail($id);
        $albums = Album::all();
        return view('spa.edit_track', compact('track', 'albums'));
    }

    public function editArtist($id)
    {
        if (!auth()->user()->hasPermission('artists:update')) abort(403);
        $artist = \App\Models\Artist::findOrFail($id);
        return view('spa.edit_artist', compact('artist'));
    }

    public function editGenre($id)
    {
        if (!auth()->user()->hasPermission('genres:update')) abort(403);
        $genre = \App\Models\Genre::findOrFail($id);
        return view('spa.edit_genre', compact('genre'));
    }

    public function updateGenre(Request $request, $id)
    {
        if (!auth()->user()->hasPermission('genres:update')) abort(403);
        $genre = \App\Models\Genre::findOrFail($id);
        
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255', 'unique:genres,nom,' . $id],
            'image' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'max:2048'],
            'color' => ['nullable', 'string', 'max:7'],
        ]);

        if ($request->hasFile('image_file')) {
            $path = $request->file('image_file')->store('genres', 'public');
            $data['image'] = '/storage/' . $path;
        }

        unset($data['image_file']);

        $genre->update($data);

        return redirect()->route('app.moderation', ['tab' => 'genres'])->with('success', 'Genre mis à jour avec succès.');
    }

    public function updateArtist(Request $request, $id)
    {
        if (!auth()->user()->hasPermission('artists:update')) abort(403);
        $artist = \App\Models\Artist::findOrFail($id);
        
        $data = $request->validate([
            'nom_artiste' => ['required', 'string', 'max:255'],
            'pays' => ['nullable', 'string', 'max:255'],
            'biographie' => ['nullable', 'string'],
        ]);

        $artist->update($data);

        return redirect()->route('app.moderation', ['tab' => 'artists'])->with('success', 'Artiste mis à jour avec succès.');
    }

    public function updateAlbum(Request $request, $id)
    {
        if (!auth()->user()->hasPermission('albums:update')) abort(403);
        $album = Album::findOrFail($id);
        
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'annee' => ['required', 'integer', 'min:1900', 'max:' . date('Y')],
            'genre' => ['required', 'string', 'max:255'],
        ]);

        $album->update($data);

        return redirect()->route('app.moderation', ['tab' => 'albums'])->with('success', 'Album mis à jour avec succès.');
    }

    public function updateTrack(Request $request, $id)
    {
        if (!auth()->user()->hasPermission('tracks:update')) abort(403);
        $track = Track::findOrFail($id);
        
        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'duree' => ['required', 'string', 'max:10'],
        ]);

        $track->update($data);

        return redirect()->route('app.moderation', ['tab' => 'tracks'])->with('success', 'Morceau mis à jour avec succès.');
    }

    public function storeModerator(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'permissions' => ['nullable', 'array'],
        ]);

        \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => 'moderator',
            'permissions' => $data['permissions'] ?? [],
        ]);

        return back()->with('success', 'Compte Modérateur créé avec succès.');
    }

    public function toggleUserRole($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $user = \App\Models\User::findOrFail($id);
        
        if ($user->id === auth()->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return back()->with('success', 'Rôle de l\'utilisateur mis à jour.');
    }

    public function destroyUser($id)
    {
        if (auth()->user()->role !== 'admin') abort(403);
        $user = \App\Models\User::findOrFail($id);
        
        if ($user->id === auth()->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas vous supprimer vous-même.');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé avec succès.');
    }
}
