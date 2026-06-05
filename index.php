<?php 
$page_title = 'Clash of Clans Store - Home';
include 'inc/header.php'; 
?>

<!-- Alert Container -->
<div id="alertContainer" class="container mt-3"></div>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1>Clash of Clans Store</h1>
                <p class="lead">Tempat terbaik untuk para Chief mendapatkan berbagai kebutuhan dan perlengkapan favorit dari dunia Clash of Clans.</p>
                <p class="lead">Kami hadir untuk memberikan pengalaman belanja yang mudah, aman, dan menyenangkan bagi seluruh penggemar Clash of Clans.</p>
                <p class="lead">Di sini kamu bisa menemukan berbagai produk menarik, penawaran spesial, dan item pilihan yang siap mendukung petualanganmu membangun desa terkuat. Dengan tampilan yang sederhana dan layanan yang terpercaya, kami berharap setiap kunjungan memberikan pengalaman terbaik untukmu.</p>
                <p class="lead">Terima kasih telah mengunjungi Clash of Clans Store. Siapkan pasukanmu, tingkatkan pertahananmu, dan jadilah Chief terhebat! nagut</p>
                <a href="detail-produk.php" class="btn btn-light btn-lg">Lihat Produk</a>
                <a href="register.php" class="btn btn-outline-light btn-lg ms-2">Daftar Sekarang</a>
            </div>
            <div class="col-lg-6">
                <img src="images/Clash-of-Clans-Logo.png" alt="" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- Item Produk Section -->
<div class="container my-5">
    <h2 class="text-center mb-5">Produk Unggulan Kami</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="images/Latar1.png" class="card-img-top" alt="Batik">
                <div class="card-body">
                    <h5 class="card-title">Latar Clash of Dragon</h5>
                    <p class="card-text"> "Clash of Dragons" adalah konten kosmetik (pemandangan/scenery) terbesar pertama dalam sejarah, Pemandangan ini mengusung konsep dunia fantasi epik di atas awan, menampilkan pertempuran kolosal antara berbagai faksi melawan</p>
                    <p class="fw-bold text-primary">Rp590.000</p>
                    <button class="btn btn-custom" onclick="showProdukDetail('Batik Tulis', 'Batik tulis handmade dengan kualitas premium', 'Rp 250.000')">
                        Detail
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="images/Latar2.png" class="card-img-top" alt="Kopi">
                <div class="card-body">
                    <h5 class="card-title">Latar Tahun China</h5>
                    <p class="card-text">Latar Tahun Ular (Year of the Snake) adalah Pemandangan Legendaris bernuansa Imlek yang dirilis untuk menyambut Tahun Ular Kayu. Kosmetik ini menampilkan kuil misterius, lentera merah, petasan, dan ular kuno.</p>
                    <p class="fw-bold text-primary">Rp600.000</p>
                    <button class="btn btn-custom" onclick="showProdukDetail('Kopi Arabika', 'Kopi arabika premium grade 1', 'Rp 85.000')">
                        Detail
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="images/Latar3.png" class="card-img-top" alt="Tas Rajut">
                <div class="card-body">
                    <h5 class="card-title">Latar Kuda Api</h5>
                    <p class="card-text">Pohon sakura berwarna merah muda dan bangunan kuil bergaya tradisional Tiongkok.</p>
                    <p class="fw-bold text-primary">Rp500.000 </p>
                    <button class="btn btn-custom" onclick="showProdukDetail('Tas Rajut', 'Tas rajut tangan eksklusif', 'Rp 120.000')">
                        Detail
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Testimoni Section -->
<div class="container my-5">
    <h2 class="text-center mb-5">Apa Kata Pelanggan Kami?</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="testimoni-card text-center">
                <img src="https://randomuser.me/api/portraits/women/1.jpg" alt="Customer">
                <p class="testimoni-text">"Bagus banget,Cepet banget masuknya. Recommended!"</p>
                <h6 class="mt-3">- Siti Nurhaliza</h6>
                <div class="text-warning">★★★★★</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimoni-card text-center">
                <img src="https://randomuser.me/api/portraits/men/1.jpg" alt="Customer">
                <p class="testimoni-text">"Latarnya bagus banget! Punya detail yang bagus. Bakal beli lagi."</p>
                <h6 class="mt-3">- Ahmad Rizki</h6>
                <div class="text-warning">★★★★★</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimoni-card text-center">
                <img src="https://randomuser.me/api/portraits/women/2.jpg" alt="Customer">
                <p class="testimoni-text">"Bagus banget. Harganya terjangkau untuk Sebuah item online."</p>
                <h6 class="mt-3">- Dewi Lestari</h6>
                <div class="text-warning">★★★★☆</div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="container">
    <div class="cta-section text-center text-white">
        <h2>Siap Memulai Bisnis Bersama Kami?</h2>
        <p class="lead">Daftarkan diri Anda sekarang dan dapatkan berbagai keuntungan menjadi member Clash of Clans Store!</p>
        <a href="register.php" class="btn btn-light btn-lg">Daftar Sekarang</a>
    </div>
</div>

<!-- Modal Info -->
<div class="modal fade" id="infoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="infoModalLabel">Informasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="infoModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Produk -->
<div class="modal fade" id="produkModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="produkModalLabel">Detail Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="produkModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>