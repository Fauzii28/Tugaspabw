<?php
// Gunakan header simpel kita
include 'template/header_form.php';
?>

<div class="min-h-screen flex items-center justify-center py-12">
    <div class="w-full max-w-lg p-8 bg-white rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Form Pemesanan</h1>

        <form id="pemesanan-form" action="proses/proses_pesan.php" method="POST">
            <div class="space-y-6">
                <div>
                    <label for="nama" class="block font-bold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama_lengkap" placeholder="Masukkan Nama Lengkap" class="w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800" required>
                </div>
                
                <div>
                    <label class="block font-bold text-gray-700 mb-3">Menu Pesanan</label>
                    <div class="space-y-4">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">Kopi Ciko</p>
                                <p class="text-sm text-gray-500">Rp. 18.000</p>
                            </div>
                            <input type="number" min="0" value="0" name="qty[1]" data-harga="18000" class="menu-quantity w-20 p-2 text-center border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800">
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">Kopi Cika</p>
                                <p class="text-sm text-gray-500">Rp. 18.000</p>
                            </div>
                            <input type="number" min="0" value="0" name="qty[2]" data-harga="18000" class="menu-quantity w-20 p-2 text-center border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800">
                        </div>

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="font-semibold text-gray-800">Nasi Goreng</p>
                                <p class="text-sm text-gray-500">Rp. 22.000</p>
                            </div>
                            <input type="number" min="0" value="0" name="qty[3]" data-harga="22000" class="menu-quantity w-20 p-2 text-center border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-yellow-800">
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
                    <button type="submit" class="w-full py-2 px-4 bg-green-700 text-white font-bold rounded-lg hover:bg-green-800 transition-colors">Kirim Pesanan</button>
                    <button type="reset" id="reset-btn" class="w-full py-2 px-4 bg-red-700 text-white font-bold rounded-lg hover:bg-red-800 transition-colors">Reset</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="assets/js/order.js"></script>

<?php 
include 'template/footer.php'; 
?>