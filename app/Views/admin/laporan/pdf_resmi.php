<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan <?= esc($laporan['no_tiket']) ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
        }

        .header small {
            font-size: 11px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .info-table td {
            padding: 5px;
            vertical-align: top;
        }

        .label {
            width: 150px;
            font-weight: bold;
        }

        .section-title {
            font-weight: bold;
            margin: 10px 0 5px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
        }

        .box {
            border: 1px solid #000;
            padding: 8px;
            margin-bottom: 10px;
        }

        .timeline {
            font-size: 11px;
        }

        .foto img {
            width: 120px;
            height: auto;
            margin-right: 5px;
            margin-bottom: 5px;
            border: 1px solid #ddd;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <h2>UNIT PENUNJANG AKADEMIK PERAWATAN DAN PERBAIKAN</h2>
    <small>Laporan Kerusakan Aset / Perbaikan Sistem</small>
</div>

<!-- INFO LAPORAN -->
<table class="info-table">
    <tr>
        <td class="label">No Tiket</td>
        <td>: <?= esc($laporan['no_tiket']) ?></td>
    </tr>
    <tr>
        <td class="label">Pelapor</td>
        <td>: <?= esc($laporan['nama_pelapor']) ?></td>
    </tr>
    <tr>
        <td class="label">Tanggal Laporan</td>
        <td>: <?= date('d M Y H:i', strtotime($laporan['created_at'])) ?></td>
    </tr>
    <tr>
        <td class="label">Lokasi</td>
        <td>: <?= esc($laporan['nama_lokasi']) ?></td>
    </tr>
    <tr>
        <td class="label">Unit</td>
        <td>: <?= esc($laporan['nama_unit']) ?></td>
    </tr>
    <tr>
        <td class="label">Aset</td>
        <td>: <?= esc($laporan['nama_aset']) ?></td>
    </tr>
    <tr>
        <td class="label">Teknisi</td>
        <td>: <?= esc($laporan['nama_teknisi'] ?? '-') ?></td>
    </tr>
    <tr>
        <td class="label">Status</td>
        <td>: <?= esc($laporan['status']) ?></td>
    </tr>
</table>

<!-- JUDUL -->
<div class="section-title">Judul Laporan</div>
<div class="box">
    <?= esc($laporan['judul']) ?>
</div>

<!-- DESKRIPSI -->
<div class="section-title">Deskripsi Kerusakan</div>
<div class="box">
    <?= nl2br(esc($laporan['deskripsi'])) ?>
</div>


    <!-- RIWAYAT -->
<div class="section-title">Riwayat Status</div>
<div class="box timeline">
    <?php foreach ($riwayat as $r): ?>
        • <?= esc($r['status']) ?> - <?= esc($r['keterangan'] ?? '-') ?><br>
        <small><?= date('d M Y H:i', strtotime($r['created_at'])) ?></small><br><br>
    <?php endforeach; ?>
</div>

<!-- FOOTER -->
<div class="footer">
    Palembang, <?= date('d M Y') ?><br><br><br>
    <b>Admin Sistem</b>
</div>

</body>
</html>