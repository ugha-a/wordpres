<?php
/**
 * The sidebar containing the main widget area
 *
 * @package Rose_Cosmetics
 */

if (!is_active_sidebar('sidebar-1')) {
    return;
}
?>

<aside id="secondary" class="widget-area sidebar">
    <div class="sidebar-content">
        <?php dynamic_sidebar('sidebar-1'); ?>
        
        <!-- Beauty Tips Widget (if no widgets are active) -->
        <?php if (!is_active_sidebar('sidebar-1')) : ?>
            
            <div class="widget beauty-tips-widget">
                <h3 class="widget-title">💄 Tips Kecantikan</h3>
                <div class="tips-list">
                    <div class="tip-item">
                        <h4>Rutinitas Skincare Harian</h4>
                        <p>Bersihkan wajah 2x sehari dengan cleanser yang lembut, gunakan toner, serum, dan moisturizer.</p>
                    </div>
                    
                    <div class="tip-item">
                        <h4>Jangan Lupa Sunscreen</h4>
                        <p>Aplikasikan sunscreen SPF 30+ setiap hari, bahkan saat berada di dalam ruangan.</p>
                    </div>
                    
                    <div class="tip-item">
                        <h4>Hidrasi yang Cukup</h4>
                        <p>Minum air putih minimal 8 gelas sehari untuk menjaga kelembaban kulit dari dalam.</p>
                    </div>
                </div>
            </div>
            
            <div class="widget product-categories-widget">
                <h3 class="widget-title">🌸 Kategori Produk</h3>
                <ul class="category-list">
                    <li><a href="<?php echo esc_url(home_url('/product-category/skincare/')); ?>">
                        <i class="fas fa-spa"></i> Skincare
                        <span class="count">(24)</span>
                    </a></li>
                    <li><a href="<?php echo esc_url(home_url('/product-category/makeup/')); ?>">
                        <i class="fas fa-palette"></i> Makeup
                        <span class="count">(18)</span>
                    </a></li>
                    <li><a href="<?php echo esc_url(home_url('/product-category/body-care/')); ?>">
                        <i class="fas fa-hand-sparkles"></i> Body Care
                        <span class="count">(12)</span>
                    </a></li>
                    <li><a href="<?php echo esc_url(home_url('/product-category/hair-care/')); ?>">
                        <i class="fas fa-cut"></i> Hair Care
                        <span class="count">(8)</span>
                    </a></li>
                    <li><a href="<?php echo esc_url(home_url('/product-category/fragrance/')); ?>">
                        <i class="fas fa-spray-can"></i> Fragrance
                        <span class="count">(6)</span>
                    </a></li>
                </ul>
            </div>
            
            <div class="widget bestseller-widget">
                <h3 class="widget-title">🏆 Produk Terlaris</h3>
                <div class="bestseller-list">
                    <div class="bestseller-item">
                        <div class="product-thumb">
                            <div class="product-placeholder-small">💄</div>
                        </div>
                        <div class="product-info">
                            <h4><a href="#">Rose Glow Serum</a></h4>
                            <div class="price">Rp 150.000</div>
                            <div class="rating">★★★★★</div>
                        </div>
                    </div>
                    
                    <div class="bestseller-item">
                        <div class="product-thumb">
                            <div class="product-placeholder-small">💋</div>
                        </div>
                        <div class="product-info">
                            <h4><a href="#">Pink Matte Lipstick</a></h4>
                            <div class="price">Rp 89.000</div>
                            <div class="rating">★★★★★</div>
                        </div>
                    </div>
                    
                    <div class="bestseller-item">
                        <div class="product-thumb">
                            <div class="product-placeholder-small">✨</div>
                        </div>
                        <div class="product-info">
                            <h4><a href="#">Shimmer Highlighter</a></h4>
                            <div class="price">Rp 175.000</div>
                            <div class="rating">★★★★☆</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="widget newsletter-widget">
                <h3 class="widget-title">💌 Newsletter</h3>
                <div class="newsletter-content">
                    <p>Dapatkan tips kecantikan eksklusif dan penawaran terbatas langsung di inbox Anda!</p>
                    
                    <form class="newsletter-form">
                        <div class="form-group">
                            <input type="email" placeholder="Email Anda" required>
                            <button type="submit">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <small>*Kami menghormati privasi Anda dan tidak akan spam</small>
                    </form>
                    
                    <div class="newsletter-benefits">
                        <div class="benefit-item">
                            <i class="fas fa-gift"></i>
                            <span>Diskon eksklusif hingga 30%</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-star"></i>
                            <span>Tips kecantikan dari expert</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-bell"></i>
                            <span>Notifikasi produk terbaru</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="widget instagram-widget">
                <h3 class="widget-title">📸 Follow @RoseBeauty</h3>
                <div class="instagram-feed">
                    <div class="instagram-grid">
                        <div class="instagram-item">
                            <div class="instagram-placeholder">🌹</div>
                            <div class="instagram-overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram-item">
                            <div class="instagram-placeholder">💄</div>
                            <div class="instagram-overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram-item">
                            <div class="instagram-placeholder">✨</div>
                            <div class="instagram-overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram-item">
                            <div class="instagram-placeholder">💖</div>
                            <div class="instagram-overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram-item">
                            <div class="instagram-placeholder">🌸</div>
                            <div class="instagram-overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                        <div class="instagram-item">
                            <div class="instagram-placeholder">💋</div>
                            <div class="instagram-overlay">
                                <i class="fab fa-instagram"></i>
                            </div>
                        </div>
                    </div>
                    
                    <a href="https://instagram.com/rosebeauty" class="instagram-follow" target="_blank">
                        <i class="fab fa-instagram"></i>
                        Follow Us on Instagram
                    </a>
                </div>
            </div>
            
            <div class="widget testimonial-widget">
                <h3 class="widget-title">💬 Kata Mereka</h3>
                <div class="testimonial-slider">
                    <div class="testimonial-slide active">
                        <div class="testimonial-content">
                            <div class="stars">★★★★★</div>
                            <p>"Produk Rose Beauty benar-benar mengubah hidup saya!"</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">👩</div>
                            <div class="author-name">Sarah M.</div>
                        </div>
                    </div>
                    
                    <div class="testimonial-slide">
                        <div class="testimonial-content">
                            <div class="stars">★★★★★</div>
                            <p>"Kualitas premium dengan harga yang terjangkau."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">👩‍🦰</div>
                            <div class="author-name">Maya P.</div>
                        </div>
                    </div>
                    
                    <div class="testimonial-slide">
                        <div class="testimonial-content">
                            <div class="stars">★★★★★</div>
                            <p>"Cocok banget untuk kulit sensitif seperti saya."</p>
                        </div>
                        <div class="testimonial-author">
                            <div class="author-avatar">👩‍💼</div>
                            <div class="author-name">Rani K.</div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-dots">
                    <span class="dot active" data-slide="0"></span>
                    <span class="dot" data-slide="1"></span>
                    <span class="dot" data-slide="2"></span>
                </div>
            </div>
            
            <div class="widget contact-widget">
                <h3 class="widget-title">📞 Hubungi Kami</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Alamat</strong>
                            <p>Jl. Melati Indah No. 123<br>Jakarta Selatan 12345</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Telepon</strong>
                            <p><a href="tel:+6281234567890">+62 812-3456-7890</a></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong>
                            <p><a href="mailto:info@rosebeauty.co.id">info@rosebeauty.co.id</a></p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Jam Operasional</strong>
                            <p>Senin - Sabtu: 09:00 - 21:00<br>Minggu: 10:00 - 18:00</p>
                        </div>
                    </div>
                </div>
                
                <a href="https://wa.me/6281234567890" class="whatsapp-contact" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                    Chat via WhatsApp
                </a>
            </div>
            
        <?php endif; ?>
    </div>
