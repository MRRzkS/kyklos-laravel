<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Support\RecordStatus;
use Illuminate\Support\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::visible()
            ->withCount(['permissions', 'users'])
            ->orderBy('role_name')
            ->paginate(15);

        return view('settings.roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('settings.roles.create', [
            'role' => new Role(['status' => RecordStatus::ACTIVE]),
            'permissionGroups' => $this->permissionGroups(),
            'grantedPermissionIds' => [],
        ]);
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated): void {
            $role = Role::create(Arr::except($validated, 'permissions'));
            $role->permissions()->sync($validated['permissions']);
        });

        return redirect()->route('roles.index')->with('success', 'Peran baru berhasil dibuat.');
    }

    public function edit(Role $role): View
    {
        return view('settings.roles.edit', [
            'role' => $role,
            'permissionGroups' => $this->permissionGroups(),
            'grantedPermissionIds' => $role->permissions->pluck('id_permission')->all(),
        ]);
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($role, $validated): void {
            $role->update(Arr::except($validated, 'permissions'));
            $role->permissions()->sync($validated['permissions']);
        });

        return redirect()->route('roles.index')->with('success', 'Peran berhasil diperbarui.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->users()->exists()) {
            return redirect()->route('roles.index')
                ->with('error', 'Peran ini masih dipakai oleh pengguna dan tidak dapat diarsipkan.');
        }

        $role->archive();

        return redirect()->route('roles.index')->with('success', 'Peran berhasil diarsipkan.');
    }

    /** Permissions are shown grouped so the checkbox list stays readable. */
    private function permissionGroups(): Collection
    {
        return Permission::orderBy('id_permission')->get()->groupBy('permission_group');
    }
}
