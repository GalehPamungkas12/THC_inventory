<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Peminjaman - {{ $periode }}</title>
  <style>
    @page { margin: 24px 28px; }
    body   { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
    h2     { margin: 0 0 6px 0; }
    .muted { color: #555; font-size: 11px; }
    .summary { margin: 10px 0 16px; }
    table  { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #999; padding: 6px 8px; }
    th     { background: #efefef; text-transform: uppercase; font-size: 11px; }
    .right { text-align: right; }
    .center{ text-align: center; }
    .badge  { padding: 2px 6px; border-radius: 4px; font-size: 11px; display: inline-block;}
    .bg-warning { background: #ffe08a; }
    .bg-info    { background: #bee3f8; }
    .bg-success { background: #c6f6d5; }
    .bg-secondary{ background: #e2e8f0; }
    footer { position: fixed; bottom: -5px; left: 0; right: 0; text-align: right; font-size: 10px; color: #666; }
  </style>
</head>
<body>

  <h2>Laporan Peminjaman Barang</h2>
  <div class="muted">Periode: <strong>{{ $periode }}</strong></div>

  <div class="summary">
    <table style="width: 50%;">
      <tr>
        <td>Total Transaksi</td>
        <td class="right">{{ number_format($totalPeminjaman) }}</td>
      </tr>
      <tr>
        <td>Total Peminjam</td>
        <td class="right">{{ number_format($totalPeminjam) }}</td>
      </tr>
      <tr>
        <td>Tanggal Cetak</td>
        <td class="right">{{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</td>
      </tr>
    </table>
  </div>

  <table>
    <thead>
      <tr>
        <th style="width:28px;">No</th>
        <th>Peminjam (Email)</th>
        <th>Nama Barang</th>
        <th>Kode Barang</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Status</th>
        <th>Dibuat Oleh</th>
      </tr>
    </thead>
    <tbody>
      @forelse($loans as $i => $row)
        <tr>
          <td class="center">{{ $i+1 }}</td>
          <td>{{ $row->peminjam }}</td>
          <td>{{ $row->name }}</td>
          <td>{{ $row->kode_barang }}</td>
          <td class="center">{{ \Carbon\Carbon::parse($row->tanggal_pinjam)->format('d/m/Y') }}</td>
          <td class="center">
            {{ $row->tanggal_kembali ? \Carbon\Carbon::parse($row->tanggal_kembali)->format('d/m/Y') : '-' }}
          </td>
          <td class="center">
            @php
              $badge = 'bg-secondary'; 
              if ($row->tersedia === 'ya') $badge = 'bg-warning';
              elseif ($row->tersedia === 'tidak') $badge = 'bg-info';
              elseif ($row->tersedia === 'selesai') $badge = 'bg-success';
            @endphp
            <span class="badge {{ $badge }}">{{ ucfirst($row->status ?? '-') }}</span>
          </td>
          <td>{{ optional($row->user)->name ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="8" class="center">Tidak ada data pada periode ini.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <footer>
    Dicetak otomatis oleh sistem &middot; {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}
  </footer>
</body>
</html>
