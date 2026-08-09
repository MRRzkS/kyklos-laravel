<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Detail rows have no lifecycle of their own: they are written and removed
 * together with their header, so they carry neither status nor author columns.
 */
class PurchaseOrderDetail extends Model
{
    protected $table = 'detail_purchase_order';

    protected $primaryKey = 'id_detail_purchase_order';

    public $timestamps = false;

    protected $fillable = [
        'id_purchase_order',
        'id_item',
        'quantity',
        'price',
        'discount_percent',
        'line_total',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price' => 'decimal:2',
            'discount_percent' => 'decimal:2',
            'line_total' => 'decimal:2',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'id_item', 'id_item');
    }
}
