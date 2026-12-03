<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Menampilkan daftar seluruh pengguna (Superadmin, Admin, User) dengan filter role.
     */
    public function index(Request $request): View
    {
        $query = User::withCount('bookings')->latest();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->get();

        return view('superadmin.users.index', compact('users'));
    }

    /**
     * Menampilkan form tambah akun (Admin / User / Superadmin).
     */
    public function create(): View
    {
        return view('superadmin.users.create');
    }

    /**
     * Menyimpan akun baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:superadmin,admin,user'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'role'     => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('superadmin.users.index')
            ->with('success', "Akun {$validated['name']} ({$validated['role']}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan form edit data pengguna.
     */
    public function edit(User $user): View
    {
        return view('superadmin.users.edit', compact('user'));
    }

    /**
     * Memperbarui data, role, dan password (opsional) pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone'    => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:superadmin,admin,user'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Proteksi agar Superadmin tidak menurunkan role akunnya sendiri
        if ($user->id === Auth::id() && $validated['role'] !== 'superadmin') {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Superadmin yang sedang digunakan.');
        }

        $updateData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role'  => $validated['role'],
        ];

        // Password hanya diperbarui jika kolom password diisi
        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('superadmin.users.index')
            ->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        $user->delete();

        return redirect()->route('superadmin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}