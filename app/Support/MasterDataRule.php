<?php

namespace App\Support;

use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

/**
 * Reference rules shared by the purchase and sales order forms.
 */
final class MasterDataRule
{
    /** An archived master row may no longer be referenced by a document. */
    public static function notArchived(string $table, string $column): Exists
    {
        return Rule::exists($table, $column)->where(
            fn (Builder $query) => $query->where('status', '!=', RecordStatus::DELETED)
        );
    }
}
