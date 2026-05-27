<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    public function index()
    {
        $notes = Note::where('user_id', auth()->id())->latest()->get();
        return view('notes.index', compact('notes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => ['required', 'max:1000'],
        ]);

        Note::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Note created successfully.');
    }

    public function destroy(Note $note)
    {
        abort_unless($note->user_id === auth()->id(), 403);

        $note->delete();

        return redirect()->back()->with('success', 'Note deleted successfully.');
    }
}
