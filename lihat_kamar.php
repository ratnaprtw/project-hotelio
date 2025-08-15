<?php
include 'koneksi.php';
// Ambil tipe kamar dari parameter URL
$tipe_kamar = isset($_GET['tipe_kamar']) ? $_GET['tipe_kamar'] : 'single';
$query_kamar = "SELECT * FROM kamar WHERE tipe_kamar = '$tipe_kamar'";
$result_kamar = mysqli_query($conn, $query_kamar);

// Ambil nomor kamar jika sudah dipilih
$nomor_kamar_terpilih = isset($_GET['nomor_kamar']) ? $_GET['nomor_kamar'] : null;

// Fungsi untuk memilih status kamar (terpesan atau tersedia)
function getStatusKamar($status) {
    return ($status == 'terpesan') ? 'disabled' : '';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kamar</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* CSS seperti sebelumnya */
    </style>

<script>
    function hitungTotal() {
        let checkin = document.getElementById("tanggal_checkin").value;
        let checkout = document.getElementById("tanggal_checkout").value;
        let hargaPerMalam = <?= $row['harga_per_malam']; ?>; // Ambil harga dari database

        if (checkin && checkout) {
            let tglCheckin = new Date(checkin);
            let tglCheckout = new Date(checkout);
            let selisihHari = Math.floor((tglCheckout - tglCheckin) / (1000 * 60 * 60 * 24));

            if (selisihHari > 0) {
                let totalHarga = selisihHari * hargaPerMalam;
                document.getElementById("total_harga").value = "Rp " + totalHarga.toLocaleString("id-ID");
            } else {
                document.getElementById("total_harga").value = "Pilih tanggal yang valid";
            }
        }
    }

    document.getElementById("tanggal_checkin").addEventListener("change", hitungTotal);
    document.getElementById("tanggal_checkout").addEventListener("change", hitungTotal);
</script>

</head>
<body>

<div class="container">
    <h1 class="text-center">Pilih Tipe Kamar</h1>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <a href="?tipe_kamar=single" class="btn btn-primary btn-block mb-4">
                Single <br> 
                <small>1 Orang | Rp 500.000 / malam</small>
            </a>
        </div>
        <div class="col-md-4">
            <a href="?tipe_kamar=double" class="btn btn-primary btn-block mb-4">
                Double <br> 
                <small>2 Orang | Rp 800.000 / malam</small>
            </a>
        </div>
        <div class="col-md-4">
            <a href="?tipe_kamar=suite" class="btn btn-primary btn-block mb-4">
                Suite <br> 
                <small>3 Orang | Rp 1.200.000 / malam</small>
            </a>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <h3 class="text-center">Tipe Kamar: <?= ucfirst($tipe_kamar); ?></h3>
            <p class="text-center">
                <?php 
                if ($tipe_kamar == 'single') {
                    echo "Cocok untuk satu orang, nyaman dengan fasilitas standar.";
                } elseif ($tipe_kamar == 'double') {
                    echo "Cocok untuk dua orang, lebih luas dengan tempat tidur ganda.";
                } elseif ($tipe_kamar == 'suite') {
                    echo "Kamar mewah dengan fasilitas lengkap, cocok untuk keluarga kecil.";
                }
                ?>
            </p>
        </div>
    </div>

    <div class="row mt-4">
        <?php while ($row = mysqli_fetch_assoc($result_kamar)) : ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Tipe: <?= ucfirst($row['tipe_kamar']); ?></h5>
                        <p class="card-text">Deskripsi: <?= $row['deskripsi']; ?></p>
                        <p class="price">Harga: Rp <?= number_format($row['harga_per_malam'], 0, ',', '.'); ?> / malam</p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <h3>Pilih Nomor Kamar</h3>

    <!-- Room Selection Buttons -->
    <div class="room-selection">
        <?php
        $nomor_kamar_start = 1100;
        $nomor_kamar_end = 1150;

        if ($tipe_kamar == 'double') {
            $nomor_kamar_start = 1151;
            $nomor_kamar_end = 1180;
        } elseif ($tipe_kamar == 'suite') {
            $nomor_kamar_start = 1181;
            $nomor_kamar_end = 1200;
        }

        for ($i = $nomor_kamar_start; $i <= $nomor_kamar_end; $i++) {
            $query_status = "SELECT status_kamar FROM kamar WHERE nomor_kamar = '$i'";
            $result_status = mysqli_query($conn, $query_status);
            $status_kamar = ($result_status && mysqli_num_rows($result_status) > 0) ? mysqli_fetch_assoc($result_status)['status_kamar'] : 'tersedia';
        ?>
            <a href="?tipe_kamar=<?= $tipe_kamar; ?>&nomor_kamar=<?= $i; ?>" 
               class="btn btn-outline-primary m-1 <?= getStatusKamar($status_kamar); ?>" 
               <?= getStatusKamar($status_kamar) == 'disabled' ? 'disabled' : ''; ?>>
                Kamar <?= $i; ?>
            </a>
        <?php } ?>
    </div>

    <!-- Form Pemesanan -->
    <?php if ($nomor_kamar_terpilih): ?>
        <div class="mt-5">
            <h3>Form Pemesanan Kamar</h3>
            <form action="proses_pemesanan.php" method="POST">
                <div class="form-group">
                    <label for="tipe_kamar">Tipe Kamar</label>
                    <input type="text" class="form-control" id="tipe_kamar" name="tipe_kamar" value="<?= ucfirst($tipe_kamar); ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="nomor_kamar">Nomor Kamar</label>
                    <input type="text" class="form-control" id="nomor_kamar" name="nomor_kamar" value="<?= $nomor_kamar_terpilih; ?>" readonly>
                </div>
                <div class="form-group">
                    <label for="nama_pemesan">Nama Pemesan</label>
                    <input type="text" class="form-control" id="nama_pemesan" name="nama_pemesan" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_checkin">Tanggal Check-in</label>
                    <input type="date" class="form-control" id="tanggal_checkin" name="tanggal_checkin" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_checkout">Tanggal Check-out</label>
                    <input type="date" class="form-control" id="tanggal_checkout" name="tanggal_checkout" required>
                </div>
                <div class="form-group">
                    <label for="total_harga">Total Harga</label>
                    <input type="text" class="form-control" id="total_harga" name="total_harga" readonly>
              </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <input type="text" class="form-control" id="status" name="status" value="dipesan" readonly>
             </div>
                <button type="submit" class="btn btn-success">Pesan Sekarang</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    <?php endif; ?>

</div>

</body>
</html> 