</aside><!-- #secondary -->

<style>
/* Sidebar Styles */
.sidebar {
    background: var(--white);
    border-radius: 20px;
    padding: 0;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    position: sticky;
    top: 100px;
    max-height: calc(100vh - 120px);
    overflow-y: auto;
}

.sidebar-content {
    padding: 2rem;
}

.widget {
    margin-bottom: 3rem;
    padding: 0;
}

.widget:last-child {
    margin-bottom: 0;
}

.widget-title {
    font-size: 1.3rem;
    color: var(--dark-pink);
    margin-bottom: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--rose-gold);
    position: relative;
}

.widget-title:after {
    content: "";
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 30px;
    height: 2px;
    background: var(--gradient-pink);
}

/* Beauty Tips Widget */
.beauty-tips-widget .tips-list {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.tip-item {
    background: var(--light-pink);
    padding: 1.5rem;
    border-radius: 15px;
    border-left: 4px solid var(--primary-pink);
}

.tip-item h4 {
    color: var(--dark-pink);
    margin-bottom: 0.5rem;
    font-size: 1rem;
}

.tip-item p {
    font-size: 0.9rem;
    line-height: 1.5;
    margin: 0;
}

/* Category Widget */
.category-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.category-list li {
    margin-bottom: 0.5rem;
}

.category-list a {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1rem;
    background: var(--light-gray);
    border-radius: 10px;
    text-decoration: none;
    color: var(--dark-gray);
    transition: all 0.3s ease;
}

.category-list a:hover {
    background: var(--gradient-soft);
    color: var(--dark-pink);
    transform: translateX(5px);
}

.category-list i {
    color: var(--primary-pink);
    margin-right: 0.5rem;
}

.count {
    background: var(--primary-pink);
    color: var(--white);
    font-size: 0.8rem;
    padding: 0.2rem 0.5rem;
    border-radius: 10px;
}

/* Bestseller Widget */
.bestseller-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.bestseller-item {
    display: flex;
    gap: 1rem;
    align-items: center;
    padding: 1rem;
    background: var(--light-gray);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.bestseller-item:hover {
    background: var(--light-pink);
    transform: translateY(-2px);
}

.product-thumb {
    flex-shrink: 0;
}

.product-placeholder-small {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    background: var(--gradient-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.bestseller-item .product-info h4 {
    margin: 0 0 0.5rem 0;
    font-size: 0.9rem;
}

.bestseller-item .product-info h4 a {
    color: var(--dark-gray);
    text-decoration: none;
}

.bestseller-item .product-info h4 a:hover {
    color: var(--primary-pink);
}

.bestseller-item .price {
    color: var(--primary-pink);
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 0.3rem;
}

.bestseller-item .rating {
    color: #ffd700;
    font-size: 0.8rem;
}

/* Newsletter Widget */
.newsletter-widget {
    background: var(--gradient-soft);
    padding: 2rem;
    border-radius: 15px;
    text-align: center;
}

.newsletter-content p {
    margin-bottom: 1.5rem;
    color: var(--dark-gray);
}

.newsletter-form .form-group {
    display: flex;
    margin-bottom: 1rem;
    border-radius: 25px;
    overflow: hidden;
    border: 2px solid var(--primary-pink);
}

.newsletter-form input {
    flex: 1;
    padding: 0.8rem 1rem;
    border: none;
    background: var(--white);
}

.newsletter-form button {
    background: var(--gradient-pink);
    color: var(--white);
    border: none;
    padding: 0.8rem 1rem;
    cursor: pointer;
}

.newsletter-form small {
    color: #666;
    font-size: 0.7rem;
}

.newsletter-benefits {
    margin-top: 1.5rem;
    text-align: left;
}

.benefit-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.benefit-item i {
    color: var(--primary-pink);
    width: 15px;
}

/* Instagram Widget */
.instagram-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.instagram-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.instagram-item:hover {
    transform: scale(1.05);
}

.instagram-placeholder {
    width: 100%;
    height: 100%;
    background: var(--gradient-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.instagram-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 107, 157, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.instagram-item:hover .instagram-overlay {
    opacity: 1;
}

.instagram-overlay i {
    color: var(--white);
    font-size: 1.5rem;
}

.instagram-follow {
    display: block;
    background: var(--gradient-pink);
    color: var(--white);
    padding: 0.8rem 1rem;
    border-radius: 25px;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
}

.instagram-follow:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px var(--shadow-pink);
}

/* Testimonial Widget */
.testimonial-slider {
    position: relative;
    margin-bottom: 1rem;
}

.testimonial-slide {
    display: none;
    text-align: center;
    padding: 1.5rem;
    background: var(--light-pink);
    border-radius: 15px;
}

.testimonial-slide.active {
    display: block;
}

.testimonial-slide .stars {
    color: #ffd700;
    margin-bottom: 1rem;
}

.testimonial-slide p {
    font-style: italic;
    margin-bottom: 1rem;
    color: var(--dark-gray);
}

.testimonial-author {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.author-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--gradient-soft);
    display: flex;
    align-items: center;
    justify-content: center;
}

.author-name {
    font-weight: 600;
    color: var(--dark-pink);
}

.testimonial-dots {
    text-align: center;
}

.dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ddd;
    margin: 0 0.3rem;
    cursor: pointer;
    transition: background 0.3s ease;
}

.dot.active {
    background: var(--primary-pink);
}

/* Contact Widget */
.contact-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.contact-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}

.contact-item i {
    color: var(--primary-pink);
    font-size: 1.2rem;
    margin-top: 0.2rem;
    width: 20px;
    flex-shrink: 0;
}

.contact-item strong {
    color: var(--dark-pink);
    display: block;
    margin-bottom: 0.3rem;
}

.contact-item p {
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.4;
}

.contact-item a {
    color: var(--dark-gray);
    text-decoration: none;
}

.contact-item a:hover {
    color: var(--primary-pink);
}

.whatsapp-contact {
    display: block;
    background: #25d366;
    color: var(--white);
    padding: 1rem;
    border-radius: 25px;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s ease;
}

.whatsapp-contact:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(37, 211, 102, 0.4);
}

.whatsapp-contact i {
    margin-right: 0.5rem;
}

/* Custom scrollbar for sidebar */
.sidebar::-webkit-scrollbar {
    width: 4px;
}

.sidebar::-webkit-scrollbar-track {
    background: var(--light-gray);
}

.sidebar::-webkit-scrollbar-thumb {
    background: var(--gradient-pink);
    border-radius: 2px;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .sidebar {
        position: static;
        max-height: none;
        margin-top: 2rem;
    }
    
    .instagram-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .newsletter-widget {
        padding: 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Testimonial slider
    const slides = document.querySelectorAll('.testimonial-slide');
    const dots = document.querySelectorAll('.testimonial-dots .dot');
    let currentSlide = 0;
    
    function showSlide(index) {
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }
    
    // Auto-rotate testimonials
    if (slides.length > 1) {
        setInterval(nextSlide, 5000);
        
        // Dot click handlers
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });
    }
    
    // Newsletter form
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value;
            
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
