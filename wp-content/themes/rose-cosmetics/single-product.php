<?php
/**
 * The template for displaying single product posts
 *
 * @package Rose_Cosmetics
 */

get_header();
?>

<main id="primary" class="site-main product-page">
    <div class="container">
        
        <?php while (have_posts()) : the_post(); ?>
            
            <article id="product-<?php the_ID(); ?>" <?php post_class('single-product'); ?>>
                
                <!-- Breadcrumb -->
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <ol>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url(home_url('/products/')); ?>">Products</a></li>
                        <?php
                        $terms = get_the_terms(get_the_ID(), 'product_category');
                        if ($terms && !is_wp_error($terms)) {
                            $term = array_shift($terms);
                            echo '<li><a href="' . esc_url(get_term_link($term)) . '">' . esc_html($term->name) . '</a></li>';
                        }
                        ?>
                        <li aria-current="page"><?php the_title(); ?></li>
                    </ol>
                </nav>
                
                <div class="product-content">
                    
                    <!-- Product Gallery -->
                    <div class="product-gallery">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="main-image">
                                <?php the_post_thumbnail('product-large', array('class' => 'product-main-image')); ?>
                                <div class="image-badges">
                                    <span class="new-badge">NEW</span>
                                    <?php
                                    $sale_price = get_post_meta(get_the_ID(), '_product_sale_price', true);
                                    $regular_price = get_post_meta(get_the_ID(), '_product_price', true);
                                    if ($sale_price && $regular_price && $sale_price < $regular_price) :
                                        $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
                                    ?>
                                        <span class="sale-badge">-<?php echo $discount; ?>%</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="main-image">
                                <div class="product-placeholder-large">
                                    <span class="product-emoji">💄</span>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Thumbnail gallery (if multiple images) -->
                        <div class="thumbnail-gallery">
                            <!-- Add thumbnail gallery here if needed -->
                        </div>
                    </div>
                    
                    <!-- Product Info -->
                    <div class="product-info">
                        
                        <header class="product-header">
                            <h1 class="product-title"><?php the_title(); ?></h1>
                            
                            <div class="product-rating">
                                <div class="stars">
                                    <span class="star filled">★</span>
                                    <span class="star filled">★</span>
                                    <span class="star filled">★</span>
                                    <span class="star filled">★</span>
                                    <span class="star filled">★</span>
                                </div>
                                <span class="rating-text">(4.8/5 - 124 ulasan)</span>
                            </div>
                            
                            <div class="product-price-section">
                                <div class="price-display">
                                    <?php echo rose_cosmetics_get_product_price(get_the_ID()); ?>
                                </div>
                                
                                <?php
                                $sale_price = get_post_meta(get_the_ID(), '_product_sale_price', true);
                                $regular_price = get_post_meta(get_the_ID(), '_product_price', true);
                                if ($sale_price && $regular_price && $sale_price < $regular_price) :
                                ?>
                                    <div class="savings">
                                        <span class="save-amount">Hemat Rp <?php echo number_format($regular_price - $sale_price, 0, ',', '.'); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </header>
                        
                        <!-- Product Description -->
                        <div class="product-description">
                            <?php the_content(); ?>
                        </div>
                        
                        <!-- Product Meta -->
                        <div class="product-meta-info">
                            <?php
                            $skin_type = get_post_meta(get_the_ID(), '_product_skin_type', true);
                            $ingredients = get_post_meta(get_the_ID(), '_product_ingredients', true);
                            if ($skin_type || $ingredients) :
                            ?>
                                <div class="meta-grid">
                                    <?php if ($skin_type) : ?>
                                        <div class="meta-item">
                                            <h4><i class="fas fa-heart"></i> Cocok untuk:</h4>
                                            <p><?php
                                            $skin_types = array(
                                                'all' => __('Semua Jenis Kulit', 'rose-cosmetics'),
                                                'dry' => __('Kulit Kering', 'rose-cosmetics'),
                                                'oily' => __('Kulit Berminyak', 'rose-cosmetics'),
                                                'combination' => __('Kulit Kombinasi', 'rose-cosmetics'),
                                                'sensitive' => __('Kulit Sensitif', 'rose-cosmetics')
                                            );
                                            echo $skin_types[$skin_type] ?? $skin_type;
                                            ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($ingredients) : ?>
                                        <div class="meta-item">
                                            <h4><i class="fas fa-leaf"></i> Bahan Utama:</h4>
                                            <p><?php echo esc_html($ingredients); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Add to Cart Section -->
                        <div class="add-to-cart-section">
                            <div class="quantity-selector">
                                <label for="quantity">Jumlah:</label>
                                <div class="quantity-input">
                                    <button type="button" class="quantity-btn minus">-</button>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="10">
                                    <button type="button" class="quantity-btn plus">+</button>
                                </div>
                            </div>
                            
                            <div class="cart-actions">
                                <button class="add-to-cart primary" data-product-id="<?php echo get_the_ID(); ?>">
                                    <i class="fas fa-shopping-bag"></i>
                                    <?php esc_html_e('Tambah ke Keranjang', 'rose-cosmetics'); ?>
                                </button>
                                
                                <button class="buy-now">
                                    <i class="fas fa-bolt"></i>
                                    <?php esc_html_e('Beli Sekarang', 'rose-cosmetics'); ?>
                                </button>
                            </div>
                            
                            <div class="product-actions">
                                <button class="wishlist-btn" data-product-id="<?php echo get_the_ID(); ?>">
                                    <i class="far fa-heart"></i>
                                    <?php esc_html_e('Tambah ke Wishlist', 'rose-cosmetics'); ?>
                                </button>
                                
                                <button class="share-btn">
                                    <i class="fas fa-share-alt"></i>
                                    <?php esc_html_e('Bagikan', 'rose-cosmetics'); ?>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Product Features -->
                        <div class="product-features">
                            <div class="feature-list">
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>BPOM Certified</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-leaf"></i>
                                    <span>Natural Ingredients</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-shipping-fast"></i>
                                    <span>Free Shipping</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-undo"></i>
                                    <span>30 Days Return</span>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                </div>
                
                <!-- Product Tabs -->
                <div class="product-tabs">
                    <nav class="tab-nav">
                        <button class="tab-btn active" data-tab="description">Deskripsi</button>
                        <button class="tab-btn" data-tab="how-to-use">Cara Penggunaan</button>
                        <button class="tab-btn" data-tab="ingredients">Ingredients</button>
                        <button class="tab-btn" data-tab="reviews">Ulasan (124)</button>
                    </nav>
                    
                    <div class="tab-content">
                        
                        <div id="description" class="tab-pane active">
                            <h3>Deskripsi Produk</h3>
                            <?php
                            $excerpt = get_the_excerpt();
                            if ($excerpt) {
                                echo '<p>' . $excerpt . '</p>';
                            }
                            the_content();
                            ?>
                        </div>
                        
                        <div id="how-to-use" class="tab-pane">
                            <h3>Cara Penggunaan</h3>
                            <?php
                            $how_to_use = get_post_meta(get_the_ID(), '_product_how_to_use', true);
                            if ($how_to_use) {
                                echo '<p>' . nl2br(esc_html($how_to_use)) . '</p>';
                            } else {
                                echo '<p>Gunakan sesuai petunjuk pada kemasan. Untuk hasil terbaik, gunakan secara teratur setiap hari.</p>';
                            }
                            ?>
                        </div>
                        
                        <div id="ingredients" class="tab-pane">
                            <h3>Kandungan Bahan</h3>
                            <?php
                            $ingredients = get_post_meta(get_the_ID(), '_product_ingredients', true);
                            if ($ingredients) {
                                echo '<p>' . nl2br(esc_html($ingredients)) . '</p>';
                            } else {
                                echo '<p>Semua bahan yang digunakan telah melalui uji keamanan dan sesuai standar BPOM.</p>';
                            }
                            ?>
                        </div>
                        
                        <div id="reviews" class="tab-pane">
                            <h3>Ulasan Pelanggan</h3>
                            
                            <div class="reviews-summary">
                                <div class="rating-breakdown">
                                    <div class="overall-rating">
                                        <span class="rating-number">4.8</span>
                                        <div class="stars">★★★★★</div>
                                        <span class="total-reviews">Berdasarkan 124 ulasan</span>
                                    </div>
                                    
                                    <div class="rating-bars">
                                        <div class="rating-bar">
                                            <span>5★</span>
                                            <div class="bar">
                                                <div class="fill" style="width: 80%"></div>
                                            </div>
                                            <span>80%</span>
                                        </div>
                                        <div class="rating-bar">
                                            <span>4★</span>
                                            <div class="bar">
                                                <div class="fill" style="width: 15%"></div>
                                            </div>
                                            <span>15%</span>
                                        </div>
                                        <div class="rating-bar">
                                            <span>3★</span>
                                            <div class="bar">
                                                <div class="fill" style="width: 3%"></div>
                                            </div>
                                            <span>3%</span>
                                        </div>
                                        <div class="rating-bar">
                                            <span>2★</span>
                                            <div class="bar">
                                                <div class="fill" style="width: 1%"></div>
                                            </div>
                                            <span>1%</span>
                                        </div>
                                        <div class="rating-bar">
                                            <span>1★</span>
                                            <div class="bar">
                                                <div class="fill" style="width: 1%"></div>
                                            </div>
                                            <span>1%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="reviews-list">
                                <!-- Sample reviews -->
                                <div class="review-item">
                                    <div class="review-header">
                                        <div class="reviewer-info">
                                            <div class="reviewer-avatar">👩</div>
                                            <div class="reviewer-details">
                                                <h4>Sari Indah</h4>
                                                <div class="review-rating">★★★★★</div>
                                                <span class="review-date">2 minggu yang lalu</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="review-content">
                                        <p>Produk ini benar-benar amazing! Sudah 3 minggu pakai dan kulit jadi lebih cerah dan lembut. Packagingnya juga cantik banget. Highly recommended!</p>
                                    </div>
                                </div>
                                
                                <div class="review-item">
                                    <div class="review-header">
                                        <div class="reviewer-info">
                                            <div class="reviewer-avatar">👩‍🦰</div>
                                            <div class="reviewer-details">
                                                <h4>Maya Putri</h4>
                                                <div class="review-rating">★★★★★</div>
                                                <span class="review-date">1 bulan yang lalu</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="review-content">
                                        <p>Cocok banget untuk kulit sensitif seperti saya. Tidak ada reaksi alergi dan hasilnya terlihat dalam 2 minggu. Akan beli lagi!</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="write-review">
                                <h4>Tulis Ulasan Anda</h4>
                                <form class="review-form">
                                    <div class="rating-input">
                                        <label>Rating:</label>
                                        <div class="star-rating">
                                            <input type="radio" name="rating" value="5" id="star5">
                                            <label for="star5">★</label>
                                            <input type="radio" name="rating" value="4" id="star4">
                                            <label for="star4">★</label>
                                            <input type="radio" name="rating" value="3" id="star3">
                                            <label for="star3">★</label>
                                            <input type="radio" name="rating" value="2" id="star2">
                                            <label for="star2">★</label>
                                            <input type="radio" name="rating" value="1" id="star1">
                                            <label for="star1">★</label>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="review-name">Nama:</label>
                                        <input type="text" id="review-name" name="name" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="review-comment">Ulasan:</label>
                                        <textarea id="review-comment" name="comment" rows="4" required placeholder="Bagikan pengalaman Anda dengan produk ini..."></textarea>
                                    </div>
                                    
                                    <button type="submit" class="submit-review">Kirim Ulasan</button>
                                </form>
                            </div>
                        </div>
                        
                    </div>
                </div>
                
            </article>
            
        <?php endwhile; ?>
        
        <!-- Related Products -->
        <section class="related-products">
            <h2 class="section-title">Produk Terkait</h2>
            
            <div class="products-grid">
                <?php
                // Get related products based on category
                $terms = get_the_terms(get_the_ID(), 'product_category');
                if ($terms && !is_wp_error($terms)) {
                    $term_ids = array_map(function($term) { return $term->term_id; }, $terms);
                    
                    $related_products = new WP_Query(array(
                        'post_type' => 'product',
                        'posts_per_page' => 4,
                        'post__not_in' => array(get_the_ID()),
                        'tax_query' => array(
                            array(
                                'taxonomy' => 'product_category',
                                'field' => 'term_id',
                                'terms' => $term_ids,
                            ),
                        ),
                    ));
                } else {
                    // Fallback to latest products
                    $related_products = new WP_Query(array(
                        'post_type' => 'product',
                        'posts_per_page' => 4,
                        'post__not_in' => array(get_the_ID()),
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ));
                }
                
                if ($related_products->have_posts()) :
                    while ($related_products->have_posts()) : $related_products->the_post();
                        ?>
                        <div class="product-card">
                            <div class="product-image">
                                <?php if (has_post_thumbnail()) : ?>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('product-thumbnail'); ?>
                                    </a>
                                <?php else : ?>
                                    <div class="product-placeholder">
                                        <span class="product-emoji">💄</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-info">
                                <h3 class="product-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <div class="product-price">
                                    <?php echo rose_cosmetics_get_product_price(get_the_ID()); ?>
                                </div>
                                
                                <button class="add-to-cart" data-product-id="<?php echo get_the_ID(); ?>">
                                    <i class="fas fa-shopping-bag"></i>
                                    <?php esc_html_e('Tambah ke Keranjang', 'rose-cosmetics'); ?>
                                </button>
                            </div>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </section>
        
    </div>
