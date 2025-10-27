<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duahiji Coffee</title>
    <link href="assets/css/style.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Menetapkan font default jika menggunakan Google Fonts */
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">

    <nav class="fixed top-0 left-0 w-full z-10 p-6">
        <div class="container mx-auto flex justify-between items-center">
            
            <div class="text-white text-2xl font-bold">
                <a href="#">Duahiji</a>
            </div>

            <div class="main-nav-links hidden md:flex items-center bg-[#5D4037] bg-opacity-80 rounded-full px-4 py-2 space-x-2">
                <a href="#beranda" class="px-4 py-2 text-white hover:bg-black/20 rounded-full">Beranda</a>
                <a href="#menu" class="px-4 py-2 text-white hover:bg-black/20 rounded-full">Menu</a>
                <a href="#kontak" class="px-4 py-2 text-white hover:bg-black/20 rounded-full">Kontak</a>
            </div>

            <div class="flex items-center space-x-5">
                <a href="cart.php" class="text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white p-1 bg-black bg-opacity-50 rounded-full" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </a>
                <a href="tambah.php" class="bg-green-500 text-white font-bold py-2 px-5 rounded-full hover:bg-green-600 transition-colors">
                    Order
                </a>
            </div>

        </div>
    </nav>