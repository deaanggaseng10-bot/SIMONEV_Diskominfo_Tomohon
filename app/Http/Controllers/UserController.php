<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('bidang')
            ->when($request->q, fn ($q, $kata) => $q->where(function ($w) use ($kata) {
                $w->where('name', 'like', "%{$kata}%")->orWhere('email', 'like', "%{$kata}%");
            }))
            ->when($request->role, fn ($q, $role) => $q->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $bidang = Bidang::orderBy('kode')->get();

        return view('pengguna.index', compact('users', 'bidang'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $data['is_active'] = $request->boolean('is_active');
        User::create($data);

        return redirect()->route('pengguna.index')->with('sukses', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $data = $this->validasi($request, $pengguna);
        $data['is_active'] = $request->boolean('is_active');

        // Admin tidak boleh menurunkan/menonaktifkan akunnya sendiri.
        if ($pengguna->id === $request->user()->id) {
            $data['role'] = User::ROLE_ADMIN;
            $data['is_active'] = true;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')->with('sukses', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id === $request->user()->id) {
            return back()->with('gagal', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('sukses', 'Pengguna berhasil dihapus.');
    }

    private function validasi(Request $request, ?User $pengguna = null): array
    {
        $aturanPassword = $pengguna
            ? ['nullable', 'confirmed', Password::min(8)->letters()->numbers()]
            : ['required', 'confirmed', Password::min(8)->letters()->numbers()];

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna?->id)],
            'nip' => ['nullable', 'string', 'max:30'],
            'jabatan' => ['nullable', 'string', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'bidang_id' => ['nullable', 'required_if:role,operator', 'exists:bidang,id'],
            'password' => $aturanPassword,
        ]);

        // Hanya operator yang terikat pada bidang.
        if ($data['role'] !== User::ROLE_OPERATOR) {
            $data['bidang_id'] = $data['bidang_id'] ?? null;
        }

        return $data;
    }
}
