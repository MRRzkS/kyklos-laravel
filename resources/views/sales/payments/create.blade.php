@extends('layouts.app')

@section('title', 'Buat Pembayaran')

@section('content')
    @include('partials.validation-summary')

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <div class="card mt-4 space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="id_sales_order" class="label">Sales order</label>
                    <select id="id_sales_order" name="id_sales_order" class="input" required>
                        <option value="">— pilih sales order —</option>
                        @foreach ($salesOrders as $salesOrder)
                            <option value="{{ $salesOrder->id_sales_order }}"
                                @selected(old('id_sales_order') == $salesOrder->id_sales_order)>
                                {{ $salesOrder->so_no }} · {{ $salesOrder->customer->customer_name }}
                                · {{ \App\Support\Money::rupiah($salesOrder->grand_total) }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_sales_order') <p class="field-error">{{ $message }}</p> @enderror
                    <p class="mt-1 text-xs text-slate-500">
                        Nominal tagihan diambil dari grand total sales order, bukan diketik ulang.
                    </p>
                </div>

                <div>
                    <label for="payment_channel" class="label">Kanal pembayaran</label>
                    <select id="payment_channel" name="payment_channel" class="input" required>
                        <option value="">— pilih kanal —</option>
                        @foreach (\App\Support\PaymentChannel::choices() as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_channel') == $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('payment_channel') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div data-channel-block="invoice" hidden>
                <label for="payer_email" class="label">Email pembayar</label>
                <input id="payer_email" type="email" name="payer_email" value="{{ old('payer_email') }}"
                       class="input" placeholder="pelanggan@contoh.co.id">
                @error('payer_email') <p class="field-error">{{ $message }}</p> @enderror
                <p class="mt-1 text-xs text-slate-500">Xendit mengirim tautan invoice ke alamat ini.</p>
            </div>

            <div data-channel-block="virtual_account" hidden>
                <label for="bank_code" class="label">Bank</label>
                <select id="bank_code" name="channel_code" class="input" data-channel-code disabled>
                    <option value="">— pilih bank —</option>
                    @foreach (\App\Support\PaymentChannel::virtualAccountBanks() as $code => $label)
                        <option value="{{ $code }}" @selected(old('channel_code') == $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div data-channel-block="ewallet" hidden class="space-y-4">
                <div>
                    <label for="ewallet_code" class="label">Dompet digital</label>
                    <select id="ewallet_code" name="channel_code" class="input" data-channel-code disabled>
                        <option value="">— pilih dompet —</option>
                        @foreach (\App\Support\PaymentChannel::ewallets() as $code => $label)
                            <option value="{{ $code }}" @selected(old('channel_code') == $code)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div data-wallet-field="ID_OVO" hidden>
                    <label for="mobile_number" class="label">Nomor ponsel OVO</label>
                    <input id="mobile_number" type="text" name="mobile_number" value="{{ old('mobile_number') }}"
                           class="input" placeholder="+6281234567890">
                    @error('mobile_number') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div data-wallet-field="ID_JENIUSPAY" hidden>
                    <label for="cashtag" class="label">Cashtag JeniusPay</label>
                    <input id="cashtag" type="text" name="cashtag" value="{{ old('cashtag') }}"
                           class="input" placeholder="$namapengguna">
                    @error('cashtag') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            @error('channel_code') <p class="field-error">{{ $message }}</p> @enderror

            <div>
                <label for="description" class="label">Keterangan</label>
                <textarea id="description" name="description" rows="2" class="input">{{ old('description') }}</textarea>
                @error('description') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn btn-primary">Kirim ke Xendit</button>
                <a href="{{ route('payments.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </div>
    </form>

    @push('scripts')
        <script>
            // Both channel selects post as `channel_code`, so the hidden one is kept
            // disabled: a disabled control is not submitted, and the server therefore
            // receives exactly one value.
            (function () {
                const channelSelect = document.getElementById('payment_channel');
                const channelBlocks = document.querySelectorAll('[data-channel-block]');
                const walletSelect = document.getElementById('ewallet_code');
                const walletFields = document.querySelectorAll('[data-wallet-field]');

                function showChannel() {
                    channelBlocks.forEach(function (block) {
                        const isActive = block.dataset.channelBlock === channelSelect.value;
                        block.hidden = !isActive;

                        const codeSelect = block.querySelector('[data-channel-code]');
                        if (codeSelect) {
                            codeSelect.disabled = !isActive;
                        }
                    });

                    showWalletField();
                }

                function showWalletField() {
                    walletFields.forEach(function (field) {
                        field.hidden = channelSelect.value !== 'ewallet'
                            || field.dataset.walletField !== walletSelect.value;
                    });
                }

                channelSelect.addEventListener('change', showChannel);
                walletSelect.addEventListener('change', showWalletField);
                showChannel();
            })();
        </script>
    @endpush
@endsection
