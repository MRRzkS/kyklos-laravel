@php
    $checkedPermissionIds = old('permissions', $grantedPermissionIds);
@endphp

@include('partials.validation-summary')

<div class="card mt-4 space-y-4">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="role_name" class="label">Nama peran</label>
            <input id="role_name" type="text" name="role_name" value="{{ old('role_name', $role->role_name) }}" class="input" required>
            @error('role_name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                @foreach (\App\Support\RecordStatus::masterDataChoices() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $role->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Keterangan</label>
        <textarea id="description" name="description" rows="2" class="input">{{ old('description', $role->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>
</div>

<div class="card mt-4">
    <p class="mb-3 font-medium text-white">Hak akses</p>
    @error('permissions') <p class="field-error mb-3">{{ $message }}</p> @enderror

    <div class="grid gap-5 sm:grid-cols-2">
        @foreach ($permissionGroups as $groupName => $permissions)
            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $groupName }}</p>
                <div class="space-y-2">
                    @foreach ($permissions as $permission)
                        <label class="flex gap-2 text-sm text-slate-300">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id_permission }}"
                                   class="mt-1 rounded border-slate-700 bg-slate-950"
                                   @checked(in_array($permission->id_permission, $checkedPermissionIds))>
                            <span>
                                {{ $permission->description }}
                                <span class="block font-mono text-xs text-slate-600">{{ $permission->permission_name }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-5 flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('roles.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</div>
