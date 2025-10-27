<?php
// Gunakan header simpel, karena ini halaman admin/data
include 'template/header_form.php';
include 'config/database.php';

// Ambil semua data dari tabel pesanan, diurutkan dari yang terbaru
$query_pesanan = "SELECT * FROM pesanan ORDER BY id DESC";
$result_pesanan = mysqli_query($koneksi, $query_pesanan);
?>

<div class="container mx-auto p-8">
    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800">Data Pesan</h1>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full bg-white">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="w-1/12 text-left py-3 px-4 uppercase font-semibold text-sm">No</th>
                    <th class="w-3/12 text-left py-3 px-4 uppercase font-semibold text-sm">Nama Lengkap</th>
                    <th class="w-2/12 text-left py-3 px-4 uppercase font-semibold text-sm">Total Bayar (Rp.)</th>
                    <th class="w-4/12 text-left py-3 px-4 uppercase font-semibold text-sm">Pesan</th>
                    <th class="w-2/12 text-center py-3 px-4 uppercase font-semibold text-sm">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700">
                <?php if (mysqli_num_rows($result_pesanan) > 0): ?>
                    <?php $no = 1; while ($pesanan = mysqli_fetch_assoc($result_pesanan)): ?>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="text-left py-3 px-4"><?= $no++; ?></td>
                            <td class="text-left py-3 px-4"><?= htmlspecialchars($pesanan['nama_pelanggan']); ?></td>
                            <td class="text-left py-3 px-4"><?= number_format($pesanan['total_harga'], 0, ',', '.'); ?></td>
                            <td class="text-left py-3 px-4 text-sm">
                                <?php
                                // Query untuk mengambil detail pesanan untuk setiap pesanan
                                $id_pesanan = $pesanan['id'];
                                $query_detail = "SELECT dp.jumlah, m.nama_menu 
                                                 FROM detail_pesanan dp 
                                                 JOIN menu m ON dp.id_menu = m.id 
                                                 WHERE dp.id_pesanan = $id_pesanan";
                                $result_detail = mysqli_query($koneksi, $query_detail);
                                
                                $detail_items = [];
                                while ($detail = mysqli_fetch_assoc($result_detail)) {
                                    $detail_items[] = htmlspecialchars($detail['nama_menu']) . ' (x' . $detail['jumlah'] . ')';
                                }
                                echo implode(', ', $detail_items);
                                ?>
                            </td>
                            <td class="text-center py-3 px-4">
                                <a href="edit_pesanan.php?id=<?= $pesanan['id']; ?>" class="text-blue-500 hover:text-blue-700 font-semibold">Edit</a>
                                <a href="proses/hapus_pesanan.php?id=<?= $pesanan['id']; ?>" class="text-red-500 hover:text-red-700 font-semibold ml-4" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">Belum ada data pesanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'template/footer.php'; ?>