<?php
require __DIR__ . '/config.php';

function q($pdo, $sql, $p = []) { $s = $pdo->prepare($sql); $s->execute($p); return $s->fetchAll(); }

// Tanggal laporan: default = tanggal pengiriman terakhir yang ada di data
$maxDate = $pdo->query('SELECT MAX(tanggal) FROM pengiriman_harian')->fetchColumn();
$tgl = $_GET['tgl'] ?? '';
$dt = DateTime::createFromFormat('Y-m-d', $tgl);
if (!$dt || $dt->format('Y-m-d') !== $tgl) $tgl = $maxDate ?: date('Y-m-d');

$rekap = q($pdo, 'SELECT COUNT(*) AS jml, COALESCE(SUM(porsi_terkirim),0) AS kirim,
                         COALESCE(SUM(porsi_diterima),0) AS terima, COALESCE(SUM(porsi_diterima IS NULL),0) AS belum
                  FROM pengiriman_harian WHERE tanggal=?', [$tgl])[0];

$kiriman = q($pdo, 'SELECT p.*, d.nama_sppg, s.nama_sekolah, m.nama_paket
                    FROM pengiriman_harian p
                    JOIN dapur_umum d ON d.id_sppg=p.id_sppg
                    JOIN sekolah_penerima s ON s.id_sekolah=p.id_sekolah
                    JOIN paket_menu m ON m.id_paket=p.id_paket
                    WHERE p.tanggal=? ORDER BY s.nama_sekolah', [$tgl]);

$belumKirim = q($pdo, 'SELECT nama_sekolah, jenjang FROM sekolah_penerima
                       WHERE id_sekolah NOT IN (SELECT id_sekolah FROM pengiriman_harian WHERE tanggal=?)
                       ORDER BY nama_sekolah', [$tgl]);

$bahan = q($pdo, 'SELECT b.nama_bahan, b.satuan, SUM(d.jumlah_bahan_per_porsi * p.porsi_terkirim) AS total
                  FROM pengiriman_harian p
                  JOIN detail_menu_bahan d ON d.id_paket=p.id_paket
                  JOIN bahan_baku b ON b.id_bahan=d.id_bahan
                  WHERE p.tanggal=?
                  GROUP BY b.id_bahan, b.nama_bahan, b.satuan ORDER BY b.nama_bahan', [$tgl]);

$alergi = q($pdo, 'SELECT s.nama_siswa, s.kelas, sp.nama_sekolah, GROUP_CONCAT(a.nama_alergen SEPARATOR ", ") AS alergen
                   FROM riwayat_alergi a
                   JOIN siswa s ON s.id_siswa=a.id_siswa
                   JOIN sekolah_penerima sp ON sp.id_sekolah=s.id_sekolah
                   WHERE a.status_aktif=1
                   GROUP BY s.id_siswa, s.nama_siswa, s.kelas, sp.nama_sekolah
                   ORDER BY sp.nama_sekolah, s.nama_siswa');

head('Dashboard');
?>
<h2>Dashboard</h2>

<div class="cards">
<?php foreach ($TABLES as $k => $T):
    $n = $pdo->query("SELECT COUNT(*) FROM `$k`")->fetchColumn(); ?>
    <a class="stat" href="crud.php?t=<?= e($k) ?>"><b><?= e($n) ?></b><span><?= e($T['label']) ?></span></a>
<?php endforeach; ?>
</div>

<form class="bar" method="get">
    <label class="inline">Tanggal laporan
        <input type="date" name="tgl" value="<?= e($tgl) ?>">
    </label>
    <button class="btn" type="submit">Tampilkan</button>
</form>

<div class="cards">
    <div class="stat"><b><?= e($rekap['jml']) ?></b><span>Pengiriman</span></div>
    <div class="stat"><b><?= number_format($rekap['kirim'], 0, ',', '.') ?></b><span>Porsi terkirim</span></div>
    <div class="stat"><b><?= number_format($rekap['terima'], 0, ',', '.') ?></b><span>Porsi diterima</span></div>
    <div class="stat <?= $rekap['belum'] > 0 ? 'warn' : '' ?>"><b><?= e($rekap['belum']) ?></b><span>Belum dikonfirmasi</span></div>
</div>

<div class="card tbl">
    <h3>Pengiriman tanggal <?= e(date('d-m-Y', strtotime($tgl))) ?></h3>
    <table>
        <thead><tr><th>Sekolah</th><th>Dapur</th><th>Paket</th><th>Terkirim</th><th>Diterima</th><th>Status</th></tr></thead>
        <tbody>
        <?php if (!$kiriman): ?><tr><td colspan="6" class="empty">Tidak ada pengiriman pada tanggal ini.</td></tr><?php endif; ?>
        <?php foreach ($kiriman as $r): ?>
            <tr>
                <td><?= e($r['nama_sekolah']) ?></td>
                <td><?= e($r['nama_sppg']) ?></td>
                <td><?= e($r['nama_paket']) ?></td>
                <td><?= e($r['porsi_terkirim']) ?></td>
                <td><?= $r['porsi_diterima'] === null ? '&mdash;' : e($r['porsi_diterima']) ?></td>
                <td>
                <?php if ($r['porsi_diterima'] === null): ?><span class="badge w">Belum dikonfirmasi</span>
                <?php elseif ($r['porsi_terkirim'] > $r['porsi_diterima']): ?><span class="badge x">Kurang <?= e($r['porsi_terkirim'] - $r['porsi_diterima']) ?> porsi</span>
                <?php else: ?><span class="badge g">Sesuai</span><?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="two">
    <div class="card tbl">
        <h3>Kebutuhan bahan baku</h3>
        <table>
            <thead><tr><th>Bahan</th><th>Total</th><th>Satuan</th></tr></thead>
            <tbody>
            <?php if (!$bahan): ?><tr><td colspan="3" class="empty">Tidak ada data.</td></tr><?php endif; ?>
            <?php foreach ($bahan as $b): ?>
                <tr><td><?= e($b['nama_bahan']) ?></td><td><?= number_format($b['total'], 2, ',', '.') ?></td><td><?= e($b['satuan']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card tbl">
        <h3>Sekolah belum dikirimi</h3>
        <table>
            <thead><tr><th>Sekolah</th><th>Jenjang</th></tr></thead>
            <tbody>
            <?php if (!$belumKirim): ?><tr><td colspan="2" class="empty">Semua sekolah sudah dikirimi.</td></tr><?php endif; ?>
            <?php foreach ($belumKirim as $s): ?>
                <tr><td><?= e($s['nama_sekolah']) ?></td><td><?= e($s['jenjang']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card tbl">
    <h3>Siswa dengan alergi aktif</h3>
    <table>
        <thead><tr><th>Siswa</th><th>Kelas</th><th>Sekolah</th><th>Alergen</th></tr></thead>
        <tbody>
        <?php if (!$alergi): ?><tr><td colspan="4" class="empty">Tidak ada alergi aktif.</td></tr><?php endif; ?>
        <?php foreach ($alergi as $a): ?>
            <tr><td><?= e($a['nama_siswa']) ?></td><td><?= e($a['kelas']) ?></td><td><?= e($a['nama_sekolah']) ?></td><td><?= e($a['alergen']) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php foot(); ?>
