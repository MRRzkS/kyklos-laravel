<?php

namespace App\Http\Requests;

use App\Support\MasterDataRule;
use App\Support\PaymentChannel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PaymentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'id_sales_order' => ['required', MasterDataRule::notArchived('sales_order', 'id_sales_order')],
            'payment_channel' => ['required', Rule::in(array_keys(PaymentChannel::choices()))],
            'channel_code' => $this->channelCodeRules(),
            'payer_email' => ['required_if:payment_channel,'.PaymentChannel::INVOICE, 'nullable', 'email', 'max:100'],
            'mobile_number' => [
                'required_if:channel_code,'.PaymentChannel::OVO,
                'nullable', 'regex:/^\+62[0-9]{8,13}$/',
            ],
            'cashtag' => ['required_if:channel_code,'.PaymentChannel::JENIUSPAY, 'nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /** Which codes are acceptable depends entirely on the channel that was picked. */
    private function channelCodeRules(): array
    {
        return match ($this->input('payment_channel')) {
            PaymentChannel::VIRTUAL_ACCOUNT => [
                'required', Rule::in(array_keys(PaymentChannel::virtualAccountBanks())),
            ],
            PaymentChannel::EWALLET => [
                'required', Rule::in(array_keys(PaymentChannel::ewallets())),
            ],
            // An invoice lets the payer choose a method on Xendit's own page.
            default => ['nullable'],
        };
    }

    public function attributes(): array
    {
        return [
            'id_sales_order' => 'sales order',
            'payment_channel' => 'kanal pembayaran',
            'channel_code' => 'pilihan kanal',
            'payer_email' => 'email pembayar',
            'mobile_number' => 'nomor ponsel',
            'cashtag' => 'cashtag',
            'description' => 'keterangan',
        ];
    }

    public function messages(): array
    {
        return [
            'mobile_number.regex' => 'Nomor ponsel harus memakai format internasional, contoh +6281234567890.',
            'mobile_number.required_if' => 'OVO menagih langsung di aplikasinya, jadi nomor ponsel pembayar wajib diisi.',
            'cashtag.required_if' => 'JeniusPay mengenali pembayar lewat cashtag, jadi kolom ini wajib diisi.',
            'payer_email.required_if' => 'Invoice dikirim ke email pembayar, jadi kolom ini wajib diisi.',
        ];
    }
}
