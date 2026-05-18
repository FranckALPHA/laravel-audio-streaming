<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Artist::orderBy('id', 'desc')->paginate(20));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_artiste' => ['required', 'string', 'max:255'],
            'biographie' => ['nullable', 'string'],
            'pays' => ['nullable', 'string', 'max:255'],
            'nb_abonnes' => ['nullable', 'integer', 'min:0'],
        ]);

        $artist = Artist::create($data);

        return response()->json($artist, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $artist = Artist::findOrFail($id);

        return response()->json($artist);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $artist = Artist::findOrFail($id);

        $data = $request->validate([
            'nom_artiste' => ['sometimes', 'required', 'string', 'max:255'],
            'biographie' => ['sometimes', 'nullable', 'string'],
            'pays' => ['sometimes', 'nullable', 'string', 'max:255'],
            'nb_abonnes' => ['sometimes', 'integer', 'min:0'],
        ]);

        $artist->update($data);

        return response()->json($artist);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $artist = Artist::findOrFail($id);
        $artist->delete();

        return response()->json(null, 204);
    }
}
