<?php include 'template/header.php'; ?>

<main id="beranda">
    <div class="relative h-screen w-full flex items-center justify-center text-center text-white">
        
        <div class="absolute top-0 left-0 w-full h-full bg-cover bg-center" style="background-image: url('assets/uploads/gedung.jpg');"></div>
        
        <div class="absolute top-0 left-0 w-full h-full bg-black/30"></div>

        <div class="relative z-90 px-4 pt-32">
            <p class="text-5xl md:text-6xl font-extrabold text-orange-400">Rasakan Cita Rasa</p>
            <h1 class="text-5xl md:text-7xl font-extrabold mt-2">Kopi Duahiji</h1>
            <h2 class="mt-4 text-lg md:text-xl max-w-2xl">
                Kopi premium dengan biji kopi pilihan ayo cobain !!
            </h2>
        </div>
        
    </div>
    <section id="menu" class="bg-[#F5F3EF] py-20 px-4">
    <div class="container mx-auto text-center">
        
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Menu Pilihan Duahiji</h2>
        <p class="text-gray-500 mt-2 mb-12">Nikmati sajian terbaik yang kami siapkan khusus untuk Kamu.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">
            <!-- CARD CIKA -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                <img src="assets/uploads/cika.jpg" alt="Kopi Cika" class="w-full h-56 object-cover">
                <div class="p-6">
                    <h3 class="font-bold text-xl text-gray-800 mb-2">Kopi Cika</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        <span class="font-semibold">Deskripsi rasa:</span> Creamy, Manis, Lembut, dan Seger
                    </p>
                    <p class="font-bold text-lg text-yellow-900">
                        Rp. 18.000
                    </p>
                </div>
                <!-- END CIKA -->
            </div>
            <!-- CARD NASGOR -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                <img src="assets/uploads/NASI GORENG.jpg" alt="Nasi Goreng" class="w-full h-56 object-cover">
                <div class="p-6">
                    <h3 class="font-bold text-xl text-gray-800 mb-2">Nasi Goreng</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        <span class="font-semibold">Deskripsi rasa:</span> Salah satu menu yang recommended di @duahiji.coffe
                    </p>
                    <p class="font-bold text-lg text-yellow-900">
                        Rp. 22.000
                    </p>
                </div>
            </div>
            <!-- END NASGOR -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                <img src="assets/uploads/ciko.jpg" alt="Kopi Ciko" class="w-full h-56 object-cover">
                <div class="p-6">
                    <h3 class="font-bold text-xl text-gray-800 mb-2">Kopi Ciko</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        <span class="font-semibold">Deskripsi rasa:</span> Creamy, Manis, Lembut, dan kopinya lebih strong
                    </p>
                    <p class="font-bold text-lg text-yellow-900">
                        Rp. 18.000
                    </p>
                </div>
            </div>
            </div> </div>
            
</section>
<section id="kontak" class="relative bg-[#4A6C6C] pt-20 pb-40 text-white text-center overflow-hidden">
    <div class="container mx-auto px-4 relative z-10">
        
        <h2 class="text-2xl font-semibold">Apakah Anda puas dengan layanan kami ? 😉</h2>
        <p class="text-white/80 mt-1 mb-8">Jika tidak silahkan hubungi kontak ini di bawah ya !</p>
        
        <div class="bg-black/20 backdrop-blur-sm rounded-2xl max-w-sm mx-auto p-8 space-y-4">
            
            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <div class="bg-white text-gray-800 font-semibold rounded-full py-3 px-6 w-full text-left text-sm">
                    farisahmad667@gmail.com
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 flex-shrink-0" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372.527-.205.973-.478 1.417-.923.445-.444.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 8 0zm0 1.442c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.282.24.705.275 1.486.039.843.047 1.096.047 3.232s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.598.92.2478 2.478 0 0 1-.92.598c-.283.11-.706.24-1.486.275-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.283-.24-.705-.275-1.486-.038-.843-.046-1.096-.046-3.232s.008-2.389.046-3.232c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.843-.038 1.096-.047 3.232-.047zM8 4.887a3.113 3.113 0 1 0 0 6.226 3.113 3.113 0 0 0 0-6.226zM8 9.42a1.442 1.442 0 1 1 0-2.884 1.442 1.442 0 0 1 0 2.884zm5.17-6.095a.722.722 0 1 0 0-1.444.722.722 0 0 0 0 1.444z"/>
                </svg>
                <div class="bg-white text-gray-800 font-semibold rounded-full py-3 px-6 w-full text-left text-sm">
                    @uuuuzii_
                </div>
            </div>

        </div> </div>

    <div class="absolute bottom-0 left-0 w-full h-auto">
        <svg viewBox="0 0 1440 160" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 48.3333C0 48.3333 360 160 720 160C1080 160 1440 48.3333 1440 48.3333V160H0V48.3333Z" fill="#6B4F4F"/>
        </svg>
    </div>
</section>
</main>
<?php include 'template/footer.php'; ?>