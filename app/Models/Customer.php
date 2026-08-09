<?php

namespace App\Models;

use App\Models\Concerns\StampsAuthor;
use App\Models\Concerns\TracksRecordStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    use StampsAuthor;
    use TracksRecordStatus;

    protected $table = 'm_customer';

    protected $primaryKey = 'id_customer';

    protected $fillable = [
        'customer_name',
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

    public function salesOrders(): HasMany
    {
        return $this->hasMany(SalesOrder::class, 'id_customer', 'id_customer');
    }
}
