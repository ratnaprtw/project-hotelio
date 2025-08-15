<?php
include 'koneksi.php';

// Ambil data pemesanan
$query = "SELECT * FROM dashboard_pemesanan ORDER BY id_pemesanan DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemesanan</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 900px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 30px;
        }
        h2 {
            font-weight: bold;
        }
        .table th {
            background-color: #343a40 !important;
            color: white;
        }
        .badge-success {
            background-color: #28a745;
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 5px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="text-center">Dashboard Pemesanan</h2>
    <table class="table table-bordered mt-3">
        <thead class="thead-dark">
            <tr>
                <th>ID</th>
                <th>Tipe Kamar</th>
                <th>Nomor Kamar</th>
                <th>Nama Pemesan</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <tr>
                        <td><?= $row['id_pemesanan']; ?></td>
                        <td><?= ucfirst($row['tipe_kamar']); ?></td>
                        <td><?= $row['nomor_kamar']; ?></td>
                        <td><?= $row['nama_pemesan']; ?></td>
                        <td><?= $row['tanggal_checkin']; ?></td>
                        <td><?= $row['tanggal_checkout']; ?></td>
                        <td>
                            <span class="badge badge-success"><?= $row['status']; ?></span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada pemesanan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="lihat_kamar.php?tipe_kamar=single" class="btn btn-primary btn-block">Pilih Kamar</a>

</div>

</body>
</html>
