    </div><!-- #content -->

    <footer id="colophon" class="site-footer">
        <div class="footer-content">
            <div class="footer-widgets">
                <div class="footer-widget-area">
                    <?php if (is_active_sidebar('footer-1')) : ?>
                        <div class="footer-widget-column">
                            <?php dynamic_sidebar('footer-1'); ?>
                        </div>
                    <?php else : ?>
                        <div class="footer-widget-column">
                            <h4 class="widget-title"><?php esc_html_e('Rose Beauty Studio', 'rose-cosmetics'); ?></h4>
                            <p><?php esc_html_e('Wujudkan kecantikan alami Anda dengan koleksi kosmetik premium yang diformulasikan khusus untuk kulit wanita Indonesia.', 'rose-cosmetics'); ?></p>
                            <div class="contact-info">
                                <p><i class="fas fa-map-marker-alt"></i> Jl. Melati Indah No. 123, Jakarta Selatan</p>
                                <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                                <p><i class="fas fa-envelope"></i> info@rosebeauty.co.id</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (is_active_sidebar('footer-2')) : ?>
                        <div class="footer-widget-column">
                            <?php dynamic_sidebar('footer-2'); ?>
                        </div>
                    <?php else : ?>
                        <div class="footer-widget-column">
                            <h4 class="widget-title"><?php esc_html_e('Kategori Produk', 'rose-cosmetics'); ?></h4>
                            <ul class="footer-menu">
                                <li><a href="<?php echo esc_url(home_url('/product-category/skincare/')); ?>"><?php esc_html_e('Skincare', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/product-category/makeup/')); ?>"><?php esc_html_e('Makeup', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/product-category/body-care/')); ?>"><?php esc_html_e('Body Care', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/product-category/hair-care/')); ?>"><?php esc_html_e('Hair Care', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/product-category/fragrance/')); ?>"><?php esc_html_e('Fragrance', 'rose-cosmetics'); ?></a></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (is_active_sidebar('footer-3')) : ?>
                        <div class="footer-widget-column">
                            <?php dynamic_sidebar('footer-3'); ?>
                        </div>
                    <?php else : ?>
                        <div class="footer-widget-column">
                            <h4 class="widget-title"><?php esc_html_e('Layanan Pelanggan', 'rose-cosmetics'); ?></h4>
                            <ul class="footer-menu">
                                <li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('Tentang Kami', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Hubungi Kami', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/shipping-info/')); ?>"><?php esc_html_e('Info Pengiriman', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/returns/')); ?>"><?php esc_html_e('Kebijakan Pengembalian', 'rose-cosmetics'); ?></a></li>
                                <li><a href="<?php echo esc_url(home_url('/faq/')); ?>"><?php esc_html_e('FAQ', 'rose-cosmetics'); ?></a></li>
                            </ul>
                            
                            <div class="newsletter-signup">
                                <h5><?php esc_html_e('Newsletter', 'rose-cosmetics'); ?></h5>
                                <p><?php esc_html_e('Dapatkan tips kecantikan dan penawaran eksklusif', 'rose-cosmetics'); ?></p>
                                <form class="newsletter-form" action="#" method="post">
                                    <div class="newsletter-input-group">
                                        <input type="email" name="newsletter_email" placeholder="<?php esc_attr_e('Email Anda', 'rose-cosmetics'); ?>" required>
                                        <button type="submit" class="newsletter-btn">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="footer-bottom">
                    <div class="social-links">
                        <a href="https://facebook.com/rosebeauty" target="_blank" rel="noopener" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://instagram.com/rosebeauty" target="_blank" rel="noopener" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://tiktok.com/@rosebeauty" target="_blank" rel="noopener" aria-label="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                        <a href="https://youtube.com/rosebeauty" target="_blank" rel="noopener" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                    
                    <div class="footer-logo">
                        🌹 <?php bloginfo('name'); ?>
                    </div>
                    
                    <div class="footer-text">
                        <p><?php esc_html_e('Kecantikan sejati berasal dari dalam, kami hanya membantu memancarkannya', 'rose-cosmetics'); ?></p>
                    </div>
                    
                    <div class="payment-methods">
                        <h6><?php esc_html_e('Metode Pembayaran', 'rose-cosmetics'); ?></h6>
                        <div class="payment-icons">
                            <span class="payment-icon">💳</span>
                            <span class="payment-icon">🏦</span>
                            <span class="payment-icon">📱</span>
                            <span class="payment-icon">💰</span>
                        </div>
                    </div>
                </div>
                
                <div class="copyright">
                    <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.', 'rose-cosmetics'); ?></p>
                    <div class="footer-links">
                        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>"><?php esc_html_e('Privacy Policy', 'rose-cosmetics'); ?></a>
                        <span class="separator">|</span>
                        <a href="<?php echo esc_url(home_url('/terms-of-service/')); ?>"><?php esc_html_e('Terms of Service', 'rose-cosmetics'); ?></a>
                        <span class="separator">|</span>
                        <a href="<?php echo esc_url(home_url('/sitemap/')); ?>"><?php esc_html_e('Sitemap', 'rose-cosmetics'); ?></a>
                    </div>
                </div>
            </div>
        </div><!-- .footer-content -->
    </footer><!-- #colophon -->
    
    <!-- Back to Top Button -->
    <button id="back-to-top" class="back-to-top" aria-label="<?php esc_attr_e('Back to top', 'rose-cosmetics'); ?>">
        <i class="fas fa-chevron-up"></i>
    </button>
    
    <!-- WhatsApp Floating Button -->
    <div class="whatsapp-float">
        <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20produk%20Rose%20Beauty" 
           target="_blank" 
           rel="noopener"
           aria-label="<?php esc_attr_e('Chat via WhatsApp', 'rose-cosmetics'); ?>">
            <i class="fab fa-whatsapp"></i>
            <span class="whatsapp-text"><?php esc_html_e('Chat Sekarang', 'rose-cosmetics'); ?></span>
        </a>
    </div>

