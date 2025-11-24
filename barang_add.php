<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $deskripsi = trim($_POST['deskripsi']);
    $jumlah = (int)$_POST['jumlah'];
    $lokasi = trim($_POST['lokasi']);
    $kode = trim($_POST['kode']);

    if ($nama === '' || $jumlah < 0) $error = 'Nama dan jumlah harus diisi dengan benar.';
    else {
        $tersedia = $jumlah;
        $stmt = $mysqli->prepare("INSERT INTO barang (nama, deskripsi, jumlah, tersedia, lokasi, kode) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param('ssiiss', $nama, $deskripsi, $jumlah, $tersedia, $lokasi, $kode);
        if ($stmt->execute()) {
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
    <title>Tambah Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #dcb3ebff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 40px auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #c479cfff;
            box-shadow: 0 0 12px rgba(184, 86, 191, 0.4);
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
            padding: 10px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 8px;
        }

        button:hover {
            background: #e60073;
        }

        .error {
            background: #ffb3d9;
            color: #800040;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ff80bf;
            margin-bottom: 15px;
        }

        a {
            color: #e60073;
            font-weight: bold;
        }

        a:hover {
            color: #b30059;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Tambah Barang</h2>

        <?php if ($error): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <label>Nama Barang</label>
            <input type="text" name="nama" required>

            <label>Kode (unik)</label>
            <input type="text" name="kode">

            <label>Deskripsi</label>
            <textarea name="deskripsi"></textarea>

            <label>Jumlah</label>
            <input type="number" name="jumlah" value="1" min="0" required>

            <label>Lokasi</label>
            <input type="text" name="lokasi">

            <br>

            <button type="submit">Simpan</button>
            <button type="button" onclick="window.location.href='index.php'">Kembali</button>
        </form>
    </div>
</body>

</html>