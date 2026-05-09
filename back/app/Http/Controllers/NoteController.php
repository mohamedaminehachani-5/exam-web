<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return auth()->user()->notes()->orderByDesc('created_at')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'content' => 'nullable|string',
            'priority' => 'required|string|in:low,medium,high',
        ]);

        $note = auth()->user()->notes()->create($request->only(['title', 'content', 'priority']));
        return response()->json($note, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $note = auth()->user()->notes()->findOrFail($id);
        return response()->json($note);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $note = auth()->user()->notes()->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:100',
            'content' => 'nullable|string',
            'priority' => 'required|string|in:low,medium,high',
        ]);

        $note->update($request->only(['title', 'content', 'priority']));
        return response()->json($note);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $note = auth()->user()->notes()->findOrFail($id);
        $note->delete();
        return response()->json(['message' => 'Note deleted']);
    }

    /**
     * Remove all resources.
     */
    public function destroyAll()
    {
        auth()->user()->notes()->delete();
        return response()->json(['message' => 'All notes deleted']);
    }
}
