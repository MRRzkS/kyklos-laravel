@include('partials.validation-summary')

<div class="card mt-4 space-y-4">
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="customer_name" class="label">Nama pelanggan</label>
            <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $customer->customer_name) }}" class="input" required>
            @error('customer_name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="contact_person" class="label">Narahubung</label>
            <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person', $customer->contact_person) }}" class="input">
            @error('contact_person') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="phone" class="label">Telepon</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="input" placeholder="0812-3344-5566">
            @error('phone') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $customer->email) }}" class="input">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="sm:col-span-2">
            <label for="address" class="label">Alamat</label>
            <input id="address" type="text" name="address" value="{{ old('address', $customer->address) }}" class="input">
            @error('address') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" class="input">
                @foreach (\App\Support\RecordStatus::masterDataChoices() as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $customer->status) == $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="label">Keterangan</label>
        <textarea id="description" name="description" rows="3" class="input">{{ old('description', $customer->description) }}</textarea>
        @error('description') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('customers.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</div>
