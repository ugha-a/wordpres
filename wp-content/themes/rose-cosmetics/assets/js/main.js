/**
 * Rose Cosmetics Theme Main JavaScript
 * 
 * @package Rose_Cosmetics
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Mobile menu toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-navigation');
    const mobileOverlay = document.querySelector('.mobile-menu-overlay');
    
    if (menuToggle && navigation) {
        menuToggle.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            navigation.classList.toggle('menu-open');
            document.body.classList.toggle('menu-open');
        });
        
        // Close menu when clicking overlay
        if (mobileOverlay) {
            mobileOverlay.addEventListener('click', function() {
                menuToggle.setAttribute('aria-expanded', 'false');
                navigation.classList.remove('menu-open');
                document.body.classList.remove('menu-open');
            });
        }
    }
    
    // Search toggle
    const searchToggle = document.querySelector('.search-toggle');
    const searchForm = document.querySelector('.mobile-search-form');
    const searchClose = document.querySelector('.search-close');
    
    if (searchToggle && searchForm) {
        searchToggle.addEventListener('click', function() {
            searchForm.style.display = searchForm.style.display === 'none' ? 'block' : 'none';
            const searchInput = searchForm.querySelector('input[type="search"]');
            if (searchInput) {
                searchInput.focus();
            }
        });
        
        if (searchClose) {
            searchClose.addEventListener('click', function() {
                searchForm.style.display = 'none';
            });
        }
    }
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add to cart functionality
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            const originalText = this.innerHTML;
            
            // Visual feedback
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';
            this.disabled = true;
            
            // Simulate adding to cart (replace with actual AJAX call)
            setTimeout(() => {
                this.innerHTML = '<i class="fas fa-check"></i> Ditambahkan!';
                this.classList.add('success');
                
                // Show notification
                showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
                
                // Reset button after 2 seconds
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                    this.classList.remove('success');
                }, 2000);
            }, 1000);
        });
    });
    
    // Product image hover effects
    document.querySelectorAll('.product-card').forEach(card => {
        const image = card.querySelector('.product-image');
        const overlay = card.querySelector('.product-overlay');
        
        if (image && overlay) {
            card.addEventListener('mouseenter', function() {
                overlay.style.opacity = '1';
                image.style.transform = 'scale(1.05)';
            });
            
            card.addEventListener('mouseleave', function() {
                overlay.style.opacity = '0';
                image.style.transform = 'scale(1)';
            });
        }
    });
    
    // Fade in animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe fade-in elements
    document.querySelectorAll('.fade-in-up').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        observer.observe(element);
    });
    
    // Parallax effect for hero section
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const heroSection = document.querySelector('.hero-section');
        
        if (heroSection) {
            const rate = scrolled * -0.5;
            heroSection.style.transform = `translateY(${rate}px)`;
        }
        
        // Floating elements animation
        const floatingElements = document.querySelectorAll('.floating-rose, .floating-sparkle, .floating-heart');
        floatingElements.forEach((element, index) => {
            const speed = 0.2 + (index * 0.1);
            const yPos = -(scrolled * speed);
            element.style.transform = `translateY(${yPos}px)`;
        });
    });
    
    // Cart count animation
    function updateCartCount(count) {
        const cartIcon = document.querySelector('.cart-count');
        if (cartIcon) {
            cartIcon.textContent = count;
            cartIcon.style.transform = 'scale(1.3)';
            setTimeout(() => {
                cartIcon.style.transform = 'scale(1)';
            }, 200);
        }
    }
    
    // Color theme switcher (for fun)
    let currentTheme = 'pink';
    const themeColors = {
        pink: {
            primary: '#ff6b9d',
            light: '#ffeef4',
            dark: '#e91e63'
        },
        rose: {
            primary: '#ff69b4',
            light: '#ffe4e1',
            dark: '#c71585'
        },
        coral: {
            primary: '#ff7f7f',
            light: '#fff0f0',
            dark: '#ff4500'
        }
    };
    
    // Quick view functionality
    document.querySelectorAll('.quick-view-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productUrl = this.href;
            
            // Create modal overlay
            const modal = createQuickViewModal();
            document.body.appendChild(modal);
            
            // Load product content (simplified)
            const modalContent = modal.querySelector('.modal-content');
            modalContent.innerHTML = `
                <div class="loading">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Memuat produk...</p>
                </div>
            `;
            
            // Show modal
            setTimeout(() => {
                modal.classList.add('show');
            }, 10);
            
            // Simulate loading product data
            setTimeout(() => {
                modalContent.innerHTML = `
                    <button class="modal-close">&times;</button>
                    <div class="quick-view-content">
                        <div class="product-image">
                            <img src="https://via.placeholder.com/400x400/ff6b9d/ffffff?text=Rose+Product" alt="Product">
                        </div>
                        <div class="product-details">
                            <h3>Rose Glow Serum</h3>
                            <div class="price">Rp 150.000</div>
                            <p>Serum pencerahan dengan ekstrak mawar untuk kulit glowing alami.</p>
                            <button class="add-to-cart">Tambah ke Keranjang</button>
                            <a href="${productUrl}" class="view-full">Lihat Detail Lengkap</a>
                        </div>
                    </div>
                `;
                
                // Add close functionality
                const closeBtn = modalContent.querySelector('.modal-close');
                closeBtn.addEventListener('click', () => {
                    modal.classList.remove('show');
                    setTimeout(() => {
                        document.body.removeChild(modal);
                    }, 300);
                });
            }, 1500);
        });
    });
    
    // Create quick view modal
    function createQuickViewModal() {
        const modal = document.createElement('div');
        modal.className = 'quick-view-modal';
        modal.innerHTML = `
            <div class="modal-backdrop"></div>
            <div class="modal-content"></div>
        `;
        
        // Close on backdrop click
        modal.querySelector('.modal-backdrop').addEventListener('click', () => {
            modal.classList.remove('show');
            setTimeout(() => {
                if (modal.parentNode) {
                    document.body.removeChild(modal);
                }
            }, 300);
        });
        
        return modal;
    }
    
    // Notification system
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
                <span>${message}</span>
            </div>
            <button class="notification-close">&times;</button>
        `;
        
        // Add to page
        let notificationContainer = document.querySelector('.notification-container');
        if (!notificationContainer) {
            notificationContainer = document.createElement('div');
            notificationContainer.className = 'notification-container';
            document.body.appendChild(notificationContainer);
        }
        
        notificationContainer.appendChild(notification);
        
        // Show notification
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);
        
        // Auto hide after 5 seconds
        setTimeout(() => {
            hideNotification(notification);
        }, 5000);
        
        // Close button
        notification.querySelector('.notification-close').addEventListener('click', () => {
            hideNotification(notification);
        });
    }
    
    function hideNotification(notification) {
        notification.classList.remove('show');
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }
    
    // Product filter (if on products page)
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active filter
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter products
            productCards.forEach(card => {
                if (filter === 'all' || card.classList.contains(filter)) {
                    card.style.display = 'block';
                    card.style.opacity = '1';
                } else {
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    
    // Initialize animations
    initializeAnimations();
    
    function initializeAnimations() {
        // Floating animation for decorative elements
        const floatingElements = document.querySelectorAll('.floating-rose, .floating-sparkle, .floating-heart');
        
        floatingElements.forEach((element, index) => {
            const delay = index * 1000;
            const duration = 3000 + (index * 500);
            
            element.style.animation = `float ${duration}ms ease-in-out ${delay}ms infinite`;
        });
        
        // Typing effect for hero title (if needed)
        const heroTitle = document.querySelector('.hero-title');
        if (heroTitle && heroTitle.hasAttribute('data-typing')) {
            const text = heroTitle.textContent;
            heroTitle.textContent = '';
            let i = 0;
            
            function typeWriter() {
                if (i < text.length) {
                    heroTitle.textContent += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 100);
                }
            }
            
            setTimeout(typeWriter, 1000);
        }
    }
    
    // Lazy loading for images
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                imageObserver.unobserve(img);
            }
        });
    });
    
    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
    
    // Performance optimization: Debounced scroll handler
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        if (scrollTimeout) {
            clearTimeout(scrollTimeout);
        }
        
        scrollTimeout = setTimeout(function() {
            // Your scroll-dependent code here
            updateScrollProgress();
        }, 16); // ~60fps
    });
    
    function updateScrollProgress() {
        const scrollProgress = (window.pageYOffset / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
        const progressBar = document.querySelector('.scroll-progress');
        if (progressBar) {
            progressBar.style.width = scrollProgress + '%';
        }
    }
    
    // Touch gestures for mobile
    if ('ontouchstart' in window) {
        let startX, startY, endX, endY;
        
        document.addEventListener('touchstart', function(e) {
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        });
        
        document.addEventListener('touchend', function(e) {
            endX = e.changedTouches[0].clientX;
            endY = e.changedTouches[0].clientY;
            
            const diffX = startX - endX;
            const diffY = startY - endY;
            
            // Horizontal swipe
            if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 50) {
                if (diffX > 0) {
                    // Swipe left
                    console.log('Swipe left');
                } else {
                    // Swipe right
                    console.log('Swipe right');
                }
            }
        });
    }
    
    console.log('🌹 Rose Cosmetics theme loaded successfully!');
});

// CSS for additional features
const additionalCSS = `
/* Quick View Modal */
.quick-view-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.quick-view-modal.show {
    opacity: 1;
    visibility: visible;
}