</main>

<style>
/* Single Product Page Styles */
.product-page {
    padding: 2rem 0;
}

.breadcrumb ol {
    list-style: none;
    display: flex;
    gap: 0.5rem;
    margin-bottom: 2rem;
    font-size: 0.9rem;
}

.breadcrumb li:not(:last-child):after {
    content: "›";
    margin-left: 0.5rem;
    color: var(--primary-pink);
}

.breadcrumb a {
    color: var(--dark-gray);
    text-decoration: none;
}

.breadcrumb a:hover {
    color: var(--primary-pink);
}

.product-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    margin-bottom: 4rem;
}

.product-gallery {
    position: relative;
}

.main-image {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    background: var(--light-pink);
}

.product-main-image {
    width: 100%;
    height: auto;
    border-radius: 20px;
}

.product-placeholder-large {
    aspect-ratio: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 6rem;
    background: var(--gradient-soft);
}

.image-badges {
    position: absolute;
    top: 1rem;
    left: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.new-badge, .sale-badge {
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--white);
}

.new-badge {
    background: var(--gradient-pink);
}

.sale-badge {
    background: #ff4444;
}

.product-header {
    margin-bottom: 2rem;
}

.product-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: var(--dark-pink);
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.stars {
    color: #ffd700;
    font-size: 1.2rem;
}