</div><!-- #page -->

<?php wp_footer(); ?>

<style>
/* Additional Footer Styles */
.footer-widgets {
    display: grid;
    gap: 2rem;
}

.footer-widget-area {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.footer-widget-column h4 {
    color: var(--primary-pink);
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.footer-menu {
    list-style: none;
    padding: 0;
}

.footer-menu li {
    margin-bottom: 0.5rem;
}

.footer-menu a {
    color: var(--white);
    text-decoration: none;
    opacity: 0.8;
    transition: all 0.3s ease;
}

.footer-menu a:hover {
    opacity: 1;
    color: var(--primary-pink);
    padding-left: 5px;
}

.contact-info p {
    margin-bottom: 0.5rem;
    opacity: 0.9;
}

.contact-info i {
    color: var(--primary-pink);
    margin-right: 0.5rem;
    width: 15px;
}

.newsletter-signup {
    margin-top: 1.5rem;
}

.newsletter-signup h5 {
    color: var(--primary-pink);
    margin-bottom: 0.5rem;
}

.newsletter-signup p {
    opacity: 0.8;
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.newsletter-input-group {
    display: flex;
    border-radius: 25px;
    overflow: hidden;
    border: 2px solid var(--primary-pink);
}

.newsletter-input-group input {
    flex: 1;
    padding: 0.8rem 1rem;
    border: none;
    background: var(--white);
    color: var(--dark-gray);
}

.newsletter-input-group input:focus {
    outline: none;
}

.newsletter-btn {
    background: var(--gradient-pink);
    color: var(--white);
    border: none;
    padding: 0.8rem 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.newsletter-btn:hover {
    background: var(--dark-pink);
}

.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid #444;
}

.payment-methods {
    margin: 1.5rem 0;
}

.payment-methods h6 {
    color: var(--primary-pink);
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.payment-icons {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.payment-icon {
    font-size: 1.5rem;
    opacity: 0.7;
}

.footer-links {
    margin-top: 1rem;
}

.footer-links a {
    color: var(--white);
    text-decoration: none;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.footer-links a:hover {
    opacity: 1;
}

.separator {
    margin: 0 0.5rem;
    opacity: 0.5;
}

/* Back to Top Button */
.back-to-top {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: var(--gradient-pink);
    color: var(--white);
    border: none;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 999;
    box-shadow: 0 5px 15px var(--shadow-pink);
}

.back-to-top.show {
    opacity: 1;
    visibility: visible;
}

.back-to-top:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px var(--shadow-pink);
}

/* WhatsApp Floating Button */
.whatsapp-float {
    position: fixed;
    bottom: 80px;
    right: 20px;
    z-index: 1000;
}

.whatsapp-float a {
    display: flex;
    align-items: center;
    background: #25d366;
    color: white;
    padding: 12px 16px;
    border-radius: 50px;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
    transition: all 0.3s ease;
    animation: pulse 2s infinite;
}

.whatsapp-float a:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.6);
}

.whatsapp-float i {
    font-size: 1.5rem;
    margin-right: 8px;
}

.whatsapp-text {
    font-weight: 600;
    font-size: 0.9rem;
}

@keyframes pulse {
    0% {
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
    }
    50% {
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.7);
    }
    100% {
        box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
    }
}

/* Responsive Footer */
@media (max-width: 768px) {
    .footer-widget-area {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .social-links {
        gap: 0.5rem;
    }
    
    .whatsapp-text {
        display: none;
    }
    
    .whatsapp-float a {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        justify-content: center;
        padding: 0;
    }
    
    .whatsapp-float i {
        margin: 0;
    }
    
    .payment-icons {
        gap: 0.5rem;
    }
    
    .footer-links {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .separator {
        display: none;
    }
}
</style>

<script>
// Back to Top Button Functionality
document.addEventListener('DOMContentLoaded', function() {
    const backToTopButton = document.getElementById('back-to-top');
    
    if (backToTopButton) {
        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });
        
        // Smooth scroll to top
        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
    
    // Newsletter form handling
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[name="newsletter_email"]').value;
            
            // Simple validation
            if (email && email.includes('@')) {
                alert('Terima kasih! Anda telah berlangganan newsletter kami.');
                this.reset();
            } else {
                alert('Mohon masukkan email yang valid.');
            }
        });
    }
});
</script>

</body>
</html>
