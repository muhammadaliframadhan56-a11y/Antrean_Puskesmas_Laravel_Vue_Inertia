<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Pengguna', [
            'users' => User::with('poli:id,nama')->orderBy('role')->orderBy('name')->get()
                ->map(fn ($u) => [
                    'id' => $u->id, 'name' => $u->name, 'email' => $u->email,
                    'role' => $u->role, 'poli_id' => $u->poli_id, 'poli' => $u->poli?->nama,
                ]),
            'polis' => Poli::orderBy('kode')->get(['id', 'nama']),
        ]);
    }

    private function rules(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:6'],
            'role' => ['required', Rule::in(['admin', 'petugas', 'nakes'])],
            'poli_id' => ['nullable', 'required_if:role,nakes', 'exists:polis,id'],
        ];
    }

    private function pesan(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'poli_id.required_if' => 'Nakes wajib ditempatkan di salah satu poli.',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->pesan());
        if ($data['role'] !== 'nakes') {
            $data['poli_id'] = null;
        }
        User::create($data);

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user), $this->pesan());
        if ($data['role'] !== 'nakes') {
            $data['poli_id'] = null;
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }
}
