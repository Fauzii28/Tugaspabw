<?php
include '../config/database.php';

if (isset($_GET['id'])) {
    $id_pesanan = $_GET['id'];

    // PENTING: Hapus dulu semua detail pesanan yang terkait
    $query_delete_detail = "DELETE FROM detail_pesanan WHERE id_pesanan = $id_pesanan";
    mysqli_query($koneksi, $query_delete_detail);

    // Setelah detailnya bersih, baru hapus pesanan utamanya
    $query_delete_pesanan = "DELETE FROM pesanan WHERE id = $id_pesanan";
    
    if (mysqli_query($koneksi, $query_delete_pesanan)) {
        // Jika berhasil, kembali ke halaman cart
        header("Location: ../cart.php");
        exit();
    } else {
        echo "Error: Gagal menghapus pesanan.";
    }
} else {
    // Jika tidak ada ID, kembali ke halaman cart
    header("Location: ../cart.php");
    exit();
}
?>