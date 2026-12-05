<?php

declare(strict_types=1);

namespace Rimba\People\Builders;

use Illuminate\Database\Eloquent\Builder;
use Rimba\People\Models\Staff;

class StaffNumberFallbackQuery
{
    public static function forRecord(Staff $staff): ?string
    {
        $oldNumber = $staff->personAttributes->firstWhere('key', 'staff_old_number')?->value;

        return $oldNumber === null || $oldNumber === '' ? $staff->staff_no : $oldNumber;
    }

    public static function apply(Builder $query, string $search): Builder
    {
        return $query
            ->whereDoesntHave(
                'personAttributes',
                fn (Builder $attributes): Builder => $attributes
                    ->where('key', 'staff_old_number')
                    ->whereNotNull('value')
                    ->where('value', '!=', '')
            )
            ->where('staff_no', 'like', "%{$search}%");
    }
}
