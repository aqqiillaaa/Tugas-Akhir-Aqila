<?php

/**
 * Helper: upapp_helper
 * Fungsi utilitas umum untuk Sistem UPAPP
 */

// -------------------------------------------------------------------------
// Nomor Tiket
// -------------------------------------------------------------------------

/**
 * Generate nomor tiket laporan otomatis.
 * Format: LPR-YYYYMMDD-XXXX
 */
if (! function_exists('generate_no_tiket')) {
    function generate_no_tiket(): string
    {
        $db     = \Config\Database::connect();
        $tanggal = date('Ymd');
        $prefix  = 'LPR-' . $tanggal . '-';

        $row = $db->table('laporan')
                  ->select('no_tiket')
                  ->like('no_tiket', $prefix, 'after')
                  ->orderBy('no_tiket', 'DESC')
                  ->limit(1)
                  ->get()
                  ->getRowArray();

        $urutan = 1;
        if ($row) {
            $last   = (int) substr($row['no_tiket'], -4);
            $urutan = $last + 1;
        }

        return $prefix . str_pad($urutan, 4, '0', STR_PAD_LEFT);
    }
}

// -------------------------------------------------------------------------
// Upload File
// -------------------------------------------------------------------------

/**
 * Upload single file gambar.
 *
 * @param  string $fieldName  nama field file di form
 * @param  string $folder     folder tujuan relatif dari public/uploads/
 * @param  int    $maxSize    ukuran maks dalam KB (default 2048 = 2 MB)
 * @return string|false       nama file yang disimpan, atau false jika gagal
 */
if (! function_exists('upload_gambar')) {
    function upload_gambar(string $fieldName, string $folder, int $maxSize = 2048)
    {
        $request = \Config\Services::request();
        $file    = $request->getFile($fieldName);

        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return false;
        }

        $ext     = $file->getClientExtension();
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (! in_array(strtolower($ext), $allowed)) {
            return false;
        }

        if ($file->getSizeByUnit('kb') > $maxSize) {
            return false;
        }

        $newName = $file->getRandomName();
        $dest    = ROOTPATH . 'public/uploads/' . trim($folder, '/');

        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $file->move($dest, $newName);
        return $newName;
    }
}

/**
 * Upload beberapa file sekaligus (array input).
 *
 * @param  string $fieldName  nama field file (input[multiple])
 * @param  string $folder     subfolder di public/uploads/
 * @param  int    $maxFiles   jumlah file maks
 * @return array              array nama file berhasil diupload
 */
if (! function_exists('upload_multiple_gambar')) {
    function upload_multiple_gambar(string $fieldName, string $folder, int $maxFiles = 5): array
    {
        $request = \Config\Services::request();
        $files   = $request->getFiles();
        $result  = [];

        if (empty($files[$fieldName])) {
            return $result;
        }

        foreach (array_slice($files[$fieldName], 0, $maxFiles) as $file) {
            if ($file->isValid() && ! $file->hasMoved()) {
                $newName = $file->getRandomName();
                $dest    = ROOTPATH . 'public/uploads/' . trim($folder, '/');

                if (! is_dir($dest)) {
                    mkdir($dest, 0755, true);
                }

                $file->move($dest, $newName);
                $result[] = $newName;
            }
        }

        return $result;
    }
}

// -------------------------------------------------------------------------
// Status & Prioritas
// -------------------------------------------------------------------------

/**
 * Kembalikan label teks status laporan dalam Bahasa Indonesia.
 */
if (! function_exists('status_label')) {
    function status_label(string $status): string
    {
        $map = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diverifikasi'        => 'Diverifikasi',
            'ditolak'             => 'Ditolak',
            'ditugaskan'          => 'Ditugaskan',
            'dalam_perbaikan'     => 'Dalam Perbaikan',
            'selesai'             => 'Selesai',
        ];
        return $map[$status] ?? ucfirst(str_replace('_', ' ', $status));
    }
}

/**
 * Kembalikan label kondisi aset.
 */
