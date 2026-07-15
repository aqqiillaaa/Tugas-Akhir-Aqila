/**
 * admin-jadwal-laporan.js
 *
 * Script AJAX untuk fitur inline update tanggal jadwal pada tabel manajemen laporan.
 * - Status "menunggu_verifikasi" → otomatis berubah ke "dijadwalkan" saat tanggal diisi
 * - Status "dijadwalkan" → perbarui jadwal tanpa ubah status
 *
 * Digunakan bersama kelas CSS:
 *   - .input-jadwal       → input date dengan data-id dan data-tiket
 *   - #status-badge-{id}  → wrapper badge status per baris
 *
 * Endpoint: POST /admin/laporan/update-jadwal/{id}
 * Headers : X-Requested-With: XMLHttpRequest
 */

(function () {
  'use strict';

  // BASE_URL di-set via window.BASE_URL dari layout utama (layouts/main.php)
  var BASE_URL = (typeof window.BASE_URL !== 'undefined')
    ? window.BASE_URL.replace(/\/$/, '')
    : '';

  // ─── Inisialisasi setelah DOM siap ──────────────────────────────────────────
  document.addEventListener('DOMContentLoaded', function () {
    // Hanya pasang listener pada input dengan kelas input-jadwal yang TIDAK memiliki
    // kelas input-tanggal-jadwal (yang sudah ditangani oleh modal jadwal-cepat)
    document.querySelectorAll('.input-jadwal:not(.input-tanggal-jadwal)').forEach(function (input) {
      input.addEventListener('change', handleJadwalChange);
    });
  });

  // ─── Handler perubahan tanggal ───────────────────────────────────────────────
  function handleJadwalChange() {
    var input = this;
    var id = input.dataset.id;
    var tiket = input.dataset.tiket || 'Tiket #' + id;
    var tanggalJadwal = input.value;

    if (!id || !tanggalJadwal) return;

    // Disable sementara agar tidak double-submit
    input.disabled = true;
    input.style.opacity = '0.6';

    var csrfToken = getCsrfToken();
    var csrfName = getCsrfName();

    var body = 'tanggal_jadwal=' + encodeURIComponent(tanggalJadwal);
    if (csrfName && csrfToken) {
      body += '&' + encodeURIComponent(csrfName) + '=' + encodeURIComponent(csrfToken);
    }

    fetch(BASE_URL + '/admin/laporan/update-jadwal/' + id, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: body,
    })
      .then(function (res) {
        // Perbarui CSRF token dari header jika ada (CI4 Regenerate)
        var newToken = res.headers.get('X-CSRF-TOKEN');
        if (newToken) {
          var meta = document.querySelector('meta[name="csrf-token"]');
          if (meta) meta.setAttribute('content', newToken);
        }
        return res.json();
      })
      .then(function (data) {
        if (data.success) {
          updateBadge(id, data.label_status, data.class_status);
          // Perbarui tampilan input sesuai status baru
          if (data.status_baru === 'dijadwalkan') {
            input.style.border = '1px dashed #38bdf8';
            input.style.background = '#f0f9ff';
          }
          showToast('success', data.message);
        } else {
          showToast('error', data.message || 'Gagal menyimpan jadwal');
          input.value = '';
        }
      })
      .catch(function () {
        showToast('error', 'Terjadi kesalahan jaringan. Coba lagi.');
        input.value = '';
      })
      .finally(function () {
        input.disabled = false;
        input.style.opacity = '1';
      });
  }

  // ─── Update badge status di tabel ─────────────────────────────────────────────
  function updateBadge(id, labelStatus, classStatus) {
    var el = document.getElementById('status-badge-' + id);
    if (!el) return;
    // Konversi Bootstrap class_status ke class badge aplikasi
    var badgeClassMap = {
      'warning': 'badge-menunggu',
      'info': 'badge-diverifikasi',
      'primary': 'badge-diverifikasi',
      'secondary': 'badge-perbaikan',
      'success': 'badge-selesai',
      'danger': 'badge-ditolak',
    };
    var badgeCls = badgeClassMap[classStatus] || 'badge-secondary';
    el.innerHTML = '<span class="badge ' + badgeCls + '" style="font-size:.75rem;">' + labelStatus + '</span>';
  }

  // ─── Helper CSRF (CI4 default meta tag) ───────────────────────────────────────
  function getCsrfToken() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : null;
  }
  function getCsrfName() {
    var meta = document.querySelector('meta[name="csrf-name"]');
    return meta ? meta.getAttribute('content') : 'csrf_token';
  }

  // ─── Notifikasi toast (SweetAlert2 → Toastr → alert biasa) ───────────────────
  function showToast(type, message) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        icon: type === 'success' ? 'success' : 'error',
        title: message,
        timer: 2500,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
      });
    } else if (typeof toastr !== 'undefined') {
      toastr[type](message);
    } else {
      alert((type === 'success' ? '✓ ' : '✗ ') + message);
    }
  }

})();
