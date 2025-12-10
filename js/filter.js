document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('wisata-container');
    const filterButtons = document.querySelectorAll('#filter-buttons a');
    const searchInput = document.querySelector('#search-bar input');
    const searchButton = document.querySelector('#search-bar button');
    
    let activeFilter = 'semua';
    let favorites = JSON.parse(localStorage.getItem('favorites')) || [];

    // Fungsi tampilkan kartu wisata
    function tampilkanWisata(dataArray) {
        container.innerHTML = '';

        if (dataArray.length === 0) {
            container.innerHTML = '<p class="col-12 text-center h4">Maaf, destinasi tidak ditemukan.</p>';
            return;
        }

        dataArray.forEach(wisata => {
            const isFavorite = favorites.includes(wisata.id);
            const iconClass = isFavorite ? 'bi-star-fill text-warning' : 'bi-star';

            const cardHTML = `
                <div class="col-lg-4 col-md-6">
                    <div class="destination-card position-relative">
                        <div class="destination-img position-relative">
                            <a href="detail.php?id=${wisata.id}" class="destination-card-link">
                                <img class="img-fluid rounded w-100" src="${wisata.gambar}" alt="${wisata.nama}" style="height: 250px; object-fit: cover;">

                                <div class="destination-overlay p-4">
                                    <div class="btn btn-primary text-white rounded-pill border py-2 px-3">${wisata.kategori}</div>
                                    <h4 class="btn-hover text-white mb-2 mt-3">${wisata.nama}</h4>
                                    <div class="text-white">${wisata.kota} <i class="fa fa-arrow-right ms-2"></i></div>
                                </div>
                            </a>
                            
                            <!-- Tombol favorit dikeluarkan dari link -->
                            <button class="favorite-btn btn btn-light position-absolute top-0 end-0 m-2" data-id="${wisata.id}" style="z-index: 10;">
                                <i class="bi ${iconClass}"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += cardHTML;
        });

        // Event tombol favorite
        document.querySelectorAll('.favorite-btn').forEach(button => {
            button.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();

                const wisataId = parseInt(this.dataset.id);
                toggleFavorite(wisataId);

                const icon = this.querySelector('i');
                icon.classList.toggle('bi-star');
                icon.classList.toggle('bi-star-fill');
                icon.classList.toggle('text-warning');
            });
        });
    } // 


    // Tambah / hapus favorit di localStorage (versi lengkap)
    function toggleFavorite(id) {
        if (favorites.includes(id)) {
            favorites = favorites.filter(favId => favId !== id);
        } else {
            favorites.push(id);
        }
        
        localStorage.setItem('favorites', JSON.stringify(favorites));

        //Simpan data destinasi favorit ke localStorage (bukan cuma ID)
        const wisataFavorit = semuaWisata.find(item => item.id === id);
        let favoritDataLengkap = JSON.parse(localStorage.getItem('favoritDataLengkap')) || [];

        if (favorites.includes(id)) {
            // kalau belum ada, tambahkan data lengkap
            const sudahAda = favoritDataLengkap.some(item => item.id === id);
            if (!sudahAda && wisataFavorit) favoritDataLengkap.push(wisataFavorit);
        } else {
            
            favoritDataLengkap = favoritDataLengkap.filter(item => item.id !== id);
        }

        // update localStorage
        localStorage.setItem('favoritDataLengkap', JSON.stringify(favoritDataLengkap));
    }


    // 🔍 Filter + pencarian
    function applyFilterAndSearch(kategori, searchTerm) {
        let filteredData = semuaWisata;

        if (kategori !== 'semua') {
            filteredData = filteredData.filter(item => item.kategori === kategori);
        }

        if (searchTerm) {
            filteredData = filteredData.filter(wisata => 
                wisata.nama.toLowerCase().includes(searchTerm) ||
                wisata.kota.toLowerCase().includes(searchTerm)
            );
        }

        tampilkanWisata(filteredData);
    }


    // Fungsi search
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        applyFilterAndSearch(activeFilter, searchTerm);
    }


    if (searchInput) {
        searchInput.addEventListener('input', performSearch);
        searchInput.addEventListener('keypress', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                performSearch();
            }
        });
    }

    if (searchButton) {
        searchButton.addEventListener('click', e => {
            e.preventDefault();
            performSearch();
        });
    }


    //  Tombol filter kategori
    filterButtons.forEach(button => {
        button.addEventListener('click', function (event) {
            event.preventDefault();
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            activeFilter = this.getAttribute('data-kategori');
            applyFilterAndSearch(activeFilter, searchInput ? searchInput.value.toLowerCase().trim() : '');
        });
    });


    // 🚀 Tampilkan semua data pertama kali
    tampilkanWisata(semuaWisata);
}); 
