<?php 
$page_title = 'Clash of Clans Store - Register';
include 'inc/header.php'; 
?>

<div class="container">
    <div id="alertContainer"></div>
    
    <div class="form-container">
        <h2 class="text-center mb-4">Daftar Akun Baru</h2>
        <form id="registerForm">
            <div class="mb-3">
                <label for="regUsername" class="form-label">Username</label>
                <input type="text" class="form-control" id="regUsername" required>
            </div>
            <div class="mb-3">
                <label for="regEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="regEmail" required>
            </div>
            <div class="mb-3">
                <label for="regPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="regPassword" required>
            </div>
            <div class="mb-3">
                <label for="regPhone" class="form-label">No. Telepon</label>
                <input type="tel" class="form-control" id="regPhone">
            </div>
            <button type="submit" class="btn btn-custom w-100">Daftar</button>
        </form>
        <p class="text-center mt-3">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
    
    <!-- Tabel User -->
    <div class="mt-5">
        <h3 class="text-center mb-4">Daftar Pengguna Terdaftar</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Telepon</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <!-- Data akan diisi JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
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

<?php include 'inc/footer.php'; ?>