<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Lets the logged-in user create or update their own profile.
 */
class ProfileController extends Controller
{
    /**
     * Show the profile form (empty if the user has no profile yet).
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'profile' => $request->user()->profile,
        ]);
    }

    /**
     * Save the profile. updateOrCreate() on the hasOne relationship
     * creates the profile the first time and updates it afterwards.
     */
    public function update(ProfileRequest $request): RedirectResponse
    {
        $request->user()->profile()->updateOrCreate([], $request->validated());

        return redirect()->route('dashboard')->with('success', 'Profile saved.');
    }
}
