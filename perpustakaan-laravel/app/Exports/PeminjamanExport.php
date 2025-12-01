<?php

namespace App\Exports;

use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class PeminjamanExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    WithColumnFormatting,
    WithEvents,
    WithCustomStartCell,
    ShouldAutoSize,
    WithTitle
{
    protected string $start;
    protected string $end;
    protected ?string $status;

    public function __construct(string $start, string $end, ?string $status = null)
    {
        $this->start = $start;
        $this->end = $end;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Peminjaman::with(['user', 'buku'])
            ->where(function ($q) {
                $q->whereBetween('tanggal_pinjam', [$this->start, $this->end])
                ->orWhereBetween('created_at', [$this->start . ' 00:00:00', $this->end . ' 23:59:59']);
            })
            ->orderBy('created_at', 'desc');

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Peminjam',
            'Judul Buku',
            'Tanggal Pinjam',
            'Wajib Kembali',
            'Tanggal Kembali',
            'Durasi (hari)',
            'Status',
            'Denda',
        ];
    }

    public function map($row): array
    {
        $tanggalPinjam = $row->tanggal_pinjam ? Carbon::parse($row->tanggal_pinjam) : null;
        $tanggalWajib = $row->tanggal_wajib_kembali ? Carbon::parse($row->tanggal_wajib_kembali) : null;
        $tanggalKembali = $row->tanggal_kembali ? Carbon::parse($row->tanggal_kembali) : null;
        $durasi = ($tanggalPinjam && $tanggalKembali) ? $tanggalPinjam->diffInDays($tanggalKembali) : null;

        // Excel row number will be styled later; put placeholder, replaced in AfterSheet
        return [
            '',
            optional($row->user)->name,
            optional($row->buku)->judul,
            $tanggalPinjam ? $tanggalPinjam->format('Y-m-d') : '',
            $tanggalWajib ? $tanggalWajib->format('Y-m-d') : '',
            $tanggalKembali ? $tanggalKembali->format('Y-m-d') : '',
            $durasi ?? '',
            $row->status,
            (float) ($row->denda ?? 0),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Heading row (we start at A4)
        $sheet->getStyle('A4:I4')->getFont()->setBold(true);
        $sheet->getStyle('A4:I4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 28,
            'C' => 36,
            'D' => 14,
            'E' => 14,
            'F' => 14,
            'G' => 14,
            'H' => 16,
            'I' => 12,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                // Title
                $sheet->mergeCells('A1:I1');
                $sheet->mergeCells('A2:I2');
                $sheet->setCellValue('A1', 'Laporan Peminjaman Buku');
                $sheet->setCellValue('A2', 'Periode: ' . $this->start . ' s/d ' . $this->end . ' | Dicetak: ' . now()->format('d/m/Y H:i'));
                $sheet->getStyle('A1')->getFont()->setSize(16)->setBold(true);
                $sheet->getStyle('A1:A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // Logo (optional, placed at A1)
                $logoPath = public_path('images/logo.png');
                if (file_exists($logoPath)) {
                    $drawing = new Drawing();
                    $drawing->setPath($logoPath);
                    $drawing->setHeight(36);
                    $drawing->setCoordinates('A1');
                    $drawing->setWorksheet($sheet);
                    $sheet->getRowDimension(1)->setRowHeight(30);
                }

                // Auto filter + freeze header
                $highestRow = $sheet->getHighestRow();
                $sheet->setAutoFilter('A4:I4');
                $sheet->freezePane('A5');

                // Zebra rows
                for ($r = 5; $r <= $highestRow; $r++) {
                    if ($r % 2 === 0) {
                        $sheet->getStyle('A' . $r . ':I' . $r)
                            ->getFill()->setFillType('solid')->getStartColor()->setRGB('F9FBFF');
                    }
                    // Fill sequential number in column A
                    $sheet->setCellValueExplicit('A' . $r, $r - 4, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
                    $sheet->getStyle('A' . $r)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                }

                // Alignments for columns
                $sheet->getStyle('D5:F' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('G5:G' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('H5:H' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('I5:I' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // Summary row
                $summaryRow = $highestRow + 1;
                $sheet->mergeCells('A' . $summaryRow . ':H' . $summaryRow);
                $sheet->setCellValue('A' . $summaryRow, 'Total Peminjaman: ' . ($highestRow - 4));
                $sheet->setCellValue('I' . $summaryRow, '=SUM(I5:I' . $highestRow . ')');
                $sheet->getStyle('A' . $summaryRow . ':I' . $summaryRow)->getFont()->setBold(true);
                $sheet->getStyle('I' . $summaryRow)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1);

                // Footer info (visible when printed / page layout)
                $sheet->getHeaderFooter()->setOddFooter('&L SIM Perpustakaan &R Hal. &P dari &N');

                // Conditional formatting for Status (column H)
                $statusRange = 'H5:H' . $highestRow;
                $apply = function($text, $bgRgb, $fgRgb = '000000') use ($sheet, $statusRange) {
                    $cond = new Conditional();
                    $cond->setConditionType(Conditional::CONDITION_CONTAINSTEXT)
                        ->setOperatorType(Conditional::OPERATOR_CONTAINSTEXT)
                        ->setText($text);
                    $style = $cond->getStyle();
                    $style->getFill()->setFillType('solid')->getStartColor()->setRGB($bgRgb);
                    $style->getFont()->getColor()->setRGB($fgRgb);
                    $conds = $sheet->getStyle($statusRange)->getConditionalStyles();
                    $conds[] = $cond;
                    $sheet->getStyle($statusRange)->setConditionalStyles($conds);
                };
                $apply('PENDING',   'FEF3C7'); // light amber
                $apply('DIPINJAM',  'DBEAFE'); // light blue
                $apply('DIKEMBALIKAN','D1FAE5'); // light green
                $apply('DITOLAK',   'FEE2E2'); // light red
            },
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'E' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'F' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'I' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED1,
        ];
    }

    public function startCell(): string
    {
        // Headings will start on row 4; title and period go on rows 1-2
        return 'A4';
    }

    public function title(): string
    {
        return 'Detail';
    }
}
