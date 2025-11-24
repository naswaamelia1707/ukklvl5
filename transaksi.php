<?php
require_once 'koneksi.php';
require_once 'helpers.php';
require_login();

$sql = "SELECT t.*, b.nama AS nama_barang FROM transaksi t JOIN barang b ON t.barang_id = b.id ORDER BY t.tanggal DESC";
$res = $mysqli->query($sql);
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Transaksi</title>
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
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(249, 115, 165, 0.3);
            border: 2px solid #ffccd5;
        }

        h2 {
            color: #ff4d8d;
            margin-bottom: 25px;
            font-size: 2.2em;
            font-weight: 700;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(255, 130, 167, 0.2);
        }

        p {
            margin-bottom: 25px;
            text-align: center;
        }

        a {
            color: #ff6699;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 20px;
            background: #fff0f5;
            transition: all 0.3s ease;
            display: inline-block;
        }

        a:hover {
            background: #ffebf0;
            color: #ff3377;
            transform: translateX(3px);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 4px 15px rgba(255, 102, 153, 0.2);
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background: linear-gradient(135deg, #ff6699 0%, #ff4d8d 100%);
            color: white;
            font-weight: 600;
            padding: 16px 12px;
            text-align: left;
            font-size: 1.1em;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #ffb3c1;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: #fff9fa;
        }

        tr:hover {
            background-color: #fff0f5;
            transform: translateX(5px);
            transition: transform 0.2s ease;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .jenis-pinjam {
            color: #ff3377;
            font-weight: 600;
        }

        .jenis-kembali {
            color: #33cc99;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }
            
            table {
                font-size: 14px;
            }
            
            th, td {
                padding: 10px 8px;
            }
            
            h2 {
                font-size: 1.8em;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Daftar Transaksi</h2>
        <p><a href="index.php">← Kembali ke Dashboard</a></p>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Peminjam</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
            </tr>
            <?php while ($row = $res->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['tanggal']) ?></td>
                    <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                    <td><?= htmlspecialchars($row['peminjam']) ?></td>
                    <td>
                        <?php if ($row['jenis'] === 'pinjam'): ?>
                            <span class="jenis-pinjam">Pinjam</span>
                        <?php else: ?>
                            <span class="jenis-kembali">Kembali</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['jumlah']) ?></td>
                    <td><?= htmlspecialchars($row['catatan']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>