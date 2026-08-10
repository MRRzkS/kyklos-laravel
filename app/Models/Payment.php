<?php

namespace App\Models;

use App\Models\Concerns\StampsAuthor;
use App\Models\Concerns\TracksRecordStatus;
use App\Support\PaymentChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use StampsAuthor;
    use TracksRecordStatus;

    protected $table = 'payment';

    protected $primaryKey = 'id_payment';

    protected $fillable = [
        'id_sales_order',
        'payment_channel',
        'channel_code',
        'external_id',
        'xendit_reference',
        'amount',
        'payment_status',
        'checkout_url',
        'virtual_account_number',
        'expires_at',
        'gateway_response',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'expires_at' => 'datetime',
            'gateway_response' => 'array',
            'status' => 'integer',
        ];
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'id_sales_order', 'id_sales_order');
    }

    public function channelLabel(): string
    {
        return PaymentChannel::label($this->payment_channel);
    }

    public function channelCodeLabel(): ?string
    {
        return PaymentChannel::channelCodeLabel($this->channel_code);
    }

    /** Xendit reports a completed payment under different names per channel. */
    public function isSettled(): bool
    {
        return in_array($this->payment_status, ['PAID', 'SETTLED', 'SUCCEEDED', 'COMPLETED'], true);
    }
}
