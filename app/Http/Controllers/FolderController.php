<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class FolderController extends Controller
{
    public function index()
    {
        $folders = Folder::where('user_id', Auth::id())
            ->withCount('notes')
            ->orderBy('name')
            ->get();

        return view('folders.index', compact('folders'));
    }

    public function show(Folder $folder)
    {
        abort_if($folder->user_id !== Auth::id(), 403);

        $notes = $folder->notes()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('folders.show', compact('folder', 'notes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Folder::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Folder created.');
    }
}
