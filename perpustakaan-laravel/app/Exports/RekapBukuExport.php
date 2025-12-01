<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;

class RekapBukuExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnFormatting
{
    public function __construct(protected string $start, protected string $end) {}

    public function collection()
    {
        $rows = Peminjaman::with('buku')
            ->where(function($q){
                $q->whereBetween('tanggal_pinjam', [$this->start, $this->end])
                  ->orWhereBetween('created_at', [$this->start . ' 00:00:00', $this->end . ' 23:59:59']);
            })
            ->get(['buku_id']);

        $hasDenda = Schema::hasColumn((new Peminjaman)->getTable(), 'denda');

        $grouped = $rows->groupBy('buku_id')->map(function(Collection $g) use ($hasDenda){
            $first = $g->first();
            $judul = optional($first->buku)->judul ?? '-';
            return [
                'judul' => $judul,
                'jumlah' => $g->count(),
                'total_denda' => $hasDenda ? (float)($g->sum('denda')) : 0,
            ];
        })->sortByDesc('jumlah')->values();

        return collect($grouped);
    }

    public function headings(): array
    {
        return ['Judul Buku', 'Jumlah Peminjaman', 'Total Denda'];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:C1')->getFont()->setBold(true);
        $sheet->getStyle('A1:C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        return [];
    }

    public function title(): string
    {
        return 'Rekap Buku';
    }

    public function columnFormats(): array
    {
        return [
            'C' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }
}
