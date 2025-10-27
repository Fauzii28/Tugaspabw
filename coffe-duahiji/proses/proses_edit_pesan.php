<?php
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pesanan = (int)$_POST['id_pesanan'];
    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $total_bayar = (int)$_POST['total_bayar'];
    $quantities = $_POST['qty'];

    // 1. UPDATE data pesanan utama
    $query_update_pesanan = "UPDATE pesanan SET nama_pelanggan = '$nama_lengkap', total_harga = '$total_bayar' WHERE id = $id_pesanan";
    mysqli_query($koneksi, $query_update_pesanan);

    // 2. HAPUS semua detail pesanan lama yang terkait dengan id_pesanan ini
    $query_delete_detail = "DELETE FROM detail_pesanan WHERE id_pesanan = $id_pesanan";
    mysqli_query($koneksi, $query_delete_detail);

    // 3. INSERT kembali detail pesanan yang baru (sama seperti proses_pesan.php)
    foreach ($quantities as $id_menu => $jumlah) {
        if ($jumlah > 0) {
            $id_menu = (int)$id_menu;
            $jumlah = (int)$jumlah;

            $menu_result = mysqli_query($koneksi, "SELECT harga FROM menu WHERE id = $id_menu");
            $menu = mysqli_fetch_assoc($menu_result);
            $harga_satuan = $menu['harga'];

            $query_detail = "INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan) VALUES ('$id_pesanan', '$id_menu', '$jumlah', '$harga_satuan')";
            mysqli_query($koneksi, $query_detail);
        }
    }
    
    // Redirect kembali ke halaman cart setelah selesai
    echo "<script>alert('Pesanan berhasil di-update!'); window.location.href='../cart.php';</script>";
    exit();
}
?>