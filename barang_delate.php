<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);

// ambil data barang dulu untuk ditampilkan
$stmt = $mysqli->prepare("SELECT * FROM barang WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Data barang tidak ditemukan.");
}

// jika user menekan tombol hapus
if (isset($_POST['confirm_delete'])) {
    $stmt = $mysqli->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();

    header('Location: index.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hapus Barang</title>

    <style>
        body {
            background: #ffe6f2;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 70px auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            border: 2px solid #ffb3d9;
            text-align: center;
            box-shadow: 0 0 12px rgba(255, 105, 180, 0.4);
        }

        h2 {
            color: #e60073;
        }

        p {
            color: #b30059;
            font-size: 17px;
            font-weight: bold;
        }

        .btn-delete {
            background: #ff4da6;
            color: white;
            padding: 10px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 15px;
        }

        .btn-delete:hover {
            background: #e60073;
        }

        .btn-cancel {
            background: #ffcce6;
            color: #660033;
            padding: 10px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-left: 10px;
        }

        .btn-cancel:hover {
            background: #ffb3d9;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Konfirmasi Hapus Barang</h2>

        <p>Apakah kamu yakin ingin menghapus:<br>
        <span style="color:#e60073; font-size:20px"><?= htmlspecialchars($data['nama']); ?></span> ?</p>

        <form method="post">
            <button type="submit" name="confirm_delete" class="btn-delete">Ya, Hapus</button>
            <button type="button" onclick="window.location.href='index.php'" class="btn-cancel">Batal</button>
        </form>
    </div>
</body>
</html>