<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Playlist::with('tracks')
            ->withCount('likedByUsers')
            ->orderBy('id', 'desc');

        if (auth()->user()->role !== 'admin') {
            $query->where(function ($q) {
                $q->where('est_publique', true)
                  ->orWhere('user_id', auth()->id());
            });
        }

        $playlists = $query->paginate(20);

        $likedPlaylistIds = auth()->user()
            ->likedPlaylists()
            ->whereIn('playlists.id', $playlists->getCollection()->pluck('id'))
            ->pluck('playlists.id')
            ->all();

        $playlists->getCollection()->transform(function (Playlist $playlist) use ($likedPlaylistIds) {
            $playlist->setAttribute('likes_count', $playlist->liked_by_users_count);
            $playlist->setAttribute('liked_by_user', in_array($playlist->id, $likedPlaylistIds, true));
            unset($playlist->liked_by_users_count);

            return $playlist;
        });

        return response()->json($playlists);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'est_publique' => ['nullable', 'boolean'],
            'date_creation' => ['nullable', 'date'],
        ]);

        $this->authorize('create', Playlist::class);

        $data['user_id'] = $request->user()->id;
        $playlist = Playlist::create($data);

        return response()->json($playlist, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $playlist = Playlist::with(['tracks', 'user'])
            ->withCount('likedByUsers')
            ->findOrFail($id);
        $this->authorize('view', $playlist);

        $playlist->setAttribute('likes_count', $playlist->liked_by_users_count);
        $playlist->setAttribute(
            'liked_by_user',
            auth()->user()->likedPlaylists()->where('playlists.id', $playlist->id)->exists()
        );
        unset($playlist->liked_by_users_count);

        return response()->json($playlist);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $playlist = Playlist::findOrFail($id);
        $this->authorize('update', $playlist);

        $data = $request->validate([
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'est_publique' => ['sometimes', 'boolean'],
            'date_creation' => ['sometimes', 'nullable', 'date'],
        ]);

        $playlist->update($data);

        return response()->json($playlist);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $playlist = Playlist::findOrFail($id);
        $this->authorize('delete', $playlist);
        $playlist->delete();

        return response()->json(null, 204);
    }

    public function toggleLike(Request $request, Playlist $playlist)
    {
        $this->authorize('view', $playlist);

        $changes = $request->user()->likedPlaylists()->toggle($playlist->id);
        $liked = !empty($changes['attached']);

        return response()->json([
            'liked' => $liked,
            'likes_count' => $playlist->likedByUsers()->count(),
            'message' => $liked ? 'Playlist likée.' : 'Playlist unlikée.',
        ]);
    }

    public function unlike(Request $request, Playlist $playlist)
    {
        $this->authorize('view', $playlist);

        $request->user()->likedPlaylists()->detach($playlist->id);

        return response()->json([
            'liked' => false,
            'likes_count' => $playlist->likedByUsers()->count(),
            'message' => 'Playlist unlikée.',
        ]);
    }
}
