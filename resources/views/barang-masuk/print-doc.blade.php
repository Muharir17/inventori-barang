@php
  header("Content-type: application/vnd.ms-word");
  header("Content-Disposition: attachment;Filename=barang_masuk_".date('Y-m-d').".doc");
  header("Pragma: no-cache");
  header("Expires: 0");
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Laporan Barang Masuk</title>
  <style>
    @page { margin: 18mm 14mm; }   /* margin aman 1 halaman */
    body  { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color:#111827; margin:0; }

    /* Hindari blank page karena elemen fixed + offset negatif */
    .kop {
      border-bottom: 2px solid #111827;
      padding-bottom: 8px;
      margin-bottom: 10px;
    }
    .kop-table { width:100%; border-collapse:collapse; }
    .kop-table td { vertical-align: middle; }
    .logo {
      width: 60px; height: 60px;
      border: 1px dashed #cbd5e1;
      text-align: center;
      line-height: 60px;
      font-size: 10px;
      color: #94a3b8;
    }
    .kop-title { text-align:center; padding: 0 10px; }
    .kop-title .instansi { font-size: 14px; font-weight:700; margin:0; letter-spacing:.3px; }
    .kop-title .unit     { font-size: 12px; font-weight:700; margin:2px 0 0 0; }
    .kop-title .alamat   { font-size: 10px; margin:4px 0 0 0; color:#374151; line-height:1.3; }

    .title { text-align:center; margin: 6px 0 8px 0; }
    .title h2 { font-size: 13px; margin:0; text-transform: uppercase; letter-spacing:.4px; }
    .title .subtitle { font-size: 10px; color:#374151; margin-top:3px; }

    .meta { width:100%; border-collapse:collapse; margin: 6px 0 10px 0; font-size:10px; }
    .meta td { padding: 1px 0; }
    .meta .label { width: 90px; color:#374151; }
    .meta .colon { width: 10px; }
    .meta .value { font-weight:600; }

    table.data { width:100%; border-collapse: collapse; }
    table.data th {
      background:#111827; color:#fff;
      padding:7px 6px; font-size:10px;
      text-transform: uppercase; letter-spacing:.3px;
      border:1px solid #111827;
    }
    table.data td {
      border:1px solid #e5e7eb;
      padding:6px 6px;
      vertical-align: top;
      font-size: 10.5px;
    }
    table.data tr:nth-child(even) td { background:#f9fafb; }
    .text-center { text-align:center; }

    /* Sign area jangan pecah halaman */
    .signature-wrap { margin-top: 14px; page-break-inside: avoid; }
    .sig-table { width:100%; border-collapse:collapse; }
    .sig-table td { width:50%; vertical-align:top; }
    .sig-box { text-align:center; font-size: 11px; }
    .sig-title { margin:0; font-weight:600; }
    .sig-space { height: 50px; } /* ruang tanda tangan */
    .sig-name { margin:0; font-weight:700; text-decoration: underline; }
    .sig-nip  { margin:3px 0 0 0; font-size:10px; color:#374151; }

    .footer {
      margin-top: 10px;
      border-top: 1px solid #e5e7eb;
      padding-top: 6px;
      font-size: 9.5px;
      color:#6b7280;
    }

    /* Paksa 1 halaman: batasi tampilan tabel */
    .limit-note { font-size:9.5px; color:#6b7280; margin-top:6px; }
  </style>
</head>

<body>

  <!-- KOP (tanpa logo dulu) -->
  <div class="kop">
    <table class="kop-table">
      <tr>
        <td style="width:70px;">
          <div class="logo">LOGO</div>
        </td>
        <td class="kop-title">
          <p class="instansi">PEMERINTAH __________</p>
          <p class="unit">DINAS / UNIT __________</p>
          <p class="alamat">Alamat: __________________ • Telp: __________ • Email: __________</p>
        </td>
        <td style="width:70px;"></td>
      </tr>
    </table>
  </div>

  <div class="title">
    <h2>Laporan Barang Masuk</h2>
    <div class="subtitle">Daftar transaksi penerimaan barang</div>
  </div>

  <table class="meta">
    <tr>
      <td class="label">Periode</td><td class="colon">:</td>
      <td class="value">{{ $periode ?? '-' }}</td>
    </tr>
    <tr>
      <td class="label">Dicetak</td><td class="colon">:</td>
      <td class="value">{{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</td>
    </tr>
    <tr>
      <td class="label">Total Data</td><td class="colon">:</td>
      <td class="value">{{ $barangMasuk->count() ?? 0 }}</td>
    </tr>
  </table>

  <table class="data">
    <thead>
      <tr>
        <th style="width:32px;" class="text-center">No</th>
        <th style="width:92px;">Tanggal</th>
        <th style="width:120px;">Sumber Dana</th>
        <th>Pemasok</th>
        <th style="width:140px;">Karyawan</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($barangMasuk->take(15) as $bm)
        <tr>
          <td class="text-center">{{ $loop->iteration }}</td>
          <td>{{ \Carbon\Carbon::parse($bm->tgl_masuk)->translatedFormat('d-m-Y') }}</td>
          <td>{{ $bm->sumber_dana }}</td>
          <td>{{ $bm->pemasok->nama_pemasok ?? '-' }}</td>
          <td>{{ $bm->karyawan->user->name ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center">Data Tidak Ditemukan</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  @if(($barangMasuk->count() ?? 0) > 15)
    <div class="limit-note">
      Catatan: Ditampilkan maksimal 15 baris agar laporan tetap 1 halaman. Total data: {{ $barangMasuk->count() }}.
    </div>
  @endif

  <!-- TANDA TANGAN -->
  <div class="signature-wrap">
    <table class="sig-table">
      <tr>
        <td>
          <div class="sig-box">
            <p class="sig-title">Mengetahui,</p>
            <p class="sig-title">Kepala __________</p>
            <div class="sig-space"></div>
            <p class="sig-name">{{ $ttd_kepala_nama ?? '(Nama Pejabat)' }}</p>
            <p class="sig-nip">NIP. {{ $ttd_kepala_nip ?? '(NIP)' }}</p>
          </div>
        </td>
        <td>
          <div class="sig-box">
            <p class="sig-title">{{ $ttd_kota ?? '__________' }}, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p class="sig-title">Petugas</p>
            <div class="sig-space"></div>
            <p class="sig-name">{{ $ttd_petugas_nama ?? (auth()->user()->name ?? '(Nama)') }}</p>
            <p class="sig-nip">NIP. {{ $ttd_petugas_nip ?? '-' }}</p>
          </div>
        </td>
      </tr>
    </table>
  </div>

  <div class="footer">
    Dokumen dihasilkan oleh sistem.
  </div>

</body>
</html>
