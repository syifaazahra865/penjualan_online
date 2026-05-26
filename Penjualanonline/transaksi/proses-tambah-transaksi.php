<?php
include "../koneksi.php";

if (isset($_POST['submit'])) {

    $kode_transaksi = $_POST['kode_transaksi'];
    $kode_brg       = $_POST['kode_brg'];
    $nama_brg       = $_POST['nama_brg'];
    $harga          = $_POST['harga'];
    $jumlah         = $_POST['jumlah'];
    $total_bayar    = $_POST['total_bayar'];
    $tanggal        = $_POST['tanggal'];

    $sql = "INSERT INTO transaksi 
            (kode_transaksi, kode_brg, nama_brg, harga, jumlah, total_bayar, tanggal)
            VALUES 
            ('$kode_transaksi', '$kode_brg', '$nama_brg', '$harga', '$jumlah', '$total_bayar', '$tanggal')";

    $query = mysqli_query($db, $sql);

    if ($query) {
        echo "<script>
                alert('Transaksi berhasil disimpan');
                window.location='data-transaksi.php';
              </script>";
    } else {
        echo "<script>
                alert('Transaksi gagal disimpan');
                window.history.back();
              </script>";
    }
}
?>