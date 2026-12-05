<?php

declare(strict_types=1);

namespace Rimba\People\Builders;

use Illuminate\Database\Eloquent\Builder;

class StaffOldNumberQuery
{
    public static function apply(Builder $query, string $search): Builder
    {
        return $query->whereHas(
            'personAttributes',
            fn (Builder $attributes): Builder => $attributes
                ->where('key', 'staff_old_number')
                ->where('value', 'like', "%{$search}%")
        );
    }
}
