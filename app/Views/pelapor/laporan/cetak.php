<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Cetak Laporan - <?= esc($laporan['no_tiket']) ?></title>
  <style>
    * { font-family: Arial, sans-serif; font-size: 13px; }
    body { margin: 20px; color: #1a1a1a; }
    .header { text-align: center; border-bottom: 2px solid #1e40af; padding-bottom: 12px; margin-bottom: 20px; }
    .header h2 { margin: 0 0 4px; color: #1e40af; font-size: 18px; }
    .header p  { margin: 0; color: #64748b; font-size: 12px; }
    .section   { margin-bottom: 18px; }
    .section h4 { font-size: 13px; font-weight: bold; color: #1e40af; border-bottom: 1px solid #e2e8f0; padding-bottom: 4px; margin-bottom: 10px; }
    table.info { width: 100%; border-collapse: collapse; }
    table.info td { padding: 5px 8px; vertical-align: top; }
    table.info td:first-child { font-weight: bold; width: 35%; color: #475569; }
    .badge { display: inline-block; padding: 2px 10px; border-radius: 10px; font-size: 12px; font-weight: bold; }
    .badge-menunggu   { background: #fef3c7; color: #92400e; }
    .badge-dijadwalkan{ background: #dbeafe; color: #1e40af; }
    .badge-perbaikan  { background: #fff7ed; color: #9a3412; }
    .badge-selesai    { background: #dcfce7; color: #166534; }
    .badge-ringan  { background: #dcfce7; color: #166534; }
    .badge-sedang  { background: #fef9c3; color: #854d0e; }
    .badge-berat   { background: #fee2e2; color: #991b1b; }
    .riwayat-item  { padding: 6px 0; border-bottom: 1px solid #f1f5f9; }
    .footer { text-align: center; margin-top: 30px; color: #94a3b8; font-size: 11px; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    @media print {
      .no-print { display: none; }
      body { margin: 0; }
    }
  </style>
</head>
<body>
  <div class="no-print" style="margin-bottom:16px;">
    <button onclick="window.print()" style="padding:8px 20px;background:#1e40af;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:13px;">
      🖨 Cetak / Simpan PDF
    </button>
    <button onclick="window.close()" style="padding:8px 16px;background:#f1f5f9;border:none;border-radius:6px;cursor:pointer;margin-left:8px;font-size:13px;">
      ✕ Tutup
    </button>
  </div>

  <div class="header">
    <h2>Sistem Manajemen Laporan Kerusakan</h2>
    <p>Detail Laporan Kerusakan</p>
  </div>

  <div class="section">
    <h4>Informasi Laporan</h4>
    <table class="info">
      <tr><td>No. Tiket</td><td>: <strong><?= esc($laporan['no_tiket']) ?></strong></td></tr>
      <tr><td>Tanggal Laporan</td><td>: <?= date('d M Y H:i', strtotime($laporan['created_at'])) ?></td></tr>
      <tr><td>Pelapor</td><td>: <?= esc($laporan['nama_pelapor']) ?></td></tr>
      <tr><td>Status</td>
        <td>: <?php
          $statusLabelMap = [
            'menunggu_verifikasi' => ['Menunggu Verifikasi','badge-menunggu'],
            'dijadwalkan'         => ['Dijadwalkan','badge-dijadwalkan'],
            'dalam_perbaikan'     => ['Dalam Perbaikan','badge-perbaikan'],
            'selesai_diperbaiki'  => ['Selesai Diperbaiki','badge-selesai'],
            'laporan_selesai'     => ['Laporan Selesai','badge-selesai'],
            'ditolak'             => ['Ditolak','badge-berat'],
          ];
          [$slbl, $scls] = $statusLabelMap[$laporan['status']] ?? [ucfirst($laporan['status']), ''];
        ?>
        <span class="badge <?= $scls ?>"><?= $slbl ?></span></td>
      </tr>
    </table>
  </div>

  <div class="section">
    <h4>Detail Aset</h4>
    <table class="info">
      <tr><td>Nama Aset</td><td>: <?= esc($laporan['nama_aset']) ?></td></tr>
      <tr><td>Lokasi</td><td>: <?= esc($laporan['nama_lokasi']) ?></td></tr>
      <tr><td>Unit</td><td>: <?= esc($laporan['nama_unit']) ?></td></tr>
    </table>
  </div>

  <div class="section">
    <h4>Detail Kerusakan</h4>
    <table class="info">
      <tr>
        <td>Kategori Kerusakan</td>
        <td>: <?php
          $katCls = ['Ringan'=>'badge-ringan','Sedang'=>'badge-sedang','Berat'=>'badge-berat'];
          $kl     = $laporan['kategori_label'] ?? '-';
          $kcls   = $katCls[$kl] ?? '';
        ?><span class="badge <?= $kcls ?>"><?= $kl ?></span></td>
      </tr>
      <tr><td>Deskripsi</td><td>: <?= nl2br(esc($laporan['deskripsi'])) ?></td></tr>
    </table>
  </div>

  <?php if (!empty($laporan['tanggal_jadwal']) || !empty($laporan['nama_teknisi'])): ?>
  <div class="section">
    <h4>Informasi Penjadwalan</h4>
    <table class="info">
      <?php if (!empty($laporan['tanggal_jadwal'])): ?>
      <tr><td>Tanggal Jadwal</td><td>: <?= date('d M Y', strtotime($laporan['tanggal_jadwal'])) ?></td></tr>
      <?php endif; ?>
      <?php if (!empty($laporan['nama_teknisi'])): ?>
      <tr><td>Teknisi</td><td>: <?= esc($laporan['nama_teknisi']) ?></td></tr>
      <?php endif; ?>
    </table>
  </div>
  <?php endif; ?>

  <?php if ($perbaikan): ?>
  <div class="section">
    <h4>Hasil Perbaikan</h4>
    <table class="info">
      <tr><td>Tindakan</td><td>: <?= nl2br(esc($perbaikan['catatan'] ?? '-')) ?></td></tr>
      <?php if (!empty($perbaikan['tgl_selesai'])): ?>
      <tr><td>Tanggal Selesai</td><td>: <?= date('d M Y H:i', strtotime($perbaikan['tgl_selesai'])) ?></td></tr>
      <?php endif; ?>
    </table>
  </div>
  <?php endif; ?>

  <div class="section">
    <h4>Riwayat Status</h4>
    <?php foreach ($riwayat as $r): ?>
    <div class="riwayat-item">
      <strong><?php
        $rl = $statusLabelMap[$r['status']] ?? [ucfirst(str_replace('_',' ',$r['status'])),''];
        echo $rl[0];
      ?></strong>
      — <?= date('d M Y H:i', strtotime($r['created_at'])) ?>
      <?php if (!empty($r['catatan'])): ?>
        <br><span style="color:#64748b;"><?= esc($r['catatan']) ?></span>
      <?php endif; ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="footer">
    Dicetak pada <?= date('d M Y H:i') ?> | Sistem Manajemen Laporan Kerusakan
  </div>
</body>
</html>
