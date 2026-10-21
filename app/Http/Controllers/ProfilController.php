<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        return view('profil.edit', ['user' => auth()->user()->load('bidang')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'telepon' => ['nullable', 'string', 'max:25'],
            'password_lama' => ['nullable', 'required_with:password', 'string'],
            'password' => ['nullable', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        if (! empty($data['password'])) {
            if (! Hash::check($data['password_lama'] ?? '', $user->password)) {
                return back()->withErrors(['password_lama' => 'Kata sandi lama tidak sesuai.'])->withInput();
            }
            $user->password = $data['password'];
        }

        $user->name = $data['name'];
        $user->telepon = $data['telepon'] ?? null;
        $user->save();

        return back()->with('sukses', 'Profil berhasil diperbarui.');
    }
}
