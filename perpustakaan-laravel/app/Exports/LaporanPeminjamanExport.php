<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanPeminjamanExport implements WithMultipleSheets
{
    public function __construct(
        protected string $start,
        protected string $end,
        protected ?string $status = null,
    ) {}

    public function sheets(): array
    {
        return [
            new PeminjamanExport($this->start, $this->end, $this->status),
            new RekapStatusExport($this->start, $this->end),
            new RekapBukuExport($this->start, $this->end),
        ];
    }
}

