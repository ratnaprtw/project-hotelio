<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipe_kamar = $_POST['tipe_kamar'];
    $nomor_kamar = $_POST['nomor_kamar'];
    $nama_pemesan = $_POST['nama_pemesan'];
    $tanggal_checkin = $_POST['tanggal_checkin'];
    $tanggal_checkout = $_POST['tanggal_checkout'];
    $total_harga = preg_replace("/[^0-9]/", "", $_POST['total_harga']); // Hapus format Rp
    $status = 'dipesan'; // Set default status ke 'dipesan'

    // Simpan ke tabel pemesanan
    $query = "INSERT INTO dashboard_pemesanan (tipe_kamar, nomor_kamar, nama_pemesan, tanggal_checkin, tanggal_checkout, total_harga, status) 
              VALUES ('$tipe_kamar', '$nomor_kamar', '$nama_pemesan', '$tanggal_checkin', '$tanggal_checkout', '$total_harga', '$status')";

    if (mysqli_query($conn, $query)) {
        // Redirect ke dashboard setelah pemesanan berhasil
        header("Location: index.php");
        exit();
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
