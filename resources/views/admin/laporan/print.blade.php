<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Laporan Keuangan AlloCuan — {{ now()->year }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; font-size: 12px; color: #1a1a1a; background: white; padding: 30px; }

        .header { border-bottom: 3px solid #059669; padding-bottom: 20px; margin-bottom: 24px; }
        .header-top { display: flex; justify-content: space-between; align-items: flex-start; }
        .logo-area h1 { font-size: 28px; font-weight: 900; color: #059669; letter-spacing: -1px; }
        .logo-area p { font-size: 11px; color: #6b7280; margin-top: 2px; }
        .print-info { text-align: right; font-size: 11px; color: #6b7280; }
        .print-info strong { color: #1a1a1a; }

        .doc-title { margin-top: 16px; }
        .doc-title h2 { font-size: 18px; font-weight: 800; color: #1a1a1a; }
        .doc-title p { font-size: 11px; color: #6b7280; margin-top: 2px; }

        .summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
        .summary-card { border: 1.5px solid #e5e7eb; border-radius: 8px; padding: 14px; }
        .summary-card .label { font-size: 10px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; }
        .summary-card .value { font-size: 16px; font-weight: 900; color: #059669; margin-top: 4px; }
        .summary-card .sub { font-size: 10px; color: #9ca3af; margin-top: 2px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        thead tr { background-color: #059669; }
        thead th { color: white; text-align: left; padding: 10px 12px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
        thead th:not(:first-child) { text-align: right; }
        tbody tr { border-bottom: 1px solid #f3f4f6; }
        tbody tr:nth-child(even) { background-color: #f9fafb; }
        tbody td { padding: 9px 12px; font-size: 11px; color: #374151; }
        tbody td:not(:first-child) { text-align: right; }
        tfoot tr { background-color: #f0fdf4; border-top: 2px solid #059669; }
        tfoot td { padding: 10px 12px; font-size: 12px; font-weight: 900; color: #065f46; }
        tfoot td:not(:first-child) { text-align: right; }

        .footer { border-top: 1.5px solid #e5e7eb; padding-top: 16px; display: flex; justify-content: space-between; align-items: center; }
        .footer p { font-size: 10px; color: #9ca3af; }
        .signature { text-align: right; }
        .signature .line { border-bottom: 1px solid #1a1a1a; width: 160px; margin: 40px 0 4px auto; }
        .signature p { font-size: 10px; color: #6b7280; }

        .badge-ada { background: #d1fae5; color: #065f46; padding: 2px 8px; border-radius: 20px; font-size: 10px; font-weight: 700; }
        .badge-none { background: #f3f4f6; color: #6b7280; padding: 2px 8px; border-radius: 20px; font-size: 10px; }
        .badge-upcoming { color: #9ca3af; font-size: 10px; }

        @media print {
            body { padding: 15px; }
            @page { margin: 1cm; size: A4; }
        }
    </style>
</head>
<body>

    {{-- HEADER --}}
    <div class="header">
        <div class="header-top">
            <div class="logo-area">
                <h1>AlloCuan</h1>
                <p>Sistem Otomasi Manajemen Stok & Order</p>
            </div>
            <div class="print-info">
                <p>Dicetak pada: <strong>{{ now()->translatedFormat('d F Y, H:i') }}</strong></p>
                <p>Periode: <strong>Januari — Desember {{ now()->year }}</strong></p>
                <p>Dicetak oleh: <strong>{{ auth()->user()->name ?? 'Admin' }}</strong></p>
            </div>
        </div>
        <div class="doc-title">
            <h2>LAPORAN KEUANGAN TAHUNAN</h2>
            <p>Rekap Penjualan & Pendapatan Tahun {{ now()->year }}</p>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="summary-grid">
        <div class="summary-card">
            <p class="label">Total Penjualan</p>
            <p class="value">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
            <p class="sub">Semua pesanan lunas</p>
        </div>
        <div class="summary-card">
            <p class="label">Barang Terjual</p>
            <p class="value" style="color:#1d4ed8;">{{ number_format($totalBarangTerjual, 0, ',', '.') }} unit</p>
            <p class="sub">Total unit produk</p>
        </div>
        <div class="summary-card">
            <p class="label">Pendapatan Kotor</p>
            <p class="value" style="color:#1a1a1a;">Rp {{ number_format($pendapatanKotor, 0, ',', '.') }}</p>
            <p class="sub">Sebelum biaya modal</p>
        </div>
        <div class="summary-card">
            <p class="label">Est. Laba Bersih</p>
            <p class="value" style="color:#d97706;">Rp {{ number_format($perkiraanLaba, 0, ',', '.') }}</p>
            <p class="sub">Margin estimasi 35%</p>
        </div>
    </div>

    {{-- TABEL BULANAN --}}
    <table>
        <thead>
            <tr>
                <th>Bulan</th>
                <th>Jumlah Pesanan</th>
                <th>Total Penjualan</th>
                <th>Est. Laba Bersih</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporanBulanan as $index => $laporan)
                <tr>
                    <td><strong>{{ $laporan['bulan'] }}</strong></td>
                    <td>{{ $laporan['pesanan'] }} pesanan</td>
                    <td>
                        @if($laporan['total'] > 0)
                            Rp {{ number_format($laporan['total'], 0, ',', '.') }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($laporan['total'] > 0)
                            Rp {{ number_format((int)($laporan['total'] * 0.35), 0, ',', '.') }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if($index > now()->month - 1)
                            <span class="badge-upcoming">Belum Tiba</span>
                        @elseif($laporan['total'] > 0)
                            <span class="badge-ada">Ada Transaksi</span>
                        @else
                            <span class="badge-none">Tidak Ada</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td>TOTAL {{ now()->year }}</td>
                <td>{{ array_sum(array_column($laporanBulanan, 'pesanan')) }} pesanan</td>
                <td>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($perkiraanLaba, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        <div>
            <p>© {{ now()->year }} AlloCuan — Dokumen ini digenerate otomatis oleh sistem</p>
            <p style="margin-top:4px;">Laporan ini bersifat rahasia dan hanya untuk keperluan internal bisnis</p>
        </div>
        <div class="signature">
            <div class="line"></div>
            <p>{{ auth()->user()->name ?? 'Administrator' }}</p>
            <p>Administrator AlloCuan</p>
        </div>
    </div>

</body>

{{-- Auto print saat halaman terbuka --}}
<script>
    window.onload = function () {
        window.print();
    };
</script>

</html>