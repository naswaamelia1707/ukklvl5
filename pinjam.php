<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
if (!$data) die('Barang tidak ditemukan.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $peminjam = trim($_POST['peminjam']);
    $jumlah = (int)$_POST['jumlah'];
    $catatan = trim($_POST['catatan']);

    if ($peminjam === '' || $jumlah <= 0) $error = 'Isi peminjam dan jumlah dengan benar.';
    elseif ($jumlah > $data['tersedia']) $error = 'Jumlah melebihi stok tersedia.';
    else {
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'pinjam', ?, ?)");
        $stmt->bind_param('isis', $id, $peminjam, $jumlah, $catatan);

        if ($stmt->execute()) {
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = tersedia - ? WHERE id = ?");
            $stmt2->bind_param('ii', $jumlah, $id);
            $stmt2->execute();
            header('Location: index.php');
            exit;
        } else {
            $error = "Gagal menyimpan: " . $mysqli->error;
        }
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Pinjam Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffe6f2; 
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #ffb3d9;
            box-shadow: 0 0 12px rgba(255, 105, 180, 0.4);
        }

        h2 {
            text-align: center;
            color: #e60073;
        }

        label {
            font-weight: bold;
            color: #cc0066;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ff99c8;
            border-radius: 8px;
            background: #ffe6f2;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #ff4da6;
            background: #ffd6eb;
        }

        button {
            background: #ff4da6;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #e60073;
        }

        a {
            color: #e60073;
            font-weight: bold;
        }

        a:hover {
            color: #b30059;
        }

        .error {
            background: #ffb3d9;
            color: #800040;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #ff80bf;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Pinjam: <?= htmlspecialchars($data['nama']) ?></h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <p><b>Stok tersedia:</b> <?= $data['tersedia'] ?></p>

        <form method="post">
            <label>Nama Peminjam</label><br>
            <input type="text" name="peminjam" required>

            <label>Jumlah</label><br>
            <input type="number" name="jumlah" value="1" min="1" max="<?= $data['tersedia'] ?>" required>

            <label>Catatan</label><br>
            <textarea name="catatan"></textarea>

            <button type="submit">Pinjam</button>
        </form>

        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>