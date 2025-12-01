<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peminjaman Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info table {
            border: none;
        }
        .info td {
            padding: 3px 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #f0f0f0;
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        td {
            border: 1px solid #333;
            padding: 6px;
        }
        .status-pending {
            color: #856404;
            background-color: #fff3cd;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .status-dipinjam {
            color: #004085;
            background-color: #cce5ff;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .status-dikembalikan {
            color: #155724;
            background-color: #d4edda;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .status-ditolak {
            color: #721c24;
            background-color: #f8d7da;
            padding: 2px 6px;
            border-radius: 3px;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #666;
        }
        .summary {
            margin-top: 20px;
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PEMINJAMAN BUKU</h2>
        <h3>SISTEM PERPUSTAKAAN</h3>
    </div>

    <div class="info">
        <table>
            <tr>
                <td style="width: 150px;"><strong>Periode</strong></td>
                <td>: {{ date('d/m/Y', strtotime($tanggal_mulai)) }} - {{ date('d/m/Y', strtotime($tanggal_selesai)) }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Cetak</strong></td>
                <td>: {{ $tanggal_cetak }}</td>
            </tr>
            <tr>
                <td><strong>Total Data</strong></td>
                <td>: {{ $peminjaman->count() }} transaksi</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Nama Peminjam</th>
                <th width="10%">NIM</th>
                <th width="20%">Judul Buku</th>
                <th width="12%">Tgl Pinjam</th>
                <th width="12%">Tgl Wajib Kembali</th>
                <th width="12%">Tgl Kembali</th>
                <th width="14%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $index => $item)
            <tr>
                <td align="center">{{ $index + 1 }}</td>
                <td>{{ $item->user->name ?? '-' }}</td>
                <td>{{ $item->user->nim ?? '-' }}</td>
                <td>{{ $item->buku->judul ?? '-' }}</td>
                <td align="center">
                    @if($item->tanggal_pinjam)
                        {{ date('d/m/Y', strtotime($item->tanggal_pinjam)) }}
                    @elseif($item->created_at)
                        {{ date('d/m/Y', strtotime($item->created_at)) }} *
                    @else
                        -
                    @endif
                </td>
                <td align="center">{{ $item->tanggal_wajib_kembali ? date('d/m/Y', strtotime($item->tanggal_wajib_kembali)) : '-' }}</td>
                <td align="center">{{ $item->tanggal_kembali ? date('d/m/Y', strtotime($item->tanggal_kembali)) : '-' }}</td>
                <td align="center">
                    <span class="status-{{ strtolower($item->status) }}">
                        {{ $item->status }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" align="center">Tidak ada data peminjaman pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <p style="font-size: 10px; font-style: italic; color: #666; margin-top: 5px;">* Tanggal pengajuan untuk status PENDING</p>

    <div class="summary">
        <strong>Ringkasan:</strong><br>
        - Total Pending: {{ $peminjaman->where('status', 'PENDING')->count() }}<br>
        - Total Dipinjam: {{ $peminjaman->where('status', 'DIPINJAM')->count() }}<br>
        - Total Dikembalikan: {{ $peminjaman->where('status', 'DIKEMBALIKAN')->count() }}<br>
        - Total Ditolak: {{ $peminjaman->where('status', 'DITOLAK')->count() }}
    </div>

    <div class="footer">
        Dicetak oleh: {{ Auth::user()->name ?? 'System' }}
    </div>
</body>
</html>
