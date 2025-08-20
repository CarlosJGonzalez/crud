<?php

namespace App\Http\Controllers;

use App\Http\Requests\NoteRequest;
use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(): View
    {
        $notes = Note::all();
        return view('note.index', compact( 'notes' ) );
    }

    public function create(): View
    {
        return view('note.create');
    }

    public function store( Request $request ): RedirectResponse
    {
        Note::create([
            'title' => $request->title,
            'description' => $request->description
        ]);
            return redirect()->route('note.index')->with('success', 'created');
        
        // $notes = Note::all();
        // return view('note.index', compact( 'notes' ) );
    }

    public function edit( Note $note ): View
    {
        return view( 'note.edit', compact('note') );
    }

    public function show( Note $note ): View
    {
        return view( 'note.show', compact( 'note' ) );
    }

    public function update( NoteRequest $request, Note $note ): RedirectResponse
    {
        return redirect()->route('note.index')->with('success', 'updated');
    }

    public function destroy( Note $note ): RedirectResponse
    {
        $note->delete( $note );

        return redirect()->route('note.index')->with('danger', 'deleted');
    }
}
