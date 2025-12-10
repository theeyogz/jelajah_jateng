// Favorite dengan Server-Side (Database)
let userFavorites = [];

// Load favorites saat halaman dimuat
document.addEventListener('DOMContentLoaded', async function() {
    await loadUserFavorites();
    updateFavoriteIcons();
});

// Load list favorite dari server
async function loadUserFavorites() {
    try {
        const response = await fetch('php/get_favorites.php');
        const result = await response.json();
        
        if (result.success) {
            userFavorites = result.favorites;
        }
    } catch (error) {
        console.error('Error loading favorites:', error);
    }
}

// Update icon bintang berdasarkan data favorite
function updateFavoriteIcons() {
    document.querySelectorAll('.favorite-btn').forEach(btn => {
        const id = parseInt(btn.dataset.id);
        const icon = btn.querySelector('i');
        
        if (userFavorites.includes(id)) {
            icon.classList.remove('bi-star');
            icon.classList.add('bi-star-fill', 'text-warning');
        } else {
            icon.classList.remove('bi-star-fill', 'text-warning');
            icon.classList.add('bi-star');
        }
    });
}

document.addEventListener('click', async function(e) {
    const btn = e.target.closest('.favorite-btn');
    if (!btn) return;
    
    e.preventDefault();
    e.stopPropagation();
    
    const icon = btn.querySelector('i');
    const id = parseInt(btn.dataset.id);
    
    // Toggle status favorit
    if (icon.classList.contains('bi-star')) {
        await addFavorite(id, icon);
    } else {
        await removeFavorite(id, icon);
    }
});

async function addFavorite(id, icon) {
    try {
        const formData = new FormData();
        formData.append('id_destinasi', id);
        
        const response = await fetch('php/add_favorite.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Update UI
            icon.classList.remove('bi-star');
            icon.classList.add('bi-star-fill', 'text-warning');
            userFavorites.push(id);
            
            // Tampilkan notifikasi
            showNotification(result.message, 'success');
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error('Error adding favorite:', error);
        showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
    }
}

async function removeFavorite(id, icon) {
    try {
        const formData = new FormData();
        formData.append('id_destinasi', id);
        
        const response = await fetch('php/remove_favorite.php', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Update
            icon.classList.remove('bi-star-fill', 'text-warning');
            icon.classList.add('bi-star');
            userFavorites = userFavorites.filter(fav => fav !== id);
            
            //  notifikasi
            showNotification(result.message, 'success');
        } else {
            showNotification(result.message, 'error');
        }
    } catch (error) {
        console.error('Error removing favorite:', error);
        showNotification('Terjadi kesalahan. Silakan coba lagi.', 'error');
    }
}

