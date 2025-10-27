// Menunggu sampai seluruh halaman HTML selesai dimuat
document.addEventListener('DOMContentLoaded', function() {
    
    // Ambil semua elemen yang kita butuhkan dari halaman
    const quantityInputs = document.querySelectorAll('.menu-quantity');
    const totalDisplay = document.getElementById('total-bayar-display');
    const totalHidden = document.getElementById('total-bayar-hidden');
    const resetBtn = document.getElementById('reset-btn');

    // Ini adalah fungsi utama untuk menghitung total pesanan
    function calculateTotal() {
        let total = 0;
        
        // Loop melalui setiap input jumlah menu
        quantityInputs.forEach(input => {
            const harga = parseFloat(input.dataset.harga); // Ambil harga dari atribut data-harga
            const quantity = parseInt(input.value);      // Ambil jumlah yang diinput
            
            // Pastikan harga dan jumlah adalah angka yang valid
            if (!isNaN(harga) && !isNaN(quantity)) {
                total += harga * quantity; // Kalikan harga dengan jumlah, lalu tambahkan ke total
            }
        });

        // Tampilkan total di kotak yang bisa dilihat user, dengan format Rupiah
        totalDisplay.value = total.toLocaleString('id-ID');
        
        // Simpan total di input tersembunyi (hidden) sebagai angka biasa untuk dikirim ke server
        totalHidden.value = total;
    }

    // Jalankan fungsi calculateTotal setiap kali ada perubahan pada salah satu input jumlah
    quantityInputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });

    // Jalankan fungsi calculateTotal saat tombol reset di-klik
    resetBtn.addEventListener('click', () => {
        // Beri sedikit jeda agar form sempat di-reset oleh browser sebelum kita hitung ulang totalnya
        setTimeout(calculateTotal, 0);
    });

    // Panggil fungsi sekali saat halaman pertama kali dimuat untuk memastikan totalnya "0"
    calculateTotal();
});