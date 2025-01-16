<?php

namespace App\Domain\Job\Import;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithGroupedHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class ExcelImport implements ToCollection, WithStartRow, WithGroupedHeadingRow
{
    public function headingRow(): int
    {
        return 1;
    }

    public function startRow(): int
    {
        return 1;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(Collection $collection)
    {
        return $collection;
    }
}
