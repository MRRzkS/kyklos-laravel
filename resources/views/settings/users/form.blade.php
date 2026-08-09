@include('partials.validation-summary')

<div class="card mt-4 space-y-4">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="full_name" class="label">Nama lengkap</label>
            <input id="full_name" type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" class="input" required>
            @error('full_name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required autocomplete="off">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="label">
                Kata sandi
                @if ($user->exists)
                    <span class="font-normal text-slate-500">— kosongkan bila tidak diubah</span>
                @endif
            </label>
            <input id="password" type="password" name="password" class="input" autocomplete="new-password"
                   @required(! $user->exists)>
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Ulangi kata sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="input"
                   autocomplete="new-password" @required(! $user->exists)>
        </div>

        <div>
            <label for="id_role" class="label">Peran</label>
            <select id="id_role" name="id_role" class="input" required>
                <option value="">— pilih peran —</option>
                @foreach ($roles as $role)
                    <option value="{{ $role->id_role }}" @selected(old('id_role', $user->id_role) == $role->id_role)>
                        {{ $role->role_name }}
                    </option>
                @endforeach
            </select>
            @error('id_role') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                @foreach (\App\Support\RecordStatus::masterDataChoices() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $user->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Keterangan</label>
        <textarea id="description" name="description" rows="3" class="input">{{ old('description', $user->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('users.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</div>
