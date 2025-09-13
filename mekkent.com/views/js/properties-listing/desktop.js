// Initialize properties listing functionality
function initPropertiesListing() {
    // Range slider functionality
    const priceRange = document.getElementById('price-range');
    const priceValue = document.getElementById('price-value');
    const areaRange = document.getElementById('area-range');
    const areaValue = document.getElementById('area-value');
    
    if (priceRange && priceValue) {
        priceRange.addEventListener('input', function() {
            priceValue.textContent = '$' + parseInt(this.value).toLocaleString();
        });
        
        // Set initial value
        priceValue.textContent = '$' + parseInt(priceRange.value).toLocaleString();
    }
    
    if (areaRange && areaValue) {
        areaRange.addEventListener('input', function() {
            areaValue.textContent = this.value;
        });
        
        // Set initial value
        areaValue.textContent = areaRange.value;
    }
    
    // Filter form submission
    const filterForm = document.getElementById('properties-filter-form');
    
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would normally send the filter data via AJAX
            // For now, we'll just show a message
            alert('Filters applied! (This would refresh the results in a real implementation)');
        });
    }
    
    // Favorite button functionality
    const favoriteBtns = document.querySelectorAll('.favorite-btn');
    
    favoriteBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            this.classList.toggle('active');
            const icon = this.querySelector('i');
            
            if (this.classList.contains('active')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
        });
    });
    
    // AJAX pagination
    const paginationLinks = document.querySelectorAll('.pagination-link:not(.disabled)');
    
    paginationLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const url = this.getAttribute('href');
            if (!url || url === '#') return;
            
            // Show loading indicator
            const ajaxContent = document.getElementById('ajax-content');
            ajaxContent.innerHTML = '<div class="loading">Loading properties...</div>';
            
            // Make AJAX request
            const xhr = new XMLHttpRequest();
            xhr.open('GET', url, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.onload = function() {
                if (this.status >= 200 && this.status < 400) {
                    // Success
                    ajaxContent.innerHTML = this.response;
                    
                    // Update URL without reloading
                    window.history.pushState(null, null, url);
                    
                    // Update page subtitle
                    updatePageSubtitle(url);
                } else {
                    // Error
                    ajaxContent.innerHTML = '<div class="error">Error loading properties. Please try again.</div>';
                }
            };
            
            xhr.onerror = function() {
                ajaxContent.innerHTML = '<div class="error">Error loading properties. Please try again.</div>';
            };
            
            xhr.send();
        });
    });
}

// Update page subtitle with current showing range
function updatePageSubtitle(url) {
    const urlParams = new URLSearchParams(url.split('?')[1]);
    const page = parseInt(urlParams.get('page')) || 1;
    const itemsPerPage = 10;
    
    // This would normally come from the server response
    // For now, we'll simulate it
    const totalProperties = <?php echo $totalProperties; ?>;
    const start = (page - 1) * itemsPerPage + 1;
    const end = Math.min(page * itemsPerPage, totalProperties);
    
    const subtitle = document.querySelector('.page-subtitle');
    if (subtitle) {
        subtitle.textContent = `Showing ${start} - ${end} of ${totalProperties} properties`;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initPropertiesListing();
    
    // Handle browser back/forward buttons
    window.addEventListener('popstate', function() {
        // Reload the content for the current URL
        const xhr = new XMLHttpRequest();
        xhr.open('GET', window.location.href, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        xhr.onload = function() {
            if (this.status >= 200 && this.status < 400) {
                document.getElementById('ajax-content').innerHTML = this.response;
                initPropertiesListing();
                updatePageSubtitle(window.location.href);
            }
        };
        
        xhr.send();
    });
});document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.testimonials-carousel');
    if (!carousel) return;

    const track = carousel.querySelector('.testimonials-track');
    const slides = carousel.querySelectorAll('.testimonial-slide');
    const prevBtn = carousel.querySelector('.testimonial-prev');
    const nextBtn = carousel.querySelector('.testimonial-next');
    const dotsContainer = carousel.querySelector('.testimonial-dots');
    
    let currentIndex = 0;
    let slideWidth = slides[0]?.offsetWidth + 32; // width + gap
    let autoSlideInterval;

    // Create dots
    slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });

    const dots = carousel.querySelectorAll('.dot');

    function updateSlideWidth() {
        slideWidth = slides[0]?.offsetWidth + 32;
        goToSlide(currentIndex);
    }

    function goToSlide(index) {
        if (index < 0) index = slides.length - 1;
        if (index >= slides.length) index = 0;
        
        currentIndex = index;
        track.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
        
        // Update dots
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === currentIndex);
        });
    }

    function nextSlide() {
        goToSlide(currentIndex + 1);
    }

    function prevSlide() {
        goToSlide(currentIndex - 1);
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, 5000);
    }

    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }

    // Event listeners
    prevBtn.addEventListener('click', () => {
        stopAutoSlide();
        prevSlide();
        startAutoSlide();
    });

    nextBtn.addEventListener('click', () => {
        stopAutoSlide();
        nextSlide();
        startAutoSlide();
    });

    // Pause auto slide on hover
    carousel.addEventListener('mouseenter', stopAutoSlide);
    carousel.addEventListener('mouseleave', startAutoSlide);

    // Handle window resize
    window.addEventListener('resize', updateSlideWidth);

    // Initialize
    updateSlideWidth();
    startAutoSlide();
});