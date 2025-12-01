<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanExport;

class LaporanController extends Controller
{
    /**
     * Display the laporan form with filters.
     * Tampilkan form filter (tanggal mulai, tanggal selesai)
     */
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);

        // Filter berdasarkan tanggal (gunakan created_at untuk PENDING, tanggal_pinjam untuk yang sudah disetujui)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->where(function($q) use ($request) {
                $q->whereBetween('tanggal_pinjam', [$request->start_date, $request->end_date])
                  ->orWhereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
            });
        } elseif ($request->filled('start_date')) {
            $query->where(function($q) use ($request) {
                $q->where('tanggal_pinjam', '>=', $request->start_date)
                  ->orWhere('created_at', '>=', $request->start_date . ' 00:00:00');
            });
        } elseif ($request->filled('end_date')) {
            $query->where(function($q) use ($request) {
                $q->where('tanggal_pinjam', '<=', $request->end_date)
                  ->orWhere('created_at', '<=', $request->end_date . ' 23:59:59');
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->get();

        return view('admin.laporan.index', [
            'peminjaman' => $peminjaman,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'status' => $request->status,
        ]);
    }

    /**
     * Export laporan to PDF.
     * Ambil data, kirim ke view Blade khusus, gunakan DomPDF untuk stream PDF
     */
    public function exportPDF(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ]);

        // Ambil data peminjaman berdasarkan rentang tanggal (termasuk PENDING berdasarkan created_at)
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->where(function($q) use ($validated) {
                $q->whereBetween('tanggal_pinjam', [
                    $validated['tanggal_mulai'],
                    $validated['tanggal_selesai']
                ])
                ->orWhereBetween('created_at', [
                    $validated['tanggal_mulai'] . ' 00:00:00',
                    $validated['tanggal_selesai'] . ' 23:59:59'
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Data untuk view PDF
        $data = [
            'peminjaman' => $peminjaman,
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'tanggal_cetak' => now()->format('d/m/Y H:i:s'),
        ];

        // Load view dan generate PDF menggunakan DomPDF
        $pdf = Pdf::loadView('admin.laporan.laporan_pdf', $data);
        
        // Set paper size dan orientation
        $pdf->setPaper('a4', 'landscape');

        // Generate filename dengan tanggal
        $filename = 'laporan_peminjaman_' . 
                    date('Y-m-d', strtotime($validated['tanggal_mulai'])) . '_' . 
                    date('Y-m-d', strtotime($validated['tanggal_selesai'])) . '.pdf';

        // Stream PDF (tampil di browser)
        return $pdf->stream($filename);
        
        // Atau gunakan download() untuk langsung download
        // return $pdf->download($filename);
    }

    /**
     * Export laporan to styled Excel (HTML .xls)
     * Uses an HTML table with inline styles so Excel opens with formatting
     * without requiring external packages.
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $rows = Peminjaman::with(['user', 'buku'])
            ->where(function($q) use ($validated) {
                $q->whereBetween('tanggal_pinjam', [
                    $validated['tanggal_mulai'],
                    $validated['tanggal_selesai']
                ])
                ->orWhereBetween('created_at', [
                    $validated['tanggal_mulai'] . ' 00:00:00',
                    $validated['tanggal_selesai'] . ' 23:59:59'
                ]);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'laporan_peminjaman_' .
            date('Y-m-d', strtotime($validated['tanggal_mulai'])) . '_' .
            date('Y-m-d', strtotime($validated['tanggal_selesai'])) . '.xls';

        return response()->streamDownload(function() use ($rows) {
            $styles = '
                <style>
                    table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; }
                    th, td { border: 1px solid #d1d5db; padding: 8px; }
                    thead th { background: #f3f4f6; font-weight: bold; text-align: center; }
                    .text-center { text-align: center; }
                    .text-right { text-align: right; }
                </style>';

            echo '<html><head><meta charset="UTF-8">' . $styles . '</head><body>';
            echo '<table>';            
            echo '<colgroup>
                    <col style="width:40px" />
                    <col style="width:190px" />
                    <col style="width:220px" />
                    <col style="width:120px" />
                    <col style="width:120px" />
                    <col style="width:120px" />
                    <col style="width:90px" />
                    <col style="width:110px" />
                    <col style="width:90px" />
                </colgroup>';
            echo '<thead><tr>';
            foreach (["No","Nama Peminjam","Judul Buku","Tanggal Pinjam","Wajib Kembali","Tanggal Kembali","Durasi (hari)","Status","Denda"] as $h) {
                echo '<th>' . htmlspecialchars($h) . '</th>';
            }
            echo '</tr></thead><tbody>';

            $i = 1;
            foreach ($rows as $r) {
                $tp = $r->tanggal_pinjam ? \Carbon\Carbon::parse($r->tanggal_pinjam)->format('Y-m-d') : '';
                $tw = $r->tanggal_wajib_kembali ? \Carbon\Carbon::parse($r->tanggal_wajib_kembali)->format('Y-m-d') : '';
                $tk = $r->tanggal_kembali ? \Carbon\Carbon::parse($r->tanggal_kembali)->format('Y-m-d') : '';
                $durasi = ($r->tanggal_pinjam && $r->tanggal_kembali)
                    ? \Carbon\Carbon::parse($r->tanggal_pinjam)->diffInDays(\Carbon\Carbon::parse($r->tanggal_kembali))
                    : '';

                echo '<tr>';
                echo '<td class="text-center">' . $i++ . '</td>';
                echo '<td>' . htmlspecialchars(optional($r->user)->name) . '</td>';
                echo '<td>' . htmlspecialchars(optional($r->buku)->judul) . '</td>';
                echo '<td style="mso-number-format:\\@">' . $tp . '</td>';
                echo '<td style="mso-number-format:\\@">' . $tw . '</td>';
                echo '<td style="mso-number-format:\\@">' . $tk . '</td>';
                echo '<td class="text-center">' . $durasi . '</td>';
                echo '<td class="text-center">' . htmlspecialchars($r->status) . '</td>';
                echo '<td class="text-right">' . (int)($r->denda ?? 0) . '</td>';
                echo '</tr>';
            }
            echo '</tbody></table></body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            ]);
        }

        /**
         * Export laporan to native XLSX via Laravel Excel (requires maatwebsite/excel)
         */
    public function exportExcelXlsx(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // Fallback gracefully when package not installed
        if (!interface_exists(\Maatwebsite\Excel\Concerns\FromCollection::class)) {
            // Use HTML .xls fallback export if Laravel Excel is unavailable
            return $this->exportExcel($request);
        }

        $filename = 'laporan_peminjaman_' .
            date('Y-m-d', strtotime($validated['tanggal_mulai'])) . '_' .
            date('Y-m-d', strtotime($validated['tanggal_selesai'])) . '.xlsx';

        return Excel::download(new PeminjamanExport(
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai'],
            $request->input('status')
        ), $filename);
    }
}
