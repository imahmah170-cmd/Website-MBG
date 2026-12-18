<?php
session_start();
if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'Admin Pusat BGN';

    if ($user === 'admin' && $pass === '123') {
        $_SESSION['user'] = [
            'nama' => 'Administrator Sistem',
            'role' => $role,
        ];
        header('Location: index.php');
        exit;
    } else {
        $err = 'AKSES DITOLAK: Username atau sandi salah! (Demo: admin / 123)';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Command Center - SI MBG</title>
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@600;700&family=Orbitron:wght@700;900&family=Rajdhani:wght@600;700&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; }
body {
    margin: 0; font-family: 'Rajdhani', sans-serif; font-size: 15px; color: #e2e8f0;
    background-color: #05070a;
    background-image: 
        radial-gradient(circle at 20% 20%, rgba(220, 38, 38, 0.25) 0%, transparent 45%),
        radial-gradient(circle at 80% 80%, rgba(245, 158, 11, 0.18) 0%, transparent 45%),
        linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
    background-size: 100% 100%, 100% 100%, 26px 26px, 26px 26px;
    min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 16px;
}
.box {
    background: #0d111a; width: 100%; max-width: 390px; border-radius: 4px;
    overflow: hidden; border: 1px solid #1e293b; border-top: 3px solid #dc2626;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.8), 0 0 25px rgba(220, 38, 38, 0.15);
}
.top {
    background: linear-gradient(180deg, #141926 0%, #0d111a 100%);
    color: #fff; padding: 24px 20px; text-align: center;
    border-bottom: 1px solid rgba(220, 38, 38, 0.35);
}
.top .badge-instansi {
    display: inline-block; background: rgba(220, 38, 38, 0.2); border: 1px solid #dc2626;
    color: #fca5a5; font-family: 'Chakra Petch', sans-serif; font-size: 10.5px; font-weight: 700;
    padding: 3px 10px; border-radius: 2px; letter-spacing: 0.12em; margin-bottom: 9px;
}
.top h1 {
    margin: 0; font-family: 'Orbitron', sans-serif; font-size: 21px; font-weight: 900;
    letter-spacing: 0.08em; text-shadow: 0 0 12px rgba(220, 38, 38, 0.6);
}
.top p { margin: 5px 0 0; font-size: 12px; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.06em; }
form { padding: 22px 24px; }
label {
    display: block; margin-bottom: 13px; font-weight: 700; color: #cbd5e1;
    text-transform: uppercase; font-size: 12.5px; letter-spacing: 0.06em;
}
input, select {
    width: 100%; padding: 9px 11px; margin-top: 5px; border: 1px solid #334155;
    border-radius: 3px; font: inherit; background: #07090e; color: #fff; font-size: 14.5px;
}
input:focus, select:focus { outline: none; border-color: #dc2626; box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.25); }
.btn {
    width: 100%; background: linear-gradient(135deg, #b91c1c 0%, #dc2626 100%);
    color: #fff; border: 1px solid #ef4444; padding: 10px; border-radius: 3px;
    font-family: 'Chakra Petch', sans-serif; font-size: 13.5px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.08em; cursor: pointer; margin-top: 8px;
    box-shadow: 0 4px 15px rgba(220, 38, 38, 0.35); transition: all 0.2s;
}
.btn:hover { background: #ef4444; box-shadow: 0 4px 20px rgba(220, 38, 38, 0.6); }
.err {
    background: rgba(239, 68, 68, 0.15); border: 1px solid #ef4444; color: #fca5a5;
    padding: 9px 11px; border-radius: 3px; margin-bottom: 13px; font-size: 13px; font-weight: 600;
}
.hint { text-align: center; font-size: 12.5px; color: #64748b; margin-top: 15px; }
.hint b { color: #fbbf24; }
</style>
</head>
<body>
<div class="box">
    <div class="top">
        <div class="badge-instansi">COMMAND CENTER SYSTEM</div>
        <h1>SI-MBG NASIONAL</h1>
        <p>Sistem Monitoring Makan Bergizi Gratis</p>
    </div>
    <form method="post">
        <?php if ($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
        <label>Otoritas / Peran
            <select name="role">
                <option value="Admin Pusat BGN">Admin Pusat (BGN)</option>
                <option value="Koordinator SPPG">Koordinator Dapur (SPPG)</option>
                <option value="Operator Sekolah">Operator Sekolah Penerima</option>
            </select>
        </label>
        <label>ID Pengguna
            <input type="text" name="username" value="admin" required autofocus>
        </label>
        <label>Kode Sandi
            <input type="password" name="password" value="123" required>
        </label>
        <button class="btn" type="submit">Otorisasi Masuk</button>
        <div class="hint">Akses Demo: ID <b>admin</b> &bull; Sandi <b>123</b></div>
    </form>
</div>
</body>
</html>
