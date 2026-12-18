<?php
require __DIR__ . '/config.php';

$t = $_GET['t'] ?? ($_POST['t'] ?? '');
if (!isset($TABLES[$t])) { header('Location: index.php'); exit; }
$T    = $TABLES[$t];
$pk   = $T['pk'];
$cols = $T['cols'];
$auto = $T['auto'];
$mode = $_GET['mode'] ?? 'list';
$errors = [];
$flash  = $_GET['ok'] ?? '';
$row = null;
$orig = [];

function dbError(PDOException $ex) {
    $c = $ex->errorInfo[1] ?? 0;
    if ($c == 1062) return 'Data sudah ada (kunci duplikat).';
    if ($c == 1451) return 'Data tidak bisa dihapus/diubah karena masih dipakai tabel lain.';
    if ($c == 1452) return 'Relasi tidak valid: data induk tidak ditemukan.';
    if (in_array($c, [4025, 3819])) return 'Nilai melanggar aturan tabel (misalnya negatif atau nol).';
    return 'Kesalahan database: ' . $ex->getMessage();
}
function pkWhere($pk) { return implode(' AND ', array_map(fn($p) => "`$p`=?", $pk)); }
function origVals($pk, $src) { return array_map(fn($p) => $src['orig_' . $p] ?? '', $pk); }

function collect($fields, &$errors) {
    $d = [];
    foreach ($fields as $c => $def) {
        if ($def['type'] === 'bool') { $d[$c] = isset($_POST[$c]) ? 1 : 0; continue; }
        $raw = trim($_POST[$c] ?? '');
        if ($raw === '') {
            if (!empty($def['req'])) $errors[] = $def['label'] . ' wajib diisi.';
            $d[$c] = null;
            continue;
        }
        switch ($def['type']) {
            case 'number':
            case 'fk':
                if (!ctype_digit($raw)) $errors[] = $def['label'] . ' harus berupa angka bulat.';
                break;
            case 'decimal':
                if (!is_numeric($raw) || (float)$raw <= 0) $errors[] = $def['label'] . ' harus angka lebih dari 0.';
                break;
            case 'date':
                $dt = DateTime::createFromFormat('Y-m-d', $raw);
                if (!$dt || $dt->format('Y-m-d') !== $raw) $errors[] = $def['label'] . ' tidak valid.';
                break;
            case 'enum':
                if (!in_array($raw, $def['opts'], true)) $errors[] = $def['label'] . ' tidak valid.';
                break;
        }
        $d[$c] = $raw;
    }
    return $d;
}

function selectHtml($name, $opts, $val, $req, $disabled = false) {
    $h = '<select' . ($disabled ? ' disabled' : ' name="' . e($name) . '"') . ($req && !$disabled ? ' required' : '') . '>';
    $h .= '<option value="">-- pilih --</option>';
    foreach ($opts as $v => $l) {
        $h .= '<option value="' . e($v) . '"' . ((string)$v === (string)$val ? ' selected' : '') . '>' . e($l) . '</option>';
    }
    return $h . '</select>';
}

// ===== Proses POST =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    if ($act === 'delete') {
        try {
            $pdo->prepare("DELETE FROM `$t` WHERE " . pkWhere($pk))->execute(origVals($pk, $_POST));
            header('Location: crud.php?t=' . $t . '&ok=' . urlencode('Data berhasil dihapus.'));
            exit;
        } catch (PDOException $ex) {
            $errors[] = dbError($ex);
            $mode = 'list';
        }
    } elseif ($act === 'save') {
        $editing = ($_POST['mode'] ?? '') === 'edit';
        $mode = $editing ? 'edit' : 'add';
        $fields = $cols;
        if ($editing && !$auto) foreach ($pk as $p) unset($fields[$p]);
        $d = collect($fields, $errors);
        if (!$errors) {
            try {
                if ($editing) {
                    $set = implode(',', array_map(fn($c) => "`$c`=?", array_keys($d)));
                    $pdo->prepare("UPDATE `$t` SET $set WHERE " . pkWhere($pk))
                        ->execute(array_merge(array_values($d), origVals($pk, $_POST)));
                } else {
                    $names = implode(',', array_map(fn($c) => "`$c`", array_keys($d)));
                    $ph = implode(',', array_fill(0, count($d), '?'));
                    $pdo->prepare("INSERT INTO `$t` ($names) VALUES ($ph)")->execute(array_values($d));
                }
                header('Location: crud.php?t=' . $t . '&ok=' . urlencode('Data berhasil disimpan.'));
                exit;
            } catch (PDOException $ex) {
                $errors[] = dbError($ex);
            }
        }
        $row = $_POST;
        foreach ($pk as $p) { $orig[$p] = $_POST['orig_' . $p] ?? ''; if ($editing && !$auto) $row[$p] = $orig[$p]; }
    }
}

// ===== Muat data untuk form edit =====
if ($mode === 'edit' && $row === null) {
    $st = $pdo->prepare("SELECT * FROM `$t` WHERE " . pkWhere($pk));
    $st->execute(array_map(fn($p) => $_GET[$p] ?? '', $pk));
    $row = $st->fetch();
    if (!$row) { header('Location: crud.php?t=' . $t); exit; }
    foreach ($pk as $p) $orig[$p] = $row[$p];
}

head($T['label'], $t);
echo '<h2>' . e($T['label']) . '</h2>';
if ($flash) echo '<div class="alert ok">' . e($flash) . '</div>';
foreach ($errors as $m) echo '<div class="alert err">' . e($m) . '</div>';

