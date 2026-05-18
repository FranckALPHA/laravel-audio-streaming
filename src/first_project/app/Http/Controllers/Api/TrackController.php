<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Track;
use Illuminate\Http\Request;

class TrackController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tracks = Track::approved()
            ->with('album')
            ->withCount('likedByUsers')
            ->orderBy('id', 'desc')
            ->paginate(20);

        $likedTrackIds = auth()->user()
            ->likedTracks()
            ->whereIn('tracks.id', $tracks->getCollection()->pluck('id'))
            ->pluck('tracks.id')
            ->all();

        $tracks->getCollection()->transform(function (Track $track) use ($likedTrackIds) {
            $track->setAttribute('likes_count', $track->liked_by_users_count);
            $track->setAttribute('liked_by_user', in_array($track->id, $likedTrackIds, true));
            unset($track->liked_by_users_count);

            return $track;
        });

        return response()->json($tracks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Track::class);

        $data = $request->validate([
            'album_id' => ['required', 'exists:albums,id'],
            'titre' => ['required', 'string', 'max:255'],
            'duree' => ['required', 'integer', 'min:1'],
            'genre' => ['nullable', 'string', 'max:255'],
            'url_fichier' => ['required', 'string', 'max:255'],
            'nb_ecoutes' => ['nullable', 'integer', 'min:0'],
            'date_publication' => ['nullable', 'date'],
        ]);

        $track = Track::create($data);

        return response()->json($track, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $track = Track::with(['album', 'playlists'])
            ->withCount('likedByUsers')
            ->findOrFail($id);
        $this->authorize('view', $track);

        $track->setAttribute('likes_count', $track->liked_by_users_count);
        $track->setAttribute(
            'liked_by_user',
            auth()->user()->likedTracks()->where('tracks.id', $track->id)->exists()
        );
        unset($track->liked_by_users_count);

        return response()->json($track);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $track = Track::findOrFail($id);
        $this->authorize('update', $track);

        $data = $request->validate([
            'album_id' => ['sometimes', 'required', 'exists:albums,id'],
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'duree' => ['sometimes', 'required', 'integer', 'min:1'],
            'genre' => ['sometimes', 'nullable', 'string', 'max:255'],
            'url_fichier' => ['sometimes', 'required', 'string', 'max:255'],
            'nb_ecoutes' => ['sometimes', 'integer', 'min:0'],
            'date_publication' => ['sometimes', 'nullable', 'date'],
        ]);

        $track->update($data);

        return response()->json($track);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $track = Track::findOrFail($id);
        $this->authorize('delete', $track);
        $track->delete();

        return response()->json(null, 204);
    }

    public function toggleLike(Request $request, Track $track)
    {
        $this->authorize('view', $track);

        $changes = $request->user()->likedTracks()->toggle($track->id);
        $liked = !empty($changes['attached']);

        return response()->json([
            'liked' => $liked,
            'likes_count' => $track->likedByUsers()->count(),
            'message' => $liked ? 'Track likée.' : 'Track unlikée.',
        ]);
    }

    public function unlike(Request $request, Track $track)
    {
        $this->authorize('view', $track);

        $request->user()->likedTracks()->detach($track->id);

        return response()->json([
            'liked' => false,
            'likes_count' => $track->likedByUsers()->count(),
            'message' => 'Track unlikée.',
        ]);
    }
}