.modal-backdrop {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: var(--white);
    border-radius: 20px;
    padding: 2rem;
    max-width: 600px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
}

.modal-close {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background: none;
    border: none;
    font-size: 1.5rem;
    cursor: pointer;
    color: var(--dark-gray);
}

.quick-view-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    align-items: start;
}

/* Notifications */
.notification-container {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 10000;
}

.notification {
    background: var(--white);
    border-radius: 10px;
    padding: 1rem;
    margin-bottom: 1rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transform: translateX(100%);
    transition: transform 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-width: 300px;
}

.notification.show {
    transform: translateX(0);
}

.notification-success {
    border-left: 4px solid var(--primary-pink);
}

.notification-content {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.notification-content i {
    color: var(--primary-pink);
}

.notification-close {
    background: none;
    border: none;
    font-size: 1.2rem;
    cursor: pointer;
    color: var(--dark-gray);
    opacity: 0.7;
}

.notification-close:hover {
    opacity: 1;
}

/* Loading spinner */
.loading {
    text-align: center;
    padding: 2rem;
}

.loading i {
    font-size: 2rem;
    color: var(--primary-pink);
    margin-bottom: 1rem;
}

/* Scroll progress bar */
.scroll-progress {
    position: fixed;
    top: 0;
    left: 0;
    height: 3px;
    background: var(--gradient-pink);
    z-index: 9999;
    transition: width 0.1s ease;
}

/* Mobile responsive for modal */
@media (max-width: 768px) {
    .quick-view-content {
        grid-template-columns: 1fr;
    }
    
    .modal-content {
        padding: 1rem;
        margin: 1rem;
        width: calc(100% - 2rem);
    }
    
    .notification {
        min-width: auto;
        margin: 0 1rem 1rem 1rem;
    }
}
`;

// Inject additional CSS
const style = document.createElement('style');
style.textContent = additionalCSS;
document.head.appendChild(style);
