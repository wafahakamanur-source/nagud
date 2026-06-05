// Data produk statis untuk tabel
let produkData = [
    { id: 1, nama: "Saku penuh Permata", Jumlah: "80 x", harga: "Rp 8.000",},
    { id: 2, nama: "Tumpukan permata", Jumlah: "500 x", harga: "Rp 42.000",},
    { id: 3, nama: "Tas Rajut", Jumlah: "1.200", harga: "Rp 79.000",}
];

// Data user untuk register (disimpan di localStorage)
let users = JSON.parse(localStorage.getItem('users')) || [];

// Fungsi untuk menampilkan tabel produk
function displayProdukTable() {
    const tableBody = document.getElementById('produkTableBody');
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    produkData.forEach(produk => {
        const row = tableBody.insertRow();
        row.innerHTML = `
            <td>${produk.id}</td>
            <td>${produk.Nama}</td>
            <td>${produk.Jumlah}</td>
            <td>${produk.Harga}</td>
        `;
    });
}

// Fungsi untuk menampilkan tabel user
function displayUserTable() {
    const tableBody = document.getElementById('userTableBody');
    if (!tableBody) return;
    
    tableBody.innerHTML = '';
    users.forEach((user, index) => {
        const row = tableBody.insertRow();
        row.innerHTML = `
            <td>${index + 1}</td>
            <td>${user.username}</td>
            <td>${user.email}</td>
            <td>${user.phone || '-'}</td>
        `;
    });
}

// Fungsi register
function registerUser(event) {
    event.preventDefault();
    
    const username = document.getElementById('regUsername')?.value;
    const email = document.getElementById('regEmail')?.value;
    const password = document.getElementById('regPassword')?.value;
    const phone = document.getElementById('regPhone')?.value;
    
    if (!username || !email || !password) {
        showAlert('Semua field harus diisi!', 'danger');
        return;
    }
    
    // Cek username sudah ada
    if (users.some(user => user.username === username)) {
        showAlert('Username sudah terdaftar!', 'danger');
        return;
    }
    
    // Simpan user
    users.push({ username, email, password, phone });
    localStorage.setItem('users', JSON.stringify(users));
    
    // Reset form
    document.getElementById('registerForm')?.reset();
    
    // Update tabel user
    displayUserTable();
    
    // Tampilkan modal sukses
    showModal('Registrasi Berhasil!', `Selamat datang ${username}! Silakan login.`);
    
    // Redirect ke login setelah 2 detik
    setTimeout(() => {
        window.location.href = 'login.php';
    }, 2000);
}

// Fungsi login
function loginUser(event) {
    event.preventDefault();
    
    const username = document.getElementById('loginUsername')?.value;
    const password = document.getElementById('loginPassword')?.value;
    
    // Hardcoded credentials untuk admin
    const adminUsername = "admin";
    const adminPassword = "admin123";
    
    // Cek login admin
    if (username === adminUsername && password === adminPassword) {
        showModal('Login Berhasil!', 'Selamat datang Admin!');
        localStorage.setItem('isLoggedIn', 'true');
        localStorage.setItem('userRole', 'admin');
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 1500);
        return;
    }
    
    // Cek login user biasa
    const user = users.find(u => u.username === username && u.password === password);
    
    if (user) {
        showModal('Login Berhasil!', `Selamat datang ${user.username}!`);
        localStorage.setItem('isLoggedIn', 'true');
        localStorage.setItem('currentUser', username);
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 1500);
    } else {
        showAlert('Username atau password salah!', 'danger');
    }
}

// Fungsi show modal
function showModal(title, message) {
    const modalTitle = document.getElementById('infoModalLabel');
    const modalBody = document.getElementById('infoModalBody');
    
    if (modalTitle && modalBody) {
        modalTitle.textContent = title;
        modalBody.textContent = message;
        
        const modal = new bootstrap.Modal(document.getElementById('infoModal'));
        modal.show();
    }
}

// Fungsi show alert
function showAlert(message, type) {
    const alertContainer = document.getElementById('alertContainer');
    if (!alertContainer) return;
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    alertContainer.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Inisialisasi saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    displayProdukTable();
    displayUserTable();
    
    // Attach form submit handlers
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', registerUser);
    }
    
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', loginUser);
    }
});

// Fungsi untuk detail produk (modal)
function showProdukDetail(nama, deskripsi, harga) {
    const modalTitle = document.getElementById('produkModalLabel');
    const modalBody = document.getElementById('produkModalBody');
    
    if (modalTitle && modalBody) {
        modalTitle.textContent = nama;
        modalBody.innerHTML = `
            <p><strong>Deskripsi:</strong> ${deskripsi}</p>
            <p><strong>Harga:</strong> ${harga}</p>
            <p><strong>Ketersediaan:</strong> Tersedia</p>
            <button class="btn btn-custom mt-3" onclick="showModal('Info', 'Produk ditambahkan ke keranjang!')">
                <i class="fas fa-shopping-cart"></i> Beli Sekarang
            </button>
        `;
        
        const modal = new bootstrap.Modal(document.getElementById('produkModal'));
        modal.show();
    }
}