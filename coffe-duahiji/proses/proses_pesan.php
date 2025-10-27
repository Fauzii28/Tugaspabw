<?php
include '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pastikan data yang diterima tidak kosong
    if (empty($_POST['nama_lengkap']) || !isset($_POST['qty'])) {
        die("Error: Data tidak lengkap.");
    }

    $nama_lengkap = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $total_bayar = (int)$_POST['total_bayar']; // Jadikan integer
    $quantities = $_POST['qty'];

    // Simpan data pesanan utama
    $query_pesanan = "INSERT INTO pesanan (nama_pelanggan, total_harga, tanggal_pesan) VALUES ('$nama_lengkap', '$total_bayar', NOW())";
    
    if (mysqli_query($koneksi, $query_pesanan)) {
        $id_pesanan_terakhir = mysqli_insert_id($koneksi);

        // Siapkan query untuk detail pesanan (lebih aman dengan prepared statement)
        $stmt = mysqli_prepare($koneksi, "INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan) VALUES (?, ?, ?, ?)");

        foreach ($quantities as $id_menu => $jumlah) {
            $id_menu = (int)$id_menu;
            $jumlah = (int)$jumlah;

            // Hanya simpan item yang jumlahnya lebih dari 0
            if ($jumlah > 0) {
                // Ambil harga asli dari DB untuk keamanan
                $menu_result = mysqli_query($koneksi, "SELECT harga FROM menu WHERE id = $id_menu");
                if ($menu = mysqli_fetch_assoc($menu_result)) {
                    $harga_satuan = $menu['harga'];

                    // Bind parameter ke prepared statement
                    mysqli_stmt_bind_param($stmt, "iiid", $id_pesanan_terakhir, $id_menu, $jumlah, $harga_satuan);
                    
                    // Eksekusi statement
                    mysqli_stmt_execute($stmt);
                }
            }
        }
        mysqli_stmt_close($stmt);
        
    
        echo "<script>alert('Pesanan berhasil dikirim!'); window.location.href='../cart.php';</script>";
        exit();

    } else {
        echo "Error: Gagal menyimpan pesanan utama. " . mysqli_error($koneksi);
    }
}
?>