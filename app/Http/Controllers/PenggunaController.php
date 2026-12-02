<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('kelola-pengguna');

        $users = User::with('bidang')->orderBy('id')->get();
        $bidangs = Bidang::orderBy('id')->get();

        return view('pengguna.index', compact('users', 'bidangs'));
    }

    public function store(Request $request)
    {
        $this->authorize('kelola-pengguna');

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'pimpinan', 'operator'])],
            'bidang_id' => ['nullable', 'integer', 'exists:bidangs,id'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'bidang_id' => $validated['role'] === 'operator' ? ($validated['bidang_id'] ?? null) : null,
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->authorize('kelola-pengguna');

        $targetUser = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($targetUser->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'pimpinan', 'operator'])],
            'bidang_id' => ['nullable', 'integer', 'exists:bidangs,id'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'bidang_id' => $validated['role'] === 'operator' ? ($validated['bidang_id'] ?? null) : null,
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $targetUser->update($payload);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $this->authorize('kelola-pengguna');

        $targetUser = User::findOrFail($id);
        if ((int) $targetUser->id === (int) $request->user()->id) {
            return back()->withErrors(['email' => 'Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $targetUser->delete();
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}