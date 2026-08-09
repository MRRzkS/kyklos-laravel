<?php

namespace App\Models;

use App\Models\Concerns\StampsAuthor;
use App\Models\Concerns\TracksRecordStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    use StampsAuthor;
    use TracksRecordStatus;

    protected $table = 'm_vendor';

    protected $primaryKey = 'id_vendor';

    protected $fillable = [
        'vendor_name',
        'contact_person',
        'phone',
        'email',
        'address',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return ['status' => 'integer'];
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class, 'id_vendor', 'id_vendor');
    }
}
