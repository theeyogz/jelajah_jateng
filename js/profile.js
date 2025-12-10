// Load saat halaman dibuka
document.addEventListener('DOMContentLoaded', function() {
    loadProfileData();
    
    // Simpan saat form disubmit
    document.getElementById('profile-form').addEventListener('submit', function(e) {
        e.preventDefault();
        saveProfileData();
    });
});

// Tampilkan data user
function loadProfileData() {
    const loggedInUser = JSON.parse(localStorage.getItem('loggedInUser'));
    const users = JSON.parse(localStorage.getItem('users')) || [];
    const currentUser = users.find(u => u.email === loggedInUser.email);
    
    if (currentUser) {
        document.getElementById('profile-name-display').textContent = currentUser.name;
        document.getElementById('profile-email-display').textContent = currentUser.email;
        document.getElementById('profile-name').value = currentUser.name;
    }
}

// Simpan perubahan profile
function saveProfileData() {
    const loggedInUser = JSON.parse(localStorage.getItem('loggedInUser'));
    const users = JSON.parse(localStorage.getItem('users')) || [];
    const newName = document.getElementById('profile-name').value.trim();
    const newPassword = document.getElementById('new-password').value;
    
    // Validasi
    if (!newName) return alert('Nama tidak boleh kosong!');   
    // Cari dan update user
    const userIndex = users.findIndex(u => u.email === loggedInUser.email);
    if (userIndex === -1) return alert('User tidak ditemukan!');
    
    users[userIndex].name = newName;
    if (newPassword) users[userIndex].password = newPassword;
    
    // Simpan ke localStorage
    localStorage.setItem('users', JSON.stringify(users));
    localStorage.setItem('loggedInUser', JSON.stringify({
        name: newName,
        email: users[userIndex].email
    }));
    
    alert('Profile berhasil diperbarui!');
    document.getElementById('new-password').value = '';
    loadProfileData();
}

