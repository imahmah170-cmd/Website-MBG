<?php
session_start();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

// ===== Koneksi database =====
$DB_HOST = '127.0.0.1';
$DB_NAME = 'db_mbg';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $ex) {
    die('<h3>Koneksi database gagal</h3><p>Pastikan MySQL di XAMPP menyala dan database <b>db_mbg</b> sudah diimport.</p><pre>'
        . htmlspecialchars($ex->getMessage()) . '</pre>');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

$TABLES = [
    'dapur_umum' => [
        'label' => 'Dapur Umum (SPPG)', 'pk' => ['id_sppg'], 'auto' => true,
        'cols' => [
            'nama_sppg'   => ['label' => 'Nama SPPG', 'type' => 'text', 'req' => true],
            'alamat_sppg' => ['label' => 'Alamat', 'type' => 'text', 'req' => true],
            'no_telepon'  => ['label' => 'No. Telepon', 'type' => 'text'],
        ],
    ],
    'sekolah_penerima' => [
        'label' => 'Sekolah Penerima', 'pk' => ['id_sekolah'], 'auto' => true,
        'cols' => [
            'nama_sekolah'   => ['label' => 'Nama Sekolah', 'type' => 'text', 'req' => true],
            'alamat_sekolah' => ['label' => 'Alamat', 'type' => 'text', 'req' => true],
            'jenjang'        => ['label' => 'Jenjang', 'type' => 'enum', 'req' => true, 'opts' => ['SD', 'SMP', 'SMA', 'SMK']],
        ],
    ],
    'siswa' => [
        'label' => 'Siswa', 'pk' => ['id_siswa'], 'auto' => true,
        'cols' => [
            'id_sekolah' => ['label' => 'Sekolah', 'type' => 'fk', 'req' => true, 'ref' => ['sekolah_penerima', 'id_sekolah', 'nama_sekolah']],
            'nama_siswa' => ['label' => 'Nama Siswa', 'type' => 'text', 'req' => true],
            'kelas'      => ['label' => 'Kelas', 'type' => 'text', 'req' => true],
        ],
    ],
    'riwayat_alergi' => [
        'label' => 'Riwayat Alergi', 'pk' => ['id_riwayat'], 'auto' => true,
        'cols' => [
            'id_siswa'        => ['label' => 'Siswa', 'type' => 'fk', 'req' => true, 'ref' => ['siswa', 'id_siswa', 'nama_siswa']],
            'nama_alergen'    => ['label' => 'Alergen', 'type' => 'text', 'req' => true],
            'tanggal_dicatat' => ['label' => 'Tanggal Dicatat', 'type' => 'date', 'req' => true],
            'status_aktif'    => ['label' => 'Status Aktif', 'type' => 'bool'],
            'catatan'         => ['label' => 'Catatan', 'type' => 'text'],
        ],
    ],
    'paket_menu' => [
        'label' => 'Paket Menu', 'pk' => ['id_paket'], 'auto' => true,
        'cols' => [
            'nama_paket'   => ['label' => 'Nama Paket', 'type' => 'text', 'req' => true],
            'keterangan'   => ['label' => 'Keterangan', 'type' => 'text'],
            'status_aktif' => ['label' => 'Status Aktif', 'type' => 'bool'],
        ],
    ],
    'bahan_baku' => [
        'label' => 'Bahan Baku', 'pk' => ['id_bahan'], 'auto' => true,
        'cols' => [
            'nama_bahan' => ['label' => 'Nama Bahan', 'type' => 'text', 'req' => true],
            'satuan'     => ['label' => 'Satuan', 'type' => 'enum', 'req' => true, 'opts' => ['kg', 'liter', 'butir', 'buah']],
        ],
    ],
    'detail_menu_bahan' => [
        'label' => 'Detail Menu & Bahan', 'pk' => ['id_paket', 'id_bahan'], 'auto' => false,
        'cols' => [
            'id_paket'               => ['label' => 'Paket Menu', 'type' => 'fk', 'req' => true, 'ref' => ['paket_menu', 'id_paket', 'nama_paket']],
            'id_bahan'               => ['label' => 'Bahan Baku', 'type' => 'fk', 'req' => true, 'ref' => ['bahan_baku', 'id_bahan', 'nama_bahan']],
            'jumlah_bahan_per_porsi' => ['label' => 'Jumlah per Porsi', 'type' => 'decimal', 'req' => true],
        ],
    ],
    'pengiriman_harian' => [
        'label' => 'Pengiriman Harian', 'pk' => ['id_pengiriman'], 'auto' => true,
        'order' => 't.tanggal DESC, t.id_pengiriman DESC',
        'cols' => [
            'tanggal'        => ['label' => 'Tanggal', 'type' => 'date', 'req' => true],
            'id_sppg'        => ['label' => 'Dapur Umum', 'type' => 'fk', 'req' => true, 'ref' => ['dapur_umum', 'id_sppg', 'nama_sppg']],
            'id_sekolah'     => ['label' => 'Sekolah', 'type' => 'fk', 'req' => true, 'ref' => ['sekolah_penerima', 'id_sekolah', 'nama_sekolah']],
            'id_paket'       => ['label' => 'Paket Menu', 'type' => 'fk', 'req' => true, 'ref' => ['paket_menu', 'id_paket', 'nama_paket']],
            'porsi_terkirim' => ['label' => 'Porsi Terkirim', 'type' => 'number', 'req' => true],
            'porsi_diterima' => ['label' => 'Porsi Diterima', 'type' => 'number', 'null_text' => 'Belum dicatat'],
        ],
    ],
];

// ===== Layout Resmi Instansi =====
function head($title, $active = '') {
    global $TABLES;
    $u = $_SESSION['user'];
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . e($title) . ' - Portal SI-MBG</title><link rel="stylesheet" href="style.css"></head><body>'
       . '<div class="wrap"><aside>'
       . '<div class="brand"><span class="tag">BGN &bull; RI</span><h1>SI-MBG</h1><p class="sub">Makan Bergizi Gratis</p></div><nav>'
       . '<a href="index.php"' . ($active === '' ? ' class="on"' : '') . '>Dashboard Monitoring</a>'
       . '<div class="grp">Master &amp; Operasional</div>';
    foreach ($TABLES as $k => $T) {
        echo '<a href="crud.php?t=' . $k . '"' . ($active === $k ? ' class="on"' : '') . '>' . e($T['label']) . '</a>';
    }
    echo '</nav></aside><div class="content">'
       . '<header class="topbar">'
       . '<div><b>Sistem Informasi Pemantauan Makan Bergizi Gratis</b></div>'
       . '<div class="userbox"><span class="role-pill">' . e($u['role']) . '</span> '
       . '<a class="logout" href="logout.php" onclick="return confirm(\'Keluar dari sistem?\')">Keluar</a></div>'
       . '</header><main>';
}

function foot() {
    echo '</main></div></div></body></html>';
}
