<?php 
$page_title = 'Cash of Clans Store - Detail Produk';
include 'inc/header.php'; 
?>

<div class="container my-5">
    <h1 class="text-center mb-5">Detail Produk UMKM</h1>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <img src="https://via.placeholder.com/500x400?text=Produk+Detail" alt="Produk Detail" class="detail-produk-img shadow">
        </div>
        <div class="col-md-6">
            <div class="produk-info">
                <h2>Produk Unggulan UMKM Store</h2>
                <p class="text-muted">Kategori: Fashion & Lifestyle</p>
                <h3 class="text-primary">Mulai dari Rp 75.000</h3>
                <p>Kami menyediakan berbagai produk UMKM berkualitas yang diproses secara handmade oleh pengrajin lokal terbaik. Setiap produk memiliki keunikan dan kualitas tersendiri.</p>
                
                <h5 class="mt-4">Spesifikasi:</h5>
                <ul>
                    <li>Bahan berkualitas premium</li>
                    <li>Handmade oleh pengrajin lokal</li>
                    <li>Desain eksklusif dan unik</li>
                    <li>Garansi kepuasan 100%</li>
                </ul>
                
                <button class="btn btn-custom mt-3" onclick="showModal('Info', 'Produk berhasil ditambahkan ke keranjang!')">
                    <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
    
    <!-- Tabel Detail Produk -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="text-center mb-4">Informasi Lengkap Produk</h3>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Saku penuh permata</td>
                            <td>80 x</td>
                            <td>Rp 8.000</td>
                        </tr>
                        <tr>
                            <td>Tumpukan Permata</td>
                            <td>500 x</td>
                            <td>Rp 42.000</td>
                        </tr>
                        <tr>
                            <td>Kantong permata</td>
                            <td>1.200</td>
                            <td>Rp 79.000</td>
                        </tr>
                        <tr>
                            <td>Helm penuh permata</td>
                            <td>1.850 x</td>
                            <td>Rp 119.000</td>
                        </tr>
                        <tr>
                            <td>karung permata</td>
                            <td>2.500 x</td>
                            <td>Rp 159.000</td>
                        </tr>
                        <tr>
                            <td>Kotak Perhiasan</td>
                            <td>6.500 x</td>
                            <td>Rp 339.000</td>
                        </tr>
                        <tr>
                            <td>Kotak Perhiasan</td>
                            <td>14.000 x</td>
                            <td>Rp 799.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="infoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Informasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="infoModalBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>