.rating-text {
    color: var(--dark-gray);
    font-size: 0.9rem;
}

.product-price-section {
    margin-bottom: 2rem;
}

.price-display {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 0.5rem;
}

.sale-price {
    color: var(--primary-pink);
}

.original-price {
    text-decoration: line-through;
    color: #999;
    font-size: 1.5rem;
    margin-left: 1rem;
}

.savings {
    color: #ff4444;
    font-weight: 600;
}

.product-description {
    margin-bottom: 2rem;
    line-height: 1.8;
}

.meta-grid {
    display: grid;
    gap: 1rem;
    margin-bottom: 2rem;
}

.meta-item h4 {
    color: var(--dark-pink);
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.meta-item i {
    color: var(--primary-pink);
}

.add-to-cart-section {
    background: var(--light-pink);
    padding: 2rem;
    border-radius: 20px;
    margin-bottom: 2rem;
}

.quantity-selector {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.quantity-input {
    display: flex;
    border: 2px solid var(--primary-pink);
    border-radius: 10px;
    overflow: hidden;
}

.quantity-btn {
    background: var(--primary-pink);
    color: var(--white);
    border: none;
    padding: 0.5rem 1rem;
    cursor: pointer;
    font-size: 1.2rem;
}

.quantity-input input {
    border: none;
    padding: 0.5rem 1rem;
    text-align: center;
    width: 60px;
    background: var(--white);
}

.cart-actions {
    display: flex;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.add-to-cart.primary, .buy-now {
    flex: 1;
    padding: 1rem 2rem;
    border: none;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.add-to-cart.primary {
    background: var(--gradient-pink);
    color: var(--white);
}

.buy-now {
    background: var(--dark-gray);
    color: var(--white);
}

.product-actions {
    display: flex;
    gap: 1rem;
}

.wishlist-btn, .share-btn {
    flex: 1;
    padding: 0.8rem;
    border: 2px solid var(--primary-pink);
    background: transparent;
    color: var(--primary-pink);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.wishlist-btn:hover, .share-btn:hover {
    background: var(--primary-pink);
    color: var(--white);
}

.product-features {
    border-top: 1px solid #eee;
    padding-top: 2rem;
}

.feature-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--dark-gray);
    font-size: 0.9rem;
}

.feature-item i {
    color: var(--primary-pink);
}

.product-tabs {
    margin-top: 4rem;
}

.tab-nav {
    display: flex;
    border-bottom: 2px solid #eee;
    margin-bottom: 2rem;
}

.tab-btn {
    background: none;
    border: none;
    padding: 1rem 2rem;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    transition: all 0.3s ease;
    font-weight: 500;
}

.tab-btn.active {
    color: var(--primary-pink);
    border-bottom-color: var(--primary-pink);
}

.tab-pane {
    display: none;
}

.tab-pane.active {
    display: block;
}

.reviews-summary {
    background: var(--light-pink);
    padding: 2rem;
    border-radius: 15px;
    margin-bottom: 2rem;
}

.rating-breakdown {
    display: grid;
    grid-template-columns: auto 1fr;
    gap: 2rem;
    align-items: center;
}

.overall-rating {
    text-align: center;
}

.rating-number {
    font-size: 3rem;
    font-weight: bold;
    color: var(--primary-pink);
}

.rating-bars {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.rating-bar {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.9rem;
}

.bar {
    flex: 1;
    height: 8px;
    background: #eee;
    border-radius: 4px;
    overflow: hidden;
}

.fill {
    height: 100%;
    background: var(--gradient-pink);
}

.review-item {
    border-bottom: 1px solid #eee;
    padding: 1.5rem 0;
}

.review-header {
    margin-bottom: 1rem;
}

.reviewer-info {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.reviewer-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: var(--gradient-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.review-rating {
    color: #ffd700;
    margin: 0.2rem 0;
}

.review-date {
    color: #999;
    font-size: 0.8rem;
}

.write-review {
    background: var(--light-gray);
    padding: 2rem;
    border-radius: 15px;
    margin-top: 2rem;
}

.star-rating {
    display: flex;
    flex-direction: row-reverse;
    gap: 0.2rem;
}

.star-rating input {
    display: none;
}

.star-rating label {
    color: #ddd;
    font-size: 1.5rem;
    cursor: pointer;
    transition: color 0.2s ease;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #ffd700;
}

.related-products {
    margin-top: 4rem;
    padding-top: 4rem;
    border-top: 2px solid #eee;
}

/* Mobile responsive */
@media (max-width: 768px) {
    .product-content {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .product-title {
        font-size: 2rem;
    }
    
    .cart-actions {
        flex-direction: column;
    }
    
    .feature-list {
        grid-template-columns: 1fr;
    }
    
    .tab-nav {
        overflow-x: auto;
        white-space: nowrap;
    }
    
    .rating-breakdown {
        grid-template-columns: 1fr;
        text-align: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Quantity selector
    const quantityInput = document.querySelector('#quantity');
    const minusBtn = document.querySelector('.quantity-btn.minus');
    const plusBtn = document.querySelector('.quantity-btn.plus');
    
    if (quantityInput && minusBtn && plusBtn) {
        minusBtn.addEventListener('click', function() {
            const current = parseInt(quantityInput.value);
            if (current > 1) {
                quantityInput.value = current - 1;
            }
        });
        
        plusBtn.addEventListener('click', function() {
            const current = parseInt(quantityInput.value);
            const max = parseInt(quantityInput.getAttribute('max')) || 10;
            if (current < max) {
                quantityInput.value = current + 1;
            }
        });
    }
    
    // Product tabs
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetTab = this.getAttribute('data-tab');
            
            // Remove active classes
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));
            
            // Add active classes
            this.classList.add('active');
            document.getElementById(targetTab).classList.add('active');
        });
    });
    
    // Wishlist functionality
    const wishlistBtn = document.querySelector('.wishlist-btn');
    if (wishlistBtn) {
        wishlistBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            const text = this.querySelector('span') || this.childNodes[this.childNodes.length - 1];
            
            if (icon.classList.contains('far')) {
                icon.className = 'fas fa-heart';
                this.style.background = 'var(--primary-pink)';
                this.style.color = 'var(--white)';
                if (text.textContent) text.textContent = ' Sudah di Wishlist';
            } else {
                icon.className = 'far fa-heart';
                this.style.background = 'transparent';
                this.style.color = 'var(--primary-pink)';
                if (text.textContent) text.textContent = ' Tambah ke Wishlist';
            }
        });
    }
    
    // Share functionality
    const shareBtn = document.querySelector('.share-btn');
    if (shareBtn) {
        shareBtn.addEventListener('click', function() {
            if (navigator.share) {
                navigator.share({
                    title: document.title,
                    url: window.location.href
                });
            } else {
                // Fallback: copy to clipboard
                navigator.clipboard.writeText(window.location.href).then(function() {
                    alert('Link produk berhasil disalin!');
                });
            }
        });
    }
});
</script>

<?php
get_footer();
?>
