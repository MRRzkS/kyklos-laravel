<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use App\Support\RecordStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::visible()->with('role')->orderBy('full_name')->paginate(15);

        return view('settings.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('settings.users.create', [
            'user' => new User(['status' => RecordStatus::ACTIVE]),
            'roles' => $this->selectableRoles(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('users.index')->with('success', 'Pengguna baru berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('settings.users.edit', [
            'user' => $user,
            'roles' => $this->selectableRoles(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $attributes = $request->validated();

        // An untouched password field must leave the stored hash alone.
        if (blank($attributes['password'])) {
            unset($attributes['password']);
        }

        $user->update($attributes);

        return redirect()->route('users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id_user === Auth::id()) {
            return redirect()->route('users.index')
                ->with('error', 'Kamu tidak dapat mengarsipkan akunmu sendiri.');
        }

        $user->archive();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diarsipkan.');
    }

    private function selectableRoles(): Collection
    {
        return Role::visible()->orderBy('role_name')->get();
    }
}
