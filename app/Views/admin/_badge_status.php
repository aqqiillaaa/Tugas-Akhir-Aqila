<?php
$map = [
  'menunggu_verifikasi' => ['Menunggu Verifikasi', 'badge-menunggu'],
  'dijadwalkan' => ['Dijadwalkan', 'badge-diverifikasi'],
  'diverifikasi' => ['Dijadwalkan', 'badge-diverifikasi'],
  'ditolak' => ['Ditolak', 'badge-ditolak'],
  'ditugaskan' => ['Dijadwalkan', 'badge-diverifikasi'],
  'dalam_perbaikan' => ['Dalam Perbaikan', 'badge-perbaikan'],
  'selesai_diperbaiki' => ['Selesai Diperbaiki', 'badge-selesai-diperbaiki'],
  'laporan_selesai' => ['Laporan Selesai', 'badge-selesai'],
  'selesai' => ['Laporan Selesai', 'badge-selesai'],
];
$s = $status ?? '';
[$label, $cls] = $map[$s] ?? [ucfirst(str_replace('_', ' ', $s)), 'badge-secondary'];
// Jika id disertakan, bungkus dengan wrapper agar JS AJAX dapat update badge secara langsung
if (!empty($id)) {
  echo '<span id="status-badge-' . (int) $id . '">';
}
?>
<span class="badge <?= $cls ?>" style="font-size:.75rem;"><?= $label ?></span>
<?php if (!empty($id)) {
  echo '</span>';
} ?>