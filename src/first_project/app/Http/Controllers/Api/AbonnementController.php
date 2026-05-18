<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Abonnement;
use Illuminate\Http\Request;

class AbonnementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Abonnement::with('user')->orderBy('id', 'desc');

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
        $this->authorize('create', Abonnement::class);

        $rules = [
            'type' => ['required', 'string', 'max:255'],
            'prix' => ['required', 'numeric', 'min:0'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'actif' => ['nullable', 'boolean'],
        ];

        if ($request->user()->role === 'admin') {
            $rules['user_id'] = ['required', 'exists:users,id'];
        }

        $data = $request->validate($rules);
        $data['user_id'] = $request->user()->role === 'admin'
            ? $data['user_id']
            : $request->user()->id;

        $abonnement = Abonnement::create($data);

        return response()->json($abonnement, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $abonnement = Abonnement::with('user')->findOrFail($id);
        $this->authorize('view', $abonnement);

        return response()->json($abonnement);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $abonnement = Abonnement::findOrFail($id);
        $this->authorize('update', $abonnement);

        $rules = [
            'type' => ['sometimes', 'required', 'string', 'max:255'],
            'prix' => ['sometimes', 'required', 'numeric', 'min:0'],
            'date_debut' => ['sometimes', 'nullable', 'date'],
            'date_fin' => ['sometimes', 'nullable', 'date', 'after_or_equal:date_debut'],
            'actif' => ['sometimes', 'boolean'],
        ];

        if ($request->user()->role === 'admin') {
            $rules['user_id'] = ['sometimes', 'required', 'exists:users,id'];
        }

        $data = $request->validate($rules);

        $abonnement->update($data);

        return response()->json($abonnement);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $abonnement = Abonnement::findOrFail($id);
        $this->authorize('delete', $abonnement);
        $abonnement->delete();

        return response()->json(null, 204);
    }
}