if (! function_exists('kondisi_label')) {
    function kondisi_label(string $kondisi): string
    {
        $map = [
            'baik'            => 'Baik',
            'rusak_ringan'    => 'Rusak Ringan',
            'rusak_sedang'    => 'Rusak Sedang',
            'rusak_berat'     => 'Rusak Berat',
            'dalam_perbaikan' => 'Dalam Perbaikan',
        ];
        return $map[$kondisi] ?? ucfirst(str_replace('_', ' ', $kondisi));
    }
}

/**
 * Kembalikan label prioritas.
 */
if (! function_exists('prioritas_label')) {
    function prioritas_label(?string $prioritas): string
    {
        if (! $prioritas) return '-';
        return ucfirst($prioritas);
    }
}

// -------------------------------------------------------------------------
// Format
// -------------------------------------------------------------------------

/**
 * Format tanggal ke Bahasa Indonesia.
 * Contoh: 07 Juni 2026
 */
if (! function_exists('tgl_indonesia')) {
    function tgl_indonesia(?string $date, bool $withTime = false): string
    {
        if (! $date) return '-';

        $bulan = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember',
        ];

        $ts  = strtotime($date);
        $str = (int) date('d', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);

        if ($withTime) {
            $str .= ' ' . date('H:i', $ts);
        }

        return $str;
    }
}

/**
 * Potong teks lebih dari $length karakter dan tambahkan '…'.
 */
if (! function_exists('truncate_text')) {
    function truncate_text(?string $text, int $length = 80): string
    {
        if (! $text) return '';
        return mb_strlen($text) > $length
            ? mb_substr($text, 0, $length) . '…'
            : $text;
    }
}

// -------------------------------------------------------------------------
// Notifikasi
// -------------------------------------------------------------------------

/**
 * Buat notifikasi baru ke database.
 *
 * Kolom sesuai skema tabel `notifikasi`:
 *   id_pengguna  = penerima notifikasi
 *   id_referensi = id_laporan atau id_stok terkait (opsional)
 *   tipe         = ENUM('laporan_baru','stok_minimum','pekerjaan_selesai',
 *                        'status_berubah','ditolak','ditugaskan')
 *
 * @param  int|null $idPengguna  ID pengguna penerima; NULL = kirim ke semua admin
 * @param  string   $judul
 * @param  string   $pesan
 * @param  string   $tipe        Jenis notifikasi (harus ada di ENUM)
 * @param  int|null $idReferensi ID referensi laporan atau stok
 */
if (! function_exists('kirim_notifikasi')) {
    function kirim_notifikasi(
        ?int    $idPengguna,
        string  $judul,
        string  $pesan,
        string  $tipe         = 'laporan_baru',
        ?int    $idReferensi  = null
    ): void {
        $db = \Config\Database::connect();

        if ($idPengguna === null) {
            // Kirim ke semua admin aktif
            $admins = $db->table('pengguna')
                         ->where('role', 'admin')
                         ->where('status', 'aktif')
                         ->get()
                         ->getResultArray();

            foreach ($admins as $admin) {
                $db->table('notifikasi')->insert([
                    'id_pengguna'  => $admin['id'],
                    'judul'        => $judul,
                    'pesan'        => $pesan,
                    'tipe'         => $tipe,
                    'id_referensi' => $idReferensi,
                    'is_read'      => 0,
                    'created_at'   => date('Y-m-d H:i:s'),
                ]);
            }
        } else {
            $db->table('notifikasi')->insert([
                'id_pengguna'  => $idPengguna,
                'judul'        => $judul,
                'pesan'        => $pesan,
                'tipe'         => $tipe,
                'id_referensi' => $idReferensi,
                'is_read'      => 0,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }
    }
}

/**
 * Hitung total notifikasi belum dibaca milik pengguna.
 *
 * Menggunakan kolom `id_pengguna` sesuai skema tabel `notifikasi`.
 */
if (! function_exists('hitung_notifikasi')) {
    function hitung_notifikasi(?int $idPengguna): int
    {
        if (! $idPengguna) return 0;

        $db = \Config\Database::connect();
        return (int) $db->table('notifikasi')
                        ->where('id_pengguna', $idPengguna)
                        ->where('is_read', 0)
                        ->countAllResults();
    }
}
