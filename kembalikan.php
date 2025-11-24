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
    else {
        // insert transaksi kembali
        $stmt = $mysqli->prepare("INSERT INTO transaksi (barang_id, peminjam, jenis, jumlah, catatan) VALUES (?, ?, 'kembali', ?, ?)");
        $stmt->bind_param('isis', $id, $peminjam, $jumlah, $catatan);
        if ($stmt->execute()) {
            // tambahkan tersedia (tidak boleh melebihi jumlah total)
            $stmt2 = $mysqli->prepare("UPDATE barang SET tersedia = LEAST(jumlah, tersedia + ?) WHERE id = ?");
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
    <title>Kembalikan Barang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fff5f7 0%, #ffeef3 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(249, 115, 165, 0.3);
            width: 100%;
            max-width: 500px;
            text-align: center;
            border: 2px solid #ffccd5;
        }

        h2 {
            color: #ff4d8d;
            margin-bottom: 30px;
            font-size: 2.2em;
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(255, 130, 167, 0.2);
        }

        .error {
            background: #fff0f3;
            color: #ff1a57;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #ffb3c1;
            font-size: 0.95em;
            font-weight: 500;
        }

        label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
            font-weight: 600;
            color: #ff6699;
            font-size: 1.05em;
            margin-top: 15px;
        }

        input[type="text"], 
        input[type="number"], 
        textarea {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 2px solid #ffb3c1;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
            font-family: inherit;
        }

        input[type="text"]:focus, 
        input[type="number"]:focus, 
        textarea:focus {
            border-color: #ff6699;
            box-shadow: 0 0 0 3px rgba(255, 102, 153, 0.2);
        }

        textarea {
            min-height: 100px;
            resize: vertical;
            padding: 12px;
        }

        button {
            background: linear-gradient(135deg, #ff6699 0%, #ff4d8d 100%);
            color: white;
            border: none;
            padding: 16px 24px;
            font-size: 1.1em;
            font-weight: 600;
            border-radius: 15px;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 10px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(255, 102, 153, 0.4);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 102, 153, 0.6);
            background: linear-gradient(135deg, #ff4d8d 0%, #ff3377 100%);
        }

        button:active {
            transform: translateY(0);
        }

        p a {
            color: #ff6699;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 20px;
            padding: 8px 16px;
            border-radius: 20px;
            background: #fff0f5;
            transition: all 0.3s ease;
        }

        p a:hover {
            background: #ffebf0;
            color: #ff3377;
            transform: translateX(3px);
        }

        .form-title {
            color: #ff4d8d;
            font-size: 1.1em;
            margin-bottom: 5px;
            font-weight: 500;
        }

        @media (max-width: 500px) {
            .container {
                padding: 30px 25px;
                margin: 10px;
            }
            
            h2 {
                font-size: 1.8em;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Kembalikan: <?= htmlspecialchars($data['nama']) ?></h2>
        <p class="form-title">Form Pengembalian Barang</p>
        <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
        <form method="post">
            <label>Nama Pengembali (atau nama peminjam)</label><br>
            <input type="text" name="peminjam" required><br>
            <label>Jumlah yang Dikembalikan</label><br>
            <input type="number" name="jumlah" value="1" min="1" required><br>
            <label>Catatan</label><br>
            <textarea name="catatan" placeholder="Masukkan catatan pengembalian (opsional)"></textarea><br><br>
            <button type="submit">Kembalikan Barang</button>
        </form>
        <p><a href="index.php">← Kembali ke Daftar Barang</a></p>
    </div>
</body>

</html>