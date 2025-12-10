(function ($) {
    "use strict";

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner(0);
document.addEventListener('DOMContentLoaded', function() {
    

    const tombolId = 'tombol-book-now';      
    const targetId = 'search-bar';           
    const headerSelector = '.navbar';       
    const extraOffset = 20;                 

    const scrollButton = document.getElementById(tombolId);

    if (scrollButton) {
        scrollButton.addEventListener('click', function(e) {
            e.preventDefault();
            const targetElement = document.getElementById(targetId);
            const headerElement = document.querySelector(headerSelector);

            if (targetElement && headerElement) {
                const headerHeight = headerElement.offsetHeight;
                const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset;
                

                const offsetPosition = targetPosition - headerHeight - extraOffset;


                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            } else {
                // Jika target atau header tidak ditemukan, lakukan scroll biasa
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    }
});

    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 45) {
            $('.navbar').addClass('sticky-top shadow-sm');
        } else {
            $('.navbar').removeClass('sticky-top shadow-sm');
        }
    });


    // International Tour carousel
    $(".InternationalTour-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        center: false,
        dots: true,
        loop: true,
        margin: 25,
        nav : false,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
        responsiveClass: true,
        responsive: {
            0:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:2
            },
            1200:{
                items:3
            }
        }
    });


    // packages carousel
    $(".packages-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        center: false,
        dots: false,
        loop: true,
        margin: 25,
        nav : true,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
        responsiveClass: true,
        responsive: {
            0:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:2
            },
            1200:{
                items:3
            }
        }
    });


    // testimonial carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        center: true,
        dots: true,
        loop: true,
        margin: 25,
        nav : true,
        navText : [
            '<i class="bi bi-arrow-left"></i>',
            '<i class="bi bi-arrow-right"></i>'
        ],
        responsiveClass: true,
        responsive: {
            0:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:2
            },
            1200:{
                items:3
            }
        }
    });

    
   // Back to top button
   $(window).scroll(function () {
    if ($(this).scrollTop() > 300) {
        $('.back-to-top').fadeIn('slow');
    } else {
        $('.back-to-top').fadeOut('slow');
    }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    }); 
     $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    }); 

})(jQuery);

// === FITUR REVIEW (untuk halaman detail) ===
document.addEventListener('DOMContentLoaded', function() {
    // --- Star rating interaktif ---
    const stars = document.querySelectorAll('#starRating i');
    const reviewForm = document.getElementById('reviewForm');
    
    // Cek apakah elemen review ada (hanya di halaman detail)
    if (!stars.length || !reviewForm) {
        return; // Skip jika bukan halaman detail
    }
    
    let selectedRating = 0;

    stars.forEach(star => {
        star.addEventListener('click', () => {
            selectedRating = star.getAttribute('data-value');
            stars.forEach(s => s.classList.remove('text-warning'));
            for (let i = 0; i < selectedRating; i++) {
                stars[i].classList.add('text-warning');
            }
        });
    });

    // --- Handle submit form ulasan ---
    reviewForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const name = document.getElementById('reviewName').value;
        const text = document.getElementById('reviewText').value;

        if (!selectedRating) {
            alert('Silakan pilih rating terlebih dahulu!');
            return;
        }

        // Tambah ke section testimonial
        const testimonialContainer = document.querySelector('.testimonial-carousel');
        const newItem = document.createElement('div');
        newItem.classList.add('testimonial-item', 'text-center', 'rounded', 'pb-4');
        newItem.innerHTML = `
            <div class="testimonial-comment bg-light rounded p-4">
                <p class="text-center mb-5 text-dark">${text}</p>
            </div>
            <div style="margin-top:-35px;">
                <h5 class="mb-0 text-dark">${name}</h5>
                <p class="mb-0 text-dark">Ulasan Pengguna</p>
                <div class="d-flex justify-content-center">
                    ${'<i class="fas fa-star text-primary"></i>'.repeat(selectedRating)}
                </div>
            </div>
        `;
        testimonialContainer.appendChild(newItem);

        // Reset form
        this.reset();
        stars.forEach(s => s.classList.remove('text-warning'));
        selectedRating = 0;

        // Tutup modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
        modal.hide();
    });
});




