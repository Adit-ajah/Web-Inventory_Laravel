<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * UserController
 *
 * Controller untuk manajemen user (admin only).
 * Extends BaseController (Inheritance - poin h)
 *
 * @package App\Http\Controllers
 */
class UserController extends BaseController
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(): View
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:admin,staff',
        ]);

        $validated['password']  = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        User::create($validated);
        return $this->redirectSuccess('users.index', 'User berhasil ditambahkan.');
    }

    public function edit(int $id): View
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => "required|email|unique:users,email,{$id}",
            'password' => 'nullable|min:8',
            'role'     => 'required|in:admin,staff',
        ]);

        // Hanya update password jika diisi
        if (empty($validated['password'])) {
            unset($validated['password']);
        } else {
            $validated['password'] = Hash::make($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        $user->update($validated);
        return $this->redirectSuccess('users.index', $this->messages['updated']);
    }

    public function destroy(int $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        // Tidak bisa hapus diri sendiri
        if ($user->id === auth()->id()) {
            return $this->redirectError('users.index', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();
        return $this->redirectSuccess('users.index', $this->messages['deleted']);
    }
}
