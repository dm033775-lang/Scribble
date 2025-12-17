<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
{
    return view('profile.edit', [
        'user' => $request->user(),
    ]);
}

public function update(Request $request)
{
    $request->validate([
        'year_level' => 'required|integer|min:1|max:5',
        'semester' => 'required|integer|min:1|max:2',
    ]);

    $user = $request->user();
    $user->year_level = $request->year_level;
    $user->semester = $request->semester;
    $user->save();

        dd($user->year_level, $user->semester); 
    return redirect()->back()->with('success', 'Profile updated.');
}


    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
