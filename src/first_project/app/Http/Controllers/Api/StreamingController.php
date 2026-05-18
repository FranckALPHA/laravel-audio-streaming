<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Streaming;
use Illuminate\Http\Request;

class StreamingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Streaming::with(['user', 'track'])->orderBy('id', 'desc');

        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        return response()->json($query->paginate(20));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Streaming::class);

        $rules = [
            'track_id' => ['required', 'exists:tracks,id'],
            'session_id' => ['required', 'string', 'max:255'],
            'qualite' => ['nullable', 'string', 'max:255'],
            'mode_lecture' => ['nullable', 'string', 'max:255'],
            'en_cache' => ['nullable', 'boolean'],
            'started_at' => ['nullable', 'date'],
        ];

        if ($request->user()->role === 'admin') {
            $rules['user_id'] = ['required', 'exists:users,id'];
        }

        $data = $request->validate($rules);
        $data['user_id'] = $request->user()->role === 'admin'
            ? $data['user_id']
            : $request->user()->id;

        $streaming = Streaming::create($data);

        return response()->json($streaming, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $streaming = Streaming::with(['user', 'track'])->findOrFail($id);
        $this->authorize('view', $streaming);

        return response()->json($streaming);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $streaming = Streaming::findOrFail($id);
        $this->authorize('update', $streaming);

        $rules = [
            'track_id' => ['sometimes', 'required', 'exists:tracks,id'],
            'session_id' => ['sometimes', 'required', 'string', 'max:255'],
            'qualite' => ['sometimes', 'nullable', 'string', 'max:255'],
            'mode_lecture' => ['sometimes', 'nullable', 'string', 'max:255'],
            'en_cache' => ['sometimes', 'boolean'],
            'started_at' => ['sometimes', 'nullable', 'date'],
        ];

        if ($request->user()->role === 'admin') {
            $rules['user_id'] = ['sometimes', 'required', 'exists:users,id'];
        }

        $data = $request->validate($rules);

        $streaming->update($data);

        return response()->json($streaming);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $streaming = Streaming::findOrFail($id);
        $this->authorize('delete', $streaming);
        $streaming->delete();

        return response()->json(null, 204);
    }
}
