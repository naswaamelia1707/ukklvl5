<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$data = $res->fetch_assoc()) {
    die("Barang tidak ditemukan.");
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    $selisih = $jumlah - $data['jumlah'];
    $tersedia = $data['tersedia'] + $selisih;
    if ($tersedia < 0) $tersedia = 0;

    $stmt = $mysqli->prepare("UPDATE barang SET nama=?, deskripsi=?, jumlah=?, tersedia=?, lokasi=?, kode=? WHERE id=?");
    $stmt->bind_param('ssiissi', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode, $id);
    if ($stmt->execute()) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Gagal update: " . $mysqli->error;
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Edit Barang</title>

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
            padding: 10px 20px;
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
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ff80bf;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Edit Barang</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Nama</label><br>
            <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

            <label>Kode</label><br>
            <input type="text" name="kode" value="<?= htmlspecialchars($data['kode']) ?>">

            <label>Deskripsi</label><br>
            <textarea name="deskripsi"><?= htmlspecialchars($data['deskripsi']) ?></textarea>

            <label>Jumlah (total)</label><br>
            <input type="number" name="jumlah" value="<?= $data['jumlah'] ?>" min="0" required>

            <label>Lokasi</label><br>
            <input type="text" name="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>">

            <button type="submit">Update</button>
        </form>

        <p><a href="index.php">Kembali</a></p>
    </div>
</body>

</html>