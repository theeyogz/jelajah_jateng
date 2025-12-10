// Register dengan PHP Backend (Database)
document.querySelector('form').addEventListener('submit', async function(e) {
  e.preventDefault();
  
  const nama_lengkap = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  const confirm_password = document.getElementById('confirm').value;
  
  // Validasi client-side
  if (nama_lengkap === "" || email === "" || password === "" || confirm_password === "") {
    alert("Semua field harus diisi!");
    return;
  }
  
  if (!email.includes('@')) {
    alert("Format email tidak valid!");
    return;
  }
  
  if (password !== confirm_password) {
    alert("Password dan konfirmasi password tidak cocok!");
    return;
  }
  
  const formData = new FormData();
  formData.append('nama_lengkap', nama_lengkap);
  formData.append('email', email);
  formData.append('password', password);
  formData.append('confirm_password', confirm_password);
  
  try {
    const response = await fetch('php/register.php', {
      method: 'POST',
      body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
      alert(result.message);
      window.location.href = "login.php";
    } else {
      alert(result.message);
    }
  } catch (error) {
    console.error('Error:', error);
    alert('Terjadi kesalahan saat registrasi. Silakan coba lagi.');
  }
});
