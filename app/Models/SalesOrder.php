<?php

namespace App\Models;

use App\Models\Concerns\StampsAuthor;
use App\Models\Concerns\TracksRecordStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrder extends Model
{
    use StampsAuthor;
    use TracksRecordStatus;

    protected $table = 'sales_order';

    protected $primaryKey = 'id_sales_order';

    protected $fillable = [
        'so_no',
        'id_customer',
        'order_date',
        'due_date',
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
            'due_date' => 'date',
            'subtotal' => 'decimal:2',
            'vat_percent' => 'decimal:2',
            'vat_amount' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'status' => 'integer',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }

    public function details(): HasMany
    {
        return $this->hasMany(SalesOrderDetail::class, 'id_sales_order', 'id_sales_order');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'id_sales_order', 'id_sales_order');
    }
}
