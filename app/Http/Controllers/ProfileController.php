<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        return view('profile.show', compact('user'));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'origin_church' => 'nullable|string|max:255',
        ]);

        // Extract birth month and day from birth_date
        if ($validated['birth_date']) {
            $birthDate = \Carbon\Carbon::parse($validated['birth_date']);
            $validated['birth_month'] = $birthDate->month;
            $validated['birth_day'] = $birthDate->day;
        }

        $user->update($validated);

        return redirect()->route('profile.show')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = auth()->user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak sesuai.'
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Password berhasil diubah!');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = auth()->user();

        // Delete old photo if exists
        if ($user->photo_url && file_exists(public_path('storage/' . $user->photo_url))) {
            unlink(public_path('storage/' . $user->photo_url));
        }

        // Store new photo
        $path = $request->file('photo')->store('images/profiles', 'public');

        $user->update([
            'photo_url' => $path
        ]);

        return back()->with('success', 'Foto profil berhasil diperbarui!');
    }

    public function deletePhoto()
    {
        $user = auth()->user();

        if ($user->photo_url) {
            // Delete photo file
            if (file_exists(public_path('storage/' . $user->photo_url))) {
                unlink(public_path('storage/' . $user->photo_url));
            }

            $user->update([
                'photo_url' => null
            ]);
        }

        return back()->with('success', 'Foto profil berhasil dihapus!');
    }
}