// ===== FORM TAMBAH / EDIT =====
if ($mode === 'add' || $mode === 'edit') {
    $fresh = ($row === null);
    $row = $row ?? [];
    echo '<div class="card"><h3>' . ($mode === 'edit' ? 'Edit' : 'Tambah') . ' data</h3>';
    echo '<form method="post" action="crud.php?t=' . e($t) . '"><input type="hidden" name="action" value="save">'
       . '<input type="hidden" name="mode" value="' . e($mode) . '">';
    foreach ($orig as $p => $v) echo '<input type="hidden" name="orig_' . e($p) . '" value="' . e($v) . '">';
    foreach ($cols as $c => $d) {
        $locked = ($mode === 'edit' && !$auto && in_array($c, $pk, true));
        $val = $row[$c] ?? (($fresh && $d['type'] === 'bool') ? 1 : '');
        echo '<label>' . e($d['label']) . (!empty($d['req']) ? ' <span class="req">*</span>' : '');
        switch ($d['type']) {
            case 'fk':
                [$rt, $rp, $rl] = $d['ref'];
                $opts = [];
                foreach ($pdo->query("SELECT `$rp` AS v, `$rl` AS l FROM `$rt` ORDER BY `$rl`") as $o) $opts[$o['v']] = $o['l'];
                echo selectHtml($c, $opts, $val, !empty($d['req']), $locked);
                break;
            case 'enum':
                echo selectHtml($c, array_combine($d['opts'], $d['opts']), $val, !empty($d['req']));
                break;
            case 'bool':
                echo '<span class="chk"><input type="checkbox" name="' . e($c) . '" value="1"' . ($val ? ' checked' : '') . '> Aktif</span>';
                break;
            case 'number':
                echo '<input type="number" min="0" step="1" name="' . e($c) . '" value="' . e($val) . '">';
                break;
            case 'decimal':
                echo '<input type="number" min="0" step="0.0001" name="' . e($c) . '" value="' . e($val) . '">';
                break;
            case 'date':
                echo '<input type="date" name="' . e($c) . '" value="' . e($val) . '">';
                break;
            default:
                echo '<input type="text" name="' . e($c) . '" value="' . e($val) . '">';
        }
        echo '</label>';
    }
    echo '<div class="actions"><button class="btn" type="submit">Simpan</button> '
       . '<a class="btn ghost" href="crud.php?t=' . e($t) . '">Batal</a></div></form></div>';
    foot();
    exit;
}

// ===== DAFTAR DATA =====
$sel = ['t.*'];
foreach ($cols as $c => $d) {
    if ($d['type'] === 'fk') {
        [$rt, $rp, $rl] = $d['ref'];
        $sel[] = "(SELECT `$rl` FROM `$rt` WHERE `$rp`=t.`$c`) AS `{$c}__lbl`";
    }
}
$order = $T['order'] ?? implode(',', array_map(fn($p) => "t.`$p`", $pk));
$rows = $pdo->query('SELECT ' . implode(',', $sel) . " FROM `$t` t ORDER BY $order")->fetchAll();

echo '<div class="bar"><input id="cari" type="search" placeholder="Cari di tabel..." oninput="cariTabel()">'
   . '<a class="btn" href="crud.php?t=' . e($t) . '&mode=add">+ Tambah</a></div>';
echo '<div class="card tbl"><table id="tbl"><thead><tr>';
if ($auto) echo '<th>' . e(strtoupper($pk[0])) . '</th>';
foreach ($cols as $d) echo '<th>' . e($d['label']) . '</th>';
echo '<th class="aksi">Aksi</th></tr></thead><tbody>';
if (!$rows) echo '<tr><td colspan="' . (count($cols) + 2) . '" class="empty">Belum ada data.</td></tr>';
foreach ($rows as $r) {
    echo '<tr>';
    if ($auto) echo '<td>' . e($r[$pk[0]]) . '</td>';
    foreach ($cols as $c => $d) {
        $v = $r[$c];
        if ($d['type'] === 'fk') $out = e($r[$c . '__lbl']);
        elseif ($d['type'] === 'bool') $out = $v ? '<span class="badge g">Aktif</span>' : '<span class="badge x">Nonaktif</span>';
        elseif ($v === null || $v === '') $out = isset($d['null_text']) ? '<span class="badge w">' . e($d['null_text']) . '</span>' : '&mdash;';
        else $out = e($v);
        echo '<td>' . $out . '</td>';
    }
    $q = ''; foreach ($pk as $p) $q .= '&' . $p . '=' . urlencode($r[$p]);
    echo '<td class="aksi"><a href="crud.php?t=' . e($t) . '&mode=edit' . $q . '">Edit</a>'
       . '<form method="post" action="crud.php?t=' . e($t) . '" onsubmit="return confirm(\'Hapus data ini?\')">'
       . '<input type="hidden" name="action" value="delete">';
    foreach ($pk as $p) echo '<input type="hidden" name="orig_' . e($p) . '" value="' . e($r[$p]) . '">';
    echo '<button class="link danger" type="submit">Hapus</button></form></td></tr>';
}
echo '</tbody></table></div>';
?>
<script>
function cariTabel() {
  var q = document.getElementById('cari').value.toLowerCase();
  document.querySelectorAll('#tbl tbody tr').forEach(function (tr) {
    tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
  });
}
</script>
<?php foot(); ?>
