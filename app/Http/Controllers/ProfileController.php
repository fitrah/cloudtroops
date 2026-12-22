<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => [
                'sometimes', 'required', 'string', 'max:30',
                'regex:/^[a-z0-9](?:[a-z0-9-]{1,28}[a-z0-9])$/',
                Rule::notIn(User::RESERVED_USERNAMES),
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ], [
            'username.regex' => 'Username 3–30 karakter: huruf kecil, angka, atau tanda hubung, dan tidak diawali/diakhiri tanda hubung.',
            'username.not_in' => 'Username ini tidak tersedia, coba yang lain.',
        ]);

        unset($data['avatar']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
        Auth::user()->update(['password' => Hash::make($data['password'])]);
        return back()->with('status', 'Password berhasil diganti.');
    }
}
