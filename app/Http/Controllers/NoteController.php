<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class NoteController extends Controller
{
    /**
     * =========================
     * INDEX — still shows NOTES
     * (unchanged behavior)
     * =========================
     */
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $validSorts = ['subject', 'period', 'created_at'];
        if (!in_array($sort, $validSorts)) {
            $sort = 'created_at';
        }

        $notes = Note::where('user_id', Auth::id())
            ->orderBy($sort, $direction)
            ->paginate(5)
            ->withQueryString();

        return view('notes.index', compact('notes'));
    }

    public function create(Request $request)
{
    $folderId = $request->query('folder');

    if (!$folderId) {
        abort(404);
    }

    $user = Auth::user();

    $year = $user->year_level;
    $semester = $user->semester;

    // Safety fallback
    $subjects = [];

    $subjectsByYearSem = [
        '3-1' => ['HCI31','RESCOM','FREE ELEC 1','FREE ELEC 2','IT-ELEC','IMDBSYS','TESTQUA','NETWORKING'],
        '2-2' => ['DATACOMP 22','AppsDev','DATASTRUC','STS','Quameth','P.E','PHILOSOPHY','PLATECH','CISCO'],
    ];

    if ($year && $semester) {
        $key = $year . '-' . $semester;
        $subjects = $subjectsByYearSem[$key] ?? [];
    }

    return view('notes.create', compact(
        'folderId',
        'subjects',
        'year',
        'semester'
    ));
}



public function store(Request $request)
{
    // Validation
    $request->validate([
        'subject'       => 'required|string',
        'subject_other' => 'nullable|string',
        'period'        => 'required|string',
        'content'       => 'required|string',
        'title'         => 'required|string',
        'folder_id'     => 'required|exists:folders,id',
        'attachment'    => 'nullable|file|max:5120', // max 5MB
    ]);

    // Basic data
    $data = $request->only(['subject', 'period', 'content', 'title', 'folder_id']);
    $data['user_id'] = Auth::id();

    // Handle "Other" subject
    if ($data['subject'] === 'Other' && $request->filled('subject_other')) {
        $data['subject'] = $request->subject_other;
    }

    // Handle file upload
    if ($request->hasFile('attachment')) {
        $file = $request->file('attachment');
        $data['attachment'] = $file->store('attachments', 'public');
    }

    // Create note
    Note::create($data);

    return redirect()->route('folders.show', $data['folder_id'])
                     ->with('success', 'Note created successfully.');
}



    /*
    public function show(Note $note, Request $request)
    {
        if ($note->user_id !== Auth::id()) {
            abort(403);
        }

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $validSorts = ['subject', 'period', 'created_at'];
        if (!in_array($sort, $validSorts)) {
            $sort = 'created_at';
        }

        $notes = Note::where('user_id', Auth::id())
            ->orderBy($sort, $direction)
            ->paginate(8)
            ->withQueryString();

        return view('notes.show', compact('note', 'notes'));
    }
        */
    public function show(Note $note, Request $request)
{
    if ($note->user_id !== Auth::id()) {
        abort(403);
    }

    $sort = $request->get('sort', 'created_at');
    $direction = $request->get('direction', 'desc');

    $validSorts = ['subject', 'period', 'created_at'];
    if (!in_array($sort, $validSorts)) {
        $sort = 'created_at';
    }

    // OPTION B: get all folders with notes for the sidebar
    $folders = \App\Models\Folder::where('user_id', Auth::id())
        ->with(['notes' => function($query) use ($sort, $direction) {
            $query->orderBy($sort, $direction);
        }])
        ->get();

    return view('notes.show', compact('note', 'folders'));
}


    public function edit(Note $note)
{
    if ($note->user_id !== Auth::id()) {
        abort(403);
    }

    $user = Auth::user();
    $year = $user->year_level;
    $semester = $user->semester;

    $subjectsByYearSem = [
        '3-1' => ['HCI31','RESCOM','FREE ELEC 1','FREE ELEC 2','IT-ELEC','IMDBSYS','TESTQUA','NETWORKING'],
        '2-2' => ['DATACOMP 22','AppsDev','DATASTRUC','STS','QUAMETH','P.E','PHILOSOPHY','PLATECH','CISCO'],
        '2-1' => ['CC-TWRITE','CC-ACCTG','SOCIO','P.E','IT-SAD','OOProg','Rizal',],
        '1-2' => ['ENTREP !01','CC-Discrete', 'English 101', 'Math 101', 'hum 101', 'ComProg 12', 'HSIT', 'NSTP', 'P.E'],
    ];

    $key = $year . '-' . $semester;
    $subjects = $subjectsByYearSem[$key] ?? [];

    return view('notes.edit', compact('note', 'subjects', 'year', 'semester'));
}


    public function update(Request $request, Note $note)
{
    if ($note->user_id !== Auth::id()) {
        abort(403);
    }

    $request->validate([
        'subject'    => 'required|string',
        'period'     => 'required|string',
        'content'    => 'required|string',
        'title'      => 'required|string',
        'attachment' => 'nullable|file|max:5120', // max 5MB
    ]);

    $data = $request->only(['subject', 'period', 'content', 'title']);

    if ($request->hasFile('attachment')) {
        // Optionally delete old attachment
        if ($note->attachment) {
            Storage::disk('public')->delete($note->attachment);

        }
        $data['attachment'] = $request->file('attachment')->store('attachments', 'public');
    }

    $note->update($data);

    return redirect()->route('notes.show', $note)->with('success', 'Note updated.');
}

    /*
    public function destroy(Note $note) { 
        if ($note->user_id !== Auth::id()) { 
            abort(403); 
        } 
        $note->delete(); 
        return redirect()->route('notes.index', $note)->with('success', 'Note deleted.'); 
    }
        */

    public function destroy(Note $note)
{
    if ($note->user_id !== Auth::id()) {
        abort(403);
    }

    $folderId = $note->folder_id; // save before deleting

    $note->delete();

    return redirect()
        ->route('folders.show', $folderId)
        ->with('success', 'Note deleted.');
}
}
