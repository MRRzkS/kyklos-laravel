<?php

namespace App\Models;

use App\Models\Concerns\StampsAuthor;
use App\Models\Concerns\TracksRecordStatus;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use StampsAuthor;
    use TracksRecordStatus;

    protected $table = 'm_item';

    protected $primaryKey = 'id_item';

    protected $fillable = [
        'sku',
        'item_name',
        'unit',
        'purchase_price',
        'selling_price',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:2',
            'selling_price' => 'decimal:2',
            'status' => 'integer',
        ];
    }
}
