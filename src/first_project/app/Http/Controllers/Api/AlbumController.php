<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlbumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Album::approved()->with('artist')->orderBy('id', 'desc')->paginate(20));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'artist_id' => ['required', 'exists:artists,id'],
            'titre' => ['required', 'string', 'max:255'],
            'annee' => ['required', 'integer'],
            'pochette' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'string', 'max:255'],
            'tracks' => ['nullable', 'array'],
            'tracks.*.titre' => ['required_with:tracks', 'string', 'max:255'],
            'tracks.*.duree' => ['required_with:tracks', 'integer', 'min:1'],
            'tracks.*.genre' => ['nullable', 'string', 'max:255'],
            'tracks.*.url_fichier' => ['required_with:tracks', 'string', 'max:255'],
        ]);

        $tracksData = $data['tracks'] ?? [];
        unset($data['tracks']);

        $album = DB::transaction(function () use ($data, $tracksData) {
            $album = Album::create($data);

            foreach ($tracksData as $trackData) {
                $album->tracks()->create($trackData);
            }

            return $album;
        });

        return response()->json($album->load('tracks'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $album = Album::with(['artist', 'tracks'])->findOrFail($id);

        return response()->json($album);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $album = Album::findOrFail($id);

        $data = $request->validate([
            'artist_id' => ['sometimes', 'required', 'exists:artists,id'],
            'titre' => ['sometimes', 'required', 'string', 'max:255'],
            'annee' => ['sometimes', 'required', 'integer'],
            'pochette' => ['sometimes', 'nullable', 'string', 'max:255'],
            'genre' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $album->update($data);

        return response()->json($album);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $album = Album::findOrFail($id);
        $album->delete();

        return response()->json(null, 204);
    }
}
