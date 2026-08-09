<?php

namespace App\Models;

use App\Models\Concerns\StampsAuthor;
use App\Models\Concerns\TracksRecordStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseOrder extends Model
{
    use StampsAuthor;
    use TracksRecordStatus;

    protected $table = 'purchase_order';

    protected $primaryKey = 'id_purchase_order';

    protected $fillable = [
        'po_no',
        'id_vendor',
        'order_date',
        'expected_date',
        'subtotal',
        'vat_percent',
        'vat_amount',
        'grand_total',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'expected_date' => 'date',
            'subtotal' => 'decimal:2',
            'vat_percent' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'status' => 'integer',
        ];
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'id_vendor', 'id_vendor');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'id_purchase_order', 'id_purchase_order');
    }
}
