<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class CodeGeneratorService
{
    /**
     * Generate sequential alphanumeric code (e.g., HW0001).
     */
    public function generate(string $table, string $column, string $prefix, int $pad = 4): string
    {
        $lastCode = DB::table($table)
            ->where($column, 'like', $prefix . '%')
            ->orderByDesc($column)
            ->value($column);

        if (! $lastCode) {
            return $prefix . str_pad('1', $pad, '0', STR_PAD_LEFT);
        }

        $number = (int) substr((string) $lastCode, strlen($prefix));

        return $prefix . str_pad((string) ($number + 1), $pad, '0', STR_PAD_LEFT);
    }
}
