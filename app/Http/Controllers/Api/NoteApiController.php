<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoteRequest;
use App\Models\Note;
use App\Models\User;

class NoteApiController extends Controller
{
    public function index()
    {
        return response()->json(Note::all(), 200);
    }

    public function store(StoreNoteRequest $request)
    {
        $note = Note::create([
            ...$request->validated(),
            'user_id' => User::first()->id,
        ]);
        return response()->json($note, 201);
    }

    public function update(StoreNoteRequest $request, Note $note)
    {
        $note->update($request->validated());
        return response()->json($note, 200);
    }
}
