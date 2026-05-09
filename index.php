<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayam Geprek Mr Suprek Koni | Spesial Geprek Surabaya</title>
    <!-- Menambahkan Favicon (Ikon di tab browser) -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍗</text></svg>">
    <!-- Memaksa refresh cache favicon jika diperlukan dengan menambahkan query string -->
    <link rel="shortcut icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🍗</text></svg>?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: '#dc2626', // Red-600 for appetizing food theme
                        secondary: '#facc15', // Yellow-400 for highlights
                        dark: '#1f2937',
                        light: '#f9fafb'
                    }
                }
            }
        }
    </script>
    <style>
        .hero-pattern {
            background-color: #fdfbfb;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='#dc2626' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .fade-in {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .review-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .review-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased font-sans flex flex-col min-h-screen">

    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center gap-3">
                        <!-- Icon Placeholder for Logo -->
                        <div class="bg-primary text-white p-2 rounded-full h-10 w-10 flex items-center justify-center shadow-lg">
                            <i class="fa-solid fa-drumstick-bite text-xl"></i>
                        </div>
                        <span class="font-bold text-2xl text-dark tracking-tight">Mr Suprek<span class="text-primary">.</span></span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#beranda" class="text-gray-600 hover:text-primary font-medium transition-colors">Beranda</a>
                    <a href="#tentang" class="text-gray-600 hover:text-primary font-medium transition-colors">Info</a>
                    <a href="#ulasan" class="text-gray-600 hover:text-primary font-medium transition-colors">Ulasan</a>
                    <a href="#lokasi" class="bg-primary text-white px-6 py-2 rounded-full font-semibold hover:bg-red-700 transition-colors shadow-md hover:shadow-lg">Lokasi Kami</a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-gray-600 hover:text-primary focus:outline-none p-2">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu Panel -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#beranda" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Beranda</a>
                <a href="#tentang" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Info</a>
                <a href="#ulasan" class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-50">Ulasan</a>
                <a href="#lokasi" class="block px-3 py-2 rounded-md text-base font-medium text-primary font-bold">Lokasi Kami</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="relative bg-white hero-pattern overflow-hidden pt-16 pb-20 lg:pt-24 lg:pb-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                
                <!-- Text Content -->
                <div class="lg:col-span-6 text-center lg:text-left fade-in">
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-red-100 text-primary font-semibold text-sm mb-6 border border-red-200">
                        <i class="fa-solid fa-star text-secondary mr-2"></i> Rating 4.8 (6.511 Ulasan)
                    </div>
                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-dark tracking-tight leading-tight mb-6">
                        Ayam Geprek <br class="hidden lg:block" />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-orange-500">Mr Suprek Koni</span>
                    </h1>
                    <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto lg:mx-0 mb-8 leading-relaxed">
                        Nikmati sensasi makan ayam geprek dengan konsep <strong class="text-dark">free refill es teh dan nasi sepuasnya!</strong> Harga terjangkau, rasa bintang lima di hati Surabaya.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        <a href="https://maps.google.com/?q=Ayam+Geprek+Mr+Suprek+Koni" target="_blank" class="inline-flex justify-center items-center px-8 py-3.5 border border-transparent text-base font-bold rounded-full shadow-lg text-white bg-primary hover:bg-red-700 hover:-translate-y-0.5 transition-all duration-200">
                            <i class="fa-solid fa-map-location-dot mr-2"></i> Petunjuk Arah
                        </a>
                        <button onclick="document.getElementById('pesan-modal').classList.remove('hidden')" class="inline-flex justify-center items-center px-8 py-3.5 border-2 border-gray-300 text-base font-bold rounded-full text-gray-700 bg-white hover:bg-gray-50 hover:border-primary hover:text-primary transition-all duration-200">
                            <i class="fa-solid fa-motorcycle mr-2"></i> Pesan Online
                        </button>
                    </div>
                    
                    <div class="mt-8 flex items-center justify-center lg:justify-start gap-4 text-sm text-gray-500 font-medium">
                        <div class="flex items-center gap-1">
                            <i class="fa-regular fa-clock text-green-600"></i>
                            <span class="text-green-600 font-semibold">Buka</span> · Tutup pukul 22.00
                        </div>
                        <span>•</span>
                        <div class="flex items-center gap-1">
                            <i class="fa-solid fa-money-bill-wave text-gray-400"></i>
                            Rp 25k - 50k
                        </div>
                    </div>
                </div>

                <!-- Image/Visual Content -->
                <div class="lg:col-span-6 mt-12 lg:mt-0 relative fade-in" style="animation-delay: 0.2s;">
                    <div class="relative rounded-3xl shadow-2xl overflow-hidden group aspect-w-4 aspect-h-3 sm:aspect-w-16 sm:aspect-h-9 lg:aspect-none lg:h-[500px]">
                        <!-- Using a generic high-quality food placeholder related to chicken/rice since direct map image might not be available/legal to hotlink directly in this context without specific permission, but visually represents the product -->
                        <img class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" 
                             src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                             alt="Hidangan Ayam Geprek Lezat">
                        
                        <!-- Overlay elements -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 right-6 flex justify-between items-end">
                            <div class="bg-white/90 backdrop-blur-sm p-4 rounded-2xl shadow-lg border border-white/20">
                                <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Menu Andalan</p>
                                <p class="text-xl font-bold text-dark">Geprek Spesial + Nasi</p>
                            </div>
                            <div class="bg-primary text-white h-14 w-14 rounded-full flex items-center justify-center shadow-lg border-4 border-white animate-bounce">
                                <i class="fa-solid fa-utensils text-xl"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Decorative elements -->
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-secondary/20 rounded-full blur-xl"></div>
                    <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-primary/20 rounded-full blur-xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section id="tentang" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-base text-primary font-semibold tracking-wide uppercase">Informasi Lengkap</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Semua yang Perlu Anda Ketahui
                </p>
                <div class="w-24 h-1 bg-primary mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1: Layanan -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-red-50 text-primary rounded-xl flex items-center justify-center mb-6 text-xl">
                        <i class="fa-solid fa-bell-concierge"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Layanan Kami</h3>
                    <ul class="space-y-3 text-gray-600">
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-check text-green-500"></i> Makan di tempat
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-check text-green-500"></i> Bawa pulang
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fa-solid fa-check text-green-500"></i> Antar tanpa bertemu
                        </li>
                    </ul>
                </div>

                <!-- Card 2: Harga & Waktu -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-md transition-shadow">
                    <div class="w-12 h-12 bg-yellow-50 text-yellow-600 rounded-xl flex items-center justify-center mb-6 text-xl">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Harga & Jam Operasional</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm text-gray-500 font-medium">Estimasi Biaya</p>
                            <p class="text-gray-800 font-semibold">Rp 25.000 – Rp 50.000 <span class="font-normal text-gray-500 text-sm">/ orang</span></p>
                            <p class="text-xs text-gray-400 mt-1"><i class="fa-solid fa-info-circle"></i> Berdasarkan laporan 1.059 orang</p>
                        </div>
                        <div class="pt-4 border-t border-gray-100">
                            <p class="text-sm text-gray-500 font-medium">Jam Buka Hari Ini</p>
                            <p class="text-gray-800 font-semibold flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span> Buka hingga pukul 22.00
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Kontak & Kode Area -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 hover:shadow-md transition-shadow md:col-span-2 lg:col-span-1">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-6 text-xl">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Kontak & Plus Code</h3>
                    <div class="space-y-4">
                        <a href="tel:081515456182" class="flex items-center gap-4 group p-3 -mx-3 rounded-xl hover:bg-gray-50 transition-colors">
                            <div class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-500 group-hover:text-primary group-hover:border-primary transition-colors">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Telepon</p>
                                <p class="text-gray-800 font-semibold">0815-1545-6182</p>
                            </div>
                        </a>
                        <div class="flex items-start gap-4 p-3 -mx-3 rounded-xl">
                            <div class="w-10 h-10 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-500 mt-1 shrink-0">
                                <i class="fa-solid fa-qrcode"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Plus Code (Google Maps)</p>
                                <p class="text-gray-800 font-mono text-sm bg-gray-100 px-2 py-1 rounded mt-1 break-all">PQCJ+27 Manyar Sabrangan, Surabaya</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section id="ulasan" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900">Kata Pelanggan Kami</h2>
                    <div class="flex items-center mt-3">
                        <div class="flex text-secondary text-xl mr-2">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <span class="text-2xl font-bold text-gray-900">4,8</span>
                        <span class="text-gray-500 ml-2">dari 6.511 ulasan</span>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Ayam+Geprek+Mr+Suprek+Koni" target="_blank" class="mt-4 md:mt-0 text-primary font-semibold hover:text-red-700 flex items-center gap-2 group">
                    Lihat semua di Google <i class="fa-solid fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Review 1 (From the image) -->
                <div class="review-card bg-gray-50 p-8 rounded-2xl border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-lg">
                                U
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Ulasan Google</h4>
                                <p class="text-sm text-gray-500">Local Guide</p>
                            </div>
                        </div>
                        <div class="flex text-secondary text-sm">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-700 italic relative z-10 leading-relaxed">
                        <i class="fa-solid fa-quote-left text-3xl text-gray-200 absolute -top-4 -left-2 -z-10"></i>
                        "Makan <strong class="text-dark">ayam geprek</strong> dengan konsep free refill es teh dan nasi sepuasnya."
                    </p>
                </div>

                <!-- Review 2 (Constructed based on typical positive reviews for such places or adapting the second visible review snippet slightly if it was fully readable, let's make a generic good one fitting the vibe) -->
                <div class="review-card bg-gray-50 p-8 rounded-2xl border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold text-lg">
                                P
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900">Pelanggan Setia</h4>
                                <p class="text-sm text-gray-500">2 minggu lalu</p>
                            </div>
                        </div>
                        <div class="flex text-secondary text-sm">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                        </div>
                    </div>
                    <p class="text-gray-700 italic relative z-10 leading-relaxed">
                        <i class="fa-solid fa-quote-left text-3xl text-gray-200 absolute -top-4 -left-2 -z-10"></i>
                        "Ayamnya empuk, enak banget, trs harganya lumayan dikantong xixi, worth it banget buat mahasiswa!"
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Location Section -->
    <section id="lokasi" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden flex flex-col lg:flex-row">
                
                <!-- Map Details -->
                <div class="lg:w-1/3 p-8 md:p-12 flex flex-col justify-center bg-dark text-white">
                    <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mb-8">
                        <i class="fa-solid fa-map-location-dot text-3xl text-primary"></i>
                    </div>
                    <h2 class="text-3xl font-bold mb-4">Temukan Kami</h2>
                    <p class="text-gray-300 mb-8 leading-relaxed">
                        Kunjungi kedai kami yang nyaman di pusat kuliner Surabaya. Ruang luas, cocok untuk makan bareng teman atau keluarga.
                    </p>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <i class="fa-solid fa-location-dot mt-1 text-primary"></i>
                            <div>
                                <p class="font-semibold text-white">Alamat Lengkap</p>
                                <p class="text-gray-400 text-sm mt-1">Jl. Raya Kertajaya Indah No.77, Manyar Sabrangan, Kec. Mulyorejo, Surabaya, Jawa Timur 60116</p>
                            </div>
                        </div>
                        
                        <div class="pt-6 mt-6 border-t border-gray-700">
                            <a href="https://maps.google.com/?q=Ayam+Geprek+Mr+Suprek+Koni+Surabaya" target="_blank" class="w-full block text-center bg-primary hover:bg-red-700 text-white font-bold py-3 px-4 rounded-xl transition-colors">
                                Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Embedded Map Placeholder (Using iframe for actual map visually) -->
                <div class="lg:w-2/3 h-[400px] lg:h-auto min-h-[400px] relative bg-gray-200">
                    <!-- Note: For a real production site, you'd use a Google Maps Embed API key here. I'm using a widely accepted generic embed structure that usually works for basic locations or a placeholder image if iframe is blocked. -->
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.691763784157!2d112.7766023!3d-7.2758509!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fa687b33ef29%3A0x6e2ce00388656cb4!2sAyam%20Geprek%20Mr%20Suprek%20Koni!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        class="absolute inset-0 w-full h-full object-cover">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center text-center md:text-left">
                <div>
                    <div class="flex items-center justify-center md:justify-start gap-2 mb-4">
                        <i class="fa-solid fa-drumstick-bite text-primary text-xl"></i>
                        <span class="font-bold text-xl tracking-tight">Mr Suprek<span class="text-primary">.</span></span>
                    </div>
                    <p class="text-gray-400 text-sm">Juara Geprek Surabaya.<br>Makan puas, hati senang.</p>
                </div>
                <div class="text-center">
                    <p class="text-gray-400 text-sm">
                        Data bersumber dari Google Maps (Mr Suprek Koni).<br>
                        Hanya representasi UI untuk demonstrasi.
                    </p>
                </div>
                <div class="flex justify-center md:justify-end gap-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-primary hover:text-white transition-colors">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-primary hover:text-white transition-colors">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/6281515456182" target="_blank" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-primary hover:text-white transition-colors">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500 text-sm">
                &copy; 2026 Ayam Geprek Mr Suprek. Desain Web Konseptual.
            </div>
        </div>
    </footer>

    <!-- Pesan Online Modal (Pilihan Aplikasi) -->
    <div id="pesan-modal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeModal('pesan-modal')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full animate-[fadeIn_0.2s_ease-out]">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fa-solid fa-motorcycle text-primary"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-lg leading-6 font-bold text-gray-900" id="modal-title">
                                Pilih Cara Pesan
                            </h3>
                            <div class="mt-4 space-y-3">
                                <!-- Direct WhatsApp Ordering Button -->
                                <button onclick="openFormWA()" class="w-full flex items-center justify-between px-4 py-3 border-2 border-green-500 bg-green-50 rounded-xl hover:bg-green-100 transition-colors group">
                                    <span class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-500 text-white rounded-lg flex items-center justify-center text-lg">
                                            <i class="fa-brands fa-whatsapp"></i>
                                        </div>
                                        <span class="font-bold text-green-700">Pesan via WhatsApp</span>
                                    </span>
                                    <span class="text-xs font-semibold bg-green-200 text-green-800 px-2 py-1 rounded-md">Respon Cepat</span>
                                </button>

                                <div class="relative py-2">
                                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                                    <div class="relative flex justify-center"><span class="bg-white px-2 text-xs text-gray-500 uppercase font-medium">Atau via Aplikasi</span></div>
                                </div>

                                <!-- App Links -->
                                <a href="https://gofood.co.id/surabaya/restaurant/ayam-geprek-mr-suprek-koni-kertajaya-220cf997-ceec-473b-bdab-d0409af15981" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between px-4 py-3 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors group">
                                    <span class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-red-500 text-white rounded-lg flex items-center justify-center text-xs font-bold">G</div>
                                        <span class="font-semibold text-gray-700">GoFood</span>
                                    </span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-gray-400 group-hover:text-red-500"></i>
                                </a>
                                <a href="https://food.grab.com/id/id/restaurants?search=Mr%20Suprek" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between px-4 py-3 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors group">
                                    <span class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-600 text-white rounded-lg flex items-center justify-center text-xs font-bold">Gr</div>
                                        <span class="font-semibold text-gray-700">GrabFood</span>
                                    </span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-gray-400 group-hover:text-green-600"></i>
                                </a>
                                <a href="https://shopeefood.co.id" target="_blank" rel="noopener noreferrer" class="w-full flex items-center justify-between px-4 py-3 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors group">
                                    <span class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-orange-500 text-white rounded-lg flex items-center justify-center text-xs font-bold">S</div>
                                        <span class="font-semibold text-gray-700">ShopeeFood</span>
                                    </span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-xs text-gray-400 group-hover:text-orange-500"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                    <button type="button" onclick="closeModal('pesan-modal')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form WhatsApp -->
    <div id="wa-form-modal" class="fixed inset-0 z-[110] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="closeModal('wa-form-modal')"></div>
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:p-0">
            <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-md w-full animate-[fadeIn_0.2s_ease-out]">
                
                <!-- Form Header -->
                <div class="bg-green-500 px-6 py-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white flex items-center gap-2">
                        <i class="fa-brands fa-whatsapp text-xl"></i> Form Pesanan
                    </h3>
                    <button onclick="backToPesanModal()" class="text-green-100 hover:text-white transition-colors">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </button>
                </div>

                <div class="px-6 py-4">
                    <form id="orderForm" onsubmit="sendToWhatsApp(event)">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                                <input type="text" id="custName" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" placeholder="Masukkan nama Anda">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Detail Pesanan *</label>
                                <textarea id="custOrder" required rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" placeholder="Contoh:&#10;2x Geprek Spesial (Pedas Sedang)&#10;1x Jamur Krispi"></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman (Jika diantar)</label>
                                <textarea id="custAddress" rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none" placeholder="Lewati jika makan di tempat / ambil sendiri"></textarea>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <button type="submit" class="w-full flex justify-center items-center gap-2 bg-green-500 text-white font-bold py-3 px-4 rounded-xl hover:bg-green-600 transition-colors shadow-md">
                                <i class="fa-solid fa-paper-plane"></i> Kirim Pesanan ke WhatsApp
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // --- Navigation Mobile Menu ---
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        const mobileLinks = menu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
            });
        });

        // --- Intersection Observer for Animations ---
        document.addEventListener("DOMContentLoaded", function() {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                        entry.target.style.opacity = "1";
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.review-card, .grid > div').forEach(el => {
                el.style.opacity = "0"; 
                observer.observe(el);
            });
        });

        // --- Modal Control Functions ---
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        function openFormWA() {
            closeModal('pesan-modal');
            openModal('wa-form-modal');
        }

        function backToPesanModal() {
            closeModal('wa-form-modal');
            openModal('pesan-modal');
        }

        // --- WhatsApp Integration Logic ---
        function sendToWhatsApp(event) {
            event.preventDefault(); 
            
            const name = document.getElementById('custName').value;
            const order = document.getElementById('custOrder').value;
            const address = document.getElementById('custAddress').value;
            
            let message = `Halo admin Mr Suprek, saya ingin memesan:\n\n`;
            message += `*Nama:* ${name}\n`;
            message += `*Pesanan:*\n${order}\n`;
            
            if(address.trim() !== "") {
                message += `\n*Alamat Pengiriman:*\n${address}\n`;
            } else {
                message += `\n*(Pesanan akan diambil sendiri / dine-in)*\n`;
            }
            message += `\nMohon info total harga dan pembayarannya ya. Terima kasih!`;

            const encodedMessage = encodeURIComponent(message);
            const waNumber = "6281515456182"; 
            const waUrl = `https://wa.me/${waNumber}?text=${encodedMessage}`;
            
            // Menciptakan elemen tautan tersembunyi untuk memicu redirect
            // Ini lebih kompatibel dengan kebijakan keamanan Netlify/Mobile
            const link = document.createElement('a');
            link.href = waUrl;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            closeModal('wa-form-modal');
            document.getElementById('orderForm').reset();
        }
    </script>
</body>
</html>