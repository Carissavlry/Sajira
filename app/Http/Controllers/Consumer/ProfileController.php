<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('consumer.profile.edit', [
            'user' => auth()->user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $data = $request->only('name', 'phone');
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')
                ->store('users/photos', 'public');
        }
        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}