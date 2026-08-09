<?php

namespace App\Models\Concerns;

use App\Support\RecordStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * Deletion is archival here: documents reference master rows for years, so a
 * removed row is flagged rather than erased and disappears from every listing.
 */
trait TracksRecordStatus
{
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', '!=', RecordStatus::DELETED);
    }

    public function archive(): bool
    {
        return $this->update(['status' => RecordStatus::DELETED]);
    }

    public function statusLabel(): string
    {
        return RecordStatus::label((int) $this->status);
    }
}
