<?php
// Gunakan header simpel kita
include 'template/header_form.php';
include 'config/database.php';

// Cek apakah ada ID yang dikirim
if (!isset($_GET['id'])) {
    header("Location: cart.php");
    exit();
}

$id_pesanan = $_GET['id'];

// 1. Ambil data pesanan utama
$query_pesanan = "SELECT * FROM pesanan WHERE id = $id_pesanan";
$result_pesanan = mysqli_query($koneksi, $query_pesanan);
$pesanan = mysqli_fetch_assoc($result_pesanan);

// 2. Ambil detail item pesanan dan simpan dalam array agar mudah diakses
$query_detail = "SELECT * FROM detail_pesanan WHERE id_pesanan = $id_pesanan";
$result_detail = mysqli_query($koneksi, $query_detail);

$pesanan_items = [];
while ($item = mysqli_fetch_assoc($result_detail)) {
    // Formatnya: [id_menu => jumlah]
    $pesanan_items[$item['id_menu']] = $item['jumlah'];
}
?>

<div class="min-h-screen flex items-center justify-center py-12">
    <div class="w-full max-w-lg p-8 bg-white rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Edit Pesanan</h1>

        <form id="pemesanan-form" action="proses/proses_edit_pesan.php" method="POST">
            <input type="hidden" name="id_pesanan" value="<?= $id_pesanan; ?>">
            
            <div class="space-y-6">
                <div>
                    <label for="nama" class="block font-bold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama_lengkap" value="<?= htmlspecialchars($pesanan['nama_pelanggan']); ?>" class="w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800" required>
                </div>
                
                <div>
                    <label class="block font-bold text-gray-700 mb-3">Menu Pesanan</label>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">Kopi Ciko</p>
                                <p class="text-sm text-gray-500">Rp. 18.000</p>
                            </div>
                            <input type="number" min="0" value="<?= $pesanan_items[1] ?? 0; ?>" name="qty[1]" data-harga="18000" class="menu-quantity w-20 p-2 text-center border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800">
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">Kopi Cika</p>
                                <p class="text-sm text-gray-500">Rp. 18.000</p>
                            </div>
                            <input type="number" min="0" value="<?= $pesanan_items[2] ?? 0; ?>" name="qty[2]" data-harga="18000" class="menu-quantity w-20 p-2 text-center border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800">
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">Nasi Goreng</p>
                                <p class="text-sm text-gray-500">Rp. 22.000</p>
                            </div>
                            <input type="number" min="0" value="<?= $pesanan_items[3] ?? 0; ?>" name="qty[3]" data-harga="22000" class="menu-quantity w-20 p-2 text-center border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800">
                        </div>
                    </div>
                </div>

                <hr class="my-6">
                
                <div class="flex items-center justify-between">
                    <label class="block font-bold text-lg text-gray-800">Total Bayar (Rp.)</label>
                    <input type="text" id="total-bayar-display" class="w-48 p-2 text-right font-bold text-xl bg-gray-100 border-transparent rounded-md" value="0" readonly>
                </div>
                
                <input type="hidden" id="total-bayar-hidden" name="total_bayar">

                <div class="flex gap-4 pt-4">
                    <button type="submit" class="w-full py-2 px-4 bg-blue-700 text-white font-bold rounded-lg hover:bg-blue-800 transition-colors">Update Pesanan</button>
                    <a href="cart.php" class="w-full text-center py-2 px-4 bg-gray-500 text-white font-bold rounded-lg hover:bg-gray-600 transition-colors">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/order.js"></script>

<?php 
include 'template/footer.php'; 
?>