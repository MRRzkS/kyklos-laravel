@include('partials.validation-summary')

<div class="card mt-4 space-y-4">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="vendor_name" class="label">Nama vendor</label>
            <input id="vendor_name" type="text" name="vendor_name" value="{{ old('vendor_name', $vendor->vendor_name) }}" class="input" required>
            @error('vendor_name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="contact_person" class="label">Narahubung</label>
            <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person', $vendor->contact_person) }}" class="input">
            @error('contact_person') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="label">Telepon</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $vendor->phone) }}" class="input" placeholder="021-5540221">
            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $vendor->email) }}" class="input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="address" class="label">Alamat</label>
            <input id="address" type="text" name="address" value="{{ old('address', $vendor->address) }}" class="input">
            @error('address') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                @foreach (\App\Support\RecordStatus::masterDataChoices() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $vendor->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Keterangan</label>
        <textarea id="description" name="description" rows="3" class="input">{{ old('description', $vendor->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('vendors.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</div>
