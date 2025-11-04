<?php
/**
 * The template for displaying product archives
 *
 * @package Rose_Cosmetics
 */

get_header();
?>

<main id="primary" class="site-main products-archive">
    <div class="container">
        
        <!-- Page Header -->
        <header class="page-header">
            <div class="header-content">
                <h1 class="page-title">
                    <?php
                    if (is_post_type_archive('product')) {
                        esc_html_e('Semua Produk', 'rose-cosmetics');
                    } elseif (is_tax('product_category')) {
                        single_term_title();
                    } else {
                        the_archive_title();
                    }
                    ?>
                </h1>
                
                <?php if (is_tax('product_category')) : ?>
                    <div class="category-description">
                        <?php echo term_description(); ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="header-decoration">
                <span class="decoration-rose">🌹</span>
                <span class="decoration-sparkle">✨</span>
            </div>
        </header>
        
        <div class="products-container">
            
            <!-- Sidebar Filters -->
            <aside class="products-sidebar">
                <div class="filters-section">
                    <h3 class="filters-title">
                        <i class="fas fa-filter"></i>
                        <?php esc_html_e('Filter Produk', 'rose-cosmetics'); ?>
                    </h3>
                    
                    <!-- Category Filter -->
                    <div class="filter-group">
                        <h4 class="filter-title"><?php esc_html_e('Kategori', 'rose-cosmetics'); ?></h4>
                        <ul class="filter-list">
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="category" value="all" checked>
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Semua Kategori', 'rose-cosmetics'); ?>
                                    <span class="count">(68)</span>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="category" value="skincare">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Skincare', 'rose-cosmetics'); ?>
                                    <span class="count">(24)</span>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="category" value="makeup">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Makeup', 'rose-cosmetics'); ?>
                                    <span class="count">(18)</span>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="category" value="body-care">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Body Care', 'rose-cosmetics'); ?>
                                    <span class="count">(12)</span>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="category" value="hair-care">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Hair Care', 'rose-cosmetics'); ?>
                                    <span class="count">(8)</span>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="category" value="fragrance">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Fragrance', 'rose-cosmetics'); ?>
                                    <span class="count">(6)</span>
                                </label>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Price Filter -->
                    <div class="filter-group">
                        <h4 class="filter-title"><?php esc_html_e('Harga', 'rose-cosmetics'); ?></h4>
                        <div class="price-range">
                            <div class="price-inputs">
                                <input type="number" id="price-min" placeholder="Min" min="0">
                                <span class="price-separator">-</span>
                                <input type="number" id="price-max" placeholder="Max" min="0">
                            </div>
                            <button class="apply-price-filter"><?php esc_html_e('Terapkan', 'rose-cosmetics'); ?></button>
                        </div>
                        
                        <ul class="price-presets">
                            <li>
                                <label class="filter-option">
                                    <input type="radio" name="price-range" value="0-50000">
                                    <span class="checkmark"></span>
                                    Di bawah Rp 50.000
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="radio" name="price-range" value="50000-100000">
                                    <span class="checkmark"></span>
                                    Rp 50.000 - Rp 100.000
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="radio" name="price-range" value="100000-200000">
                                    <span class="checkmark"></span>
                                    Rp 100.000 - Rp 200.000
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="radio" name="price-range" value="200000-">
                                    <span class="checkmark"></span>
                                    Di atas Rp 200.000
                                </label>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Skin Type Filter -->
                    <div class="filter-group">
                        <h4 class="filter-title"><?php esc_html_e('Jenis Kulit', 'rose-cosmetics'); ?></h4>
                        <ul class="filter-list">
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="skin-type" value="all">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Semua Jenis Kulit', 'rose-cosmetics'); ?>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="skin-type" value="dry">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Kulit Kering', 'rose-cosmetics'); ?>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="skin-type" value="oily">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Kulit Berminyak', 'rose-cosmetics'); ?>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="skin-type" value="combination">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Kulit Kombinasi', 'rose-cosmetics'); ?>
                                </label>
                            </li>
                            <li>
                                <label class="filter-option">
                                    <input type="checkbox" name="skin-type" value="sensitive">
                                    <span class="checkmark"></span>
                                    <?php esc_html_e('Kulit Sensitif', 'rose-cosmetics'); ?>
                                </label>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Clear Filters -->
                    <button class="clear-filters">
                        <i class="fas fa-times"></i>
                        <?php esc_html_e('Hapus Semua Filter', 'rose-cosmetics'); ?>
                    </button>
                </div>
            </aside>
            
            <!-- Products Content -->
            <div class="products-content">
                
                <!-- Toolbar -->
                <div class="products-toolbar">
                    <div class="toolbar-left">
                        <span class="results-count">
                            <?php
                            global $wp_query;
                            $total = $wp_query->found_posts;
                            if ($total == 0) {
                                echo 'Tidak ada produk ditemukan';
                            } else {
                                printf(_n('Menampilkan %d produk', 'Menampilkan %d produk', $total, 'rose-cosmetics'), $total);
                            }
                            ?>
                        </span>
                    </div>
                    
                    <div class="toolbar-right">
                        <div class="view-toggle">
                            <button class="view-btn grid-view active" data-view="grid" title="Grid View">
                                <i class="fas fa-th"></i>
                            </button>
                            <button class="view-btn list-view" data-view="list" title="List View">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                        
                        <div class="sort-dropdown">
                            <select id="product-sort">
                                <option value="date"><?php esc_html_e('Terbaru', 'rose-cosmetics'); ?></option>
                                <option value="title"><?php esc_html_e('Nama A-Z', 'rose-cosmetics'); ?></option>
                                <option value="title-desc"><?php esc_html_e('Nama Z-A', 'rose-cosmetics'); ?></option>
                                <option value="price-low"><?php esc_html_e('Harga Terendah', 'rose-cosmetics'); ?></option>
                                <option value="price-high"><?php esc_html_e('Harga Tertinggi', 'rose-cosmetics'); ?></option>
                                <option value="popular"><?php esc_html_e('Terpopuler', 'rose-cosmetics'); ?></option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="products-grid" id="products-grid">
                    <?php if (have_posts()) : ?>
                        <?php while (have_posts()) : the_post(); ?>
                            <div class="product-card" data-category="<?php echo esc_attr(strtolower(get_the_title())); ?>" data-price="<?php echo get_post_meta(get_the_ID(), '_product_price', true) ?: 0; ?>">
                                <div class="product-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('product-thumbnail'); ?>
                                        </a>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <div class="product-placeholder">
                                                <span class="product-emoji">💄</span>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <div class="product-badges">
                                        <?php
                                        $sale_price = get_post_meta(get_the_ID(), '_product_sale_price', true);
                                        $regular_price = get_post_meta(get_the_ID(), '_product_price', true);
                                        if ($sale_price && $regular_price && $sale_price < $regular_price) :
                                            $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
                                        ?>
                                            <span class="sale-badge">-<?php echo $discount; ?>%</span>
                                        <?php endif; ?>
                                        
                                        <?php if (get_post_time('U') > strtotime('-30 days')) : ?>
                                            <span class="new-badge">NEW</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="product-actions">
                                        <button class="action-btn wishlist-btn" data-product-id="<?php echo get_the_ID(); ?>" title="Tambah ke Wishlist">
                                            <i class="far fa-heart"></i>
                                        </button>
                                        <button class="action-btn quick-view-btn" data-product-id="<?php echo get_the_ID(); ?>" title="Quick View">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="action-btn compare-btn" data-product-id="<?php echo get_the_ID(); ?>" title="Bandingkan">
                                            <i class="fas fa-exchange-alt"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="product-info">
                                    <div class="product-category">
                                        <?php
                                        $terms = get_the_terms(get_the_ID(), 'product_category');
                                        if ($terms && !is_wp_error($terms)) {
                                            echo '<a href="' . esc_url(get_term_link($terms[0])) . '">' . esc_html($terms[0]->name) . '</a>';
                                        }
                                        ?>
                                    </div>
                                    
                                    <h3 class="product-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    
                                    <div class="product-rating">
                                        <div class="stars">★★★★★</div>
                                        <span class="rating-count">(<?php echo rand(10, 150); ?>)</span>
                                    </div>
                                    
                                    <div class="product-price">
                                        <?php echo rose_cosmetics_get_product_price(get_the_ID()); ?>
                                    </div>
                                    
                                    <div class="product-description">
                                        <?php echo wp_trim_words(get_the_excerpt(), 12, '...'); ?>
                                    </div>
                                    
                                    <div class="product-meta">
                                        <?php
                                        $skin_type = get_post_meta(get_the_ID(), '_product_skin_type', true);
                                        if ($skin_type) :
                                        ?>
                                            <span class="skin-type-badge">
                                                <i class="fas fa-heart"></i>
                                                <?php
                                                $skin_types = array(
                                                    'all' => __('Semua Jenis Kulit', 'rose-cosmetics'),
                                                    'dry' => __('Kulit Kering', 'rose-cosmetics'),
                                                    'oily' => __('Kulit Berminyak', 'rose-cosmetics'),
                                                    'combination' => __('Kulit Kombinasi', 'rose-cosmetics'),
                                                    'sensitive' => __('Kulit Sensitif', 'rose-cosmetics')
                                                );
                                                echo $skin_types[$skin_type] ?? $skin_type;
                                                ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <button class="add-to-cart" data-product-id="<?php echo get_the_ID(); ?>">
                                        <i class="fas fa-shopping-bag"></i>
                                        <?php esc_html_e('Tambah ke Keranjang', 'rose-cosmetics'); ?>
                                    </button>
                                </div>
                            </div>
                        <?php endwhile; ?>
                        
                    <?php else : ?>
                        <!-- No products found -->
                        <div class="no-products-found">
                            <div class="no-products-content">
                                <div class="no-products-icon">🔍</div>
                                <h3><?php esc_html_e('Produk Tidak Ditemukan', 'rose-cosmetics'); ?></h3>
                                <p><?php esc_html_e('Maaf, tidak ada produk yang sesuai dengan kriteria pencarian Anda.', 'rose-cosmetics'); ?></p>
                                <a href="<?php echo esc_url(home_url('/products/')); ?>" class="btn-secondary">
                                    <?php esc_html_e('Lihat Semua Produk', 'rose-cosmetics'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Pagination -->
                <?php
                the_posts_pagination(array(
                    'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __('Previous', 'rose-cosmetics'),
                    'next_text' => __('Next', 'rose-cosmetics') . ' <i class="fas fa-chevron-right"></i>',
                    'class' => 'products-pagination'
                ));
                ?>
                
            </div>
            
        </div>
        
    </div>
</main>

<style>
/* Products Archive Page Styles */
.products-archive {
    padding: 2rem 0;
}

.page-header {
    position: relative;
    background: var(--gradient-soft);
    padding: 3rem 2rem;
    border-radius: 20px;
    margin-bottom: 3rem;
    text-align: center;
    overflow: hidden;
}

.header-content h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    background: var(--gradient-pink);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.category-description {
    max-width: 600px;
    margin: 0 auto;
    font-size: 1.1rem;
    color: var(--dark-gray);
}

.header-decoration {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 2rem;
    opacity: 0.3;
}

.decoration-sparkle {
    margin-left: 1rem;
    animation: sparkle 2s ease-in-out infinite;
}

@keyframes sparkle {
    0%, 100% { transform: scale(1) rotate(0deg); }
    50% { transform: scale(1.2) rotate(180deg); }
}

.products-container {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 3rem;
}

/* Sidebar Filters */
.products-sidebar {
    background: var(--white);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    position: sticky;
    top: 100px;
    max-height: calc(100vh - 120px);
    overflow-y: auto;
}

.filters-title {
    color: var(--dark-pink);
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--rose-gold);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.filter-group {
    margin-bottom: 2.5rem;
}

.filter-title {
    color: var(--dark-pink);
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.filter-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.filter-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0;
    cursor: pointer;
    transition: color 0.3s ease;
}

.filter-option:hover {
    color: var(--primary-pink);
}

.filter-option input {
    display: none;
}

.checkmark {
    width: 16px;
    height: 16px;
    border: 2px solid var(--primary-pink);
    border-radius: 3px;
    position: relative;
    transition: all 0.3s ease;
}

.filter-option input:checked + .checkmark {
    background: var(--primary-pink);
}

.filter-option input:checked + .checkmark:after {
    content: "✓";
    position: absolute;
    top: -2px;
    left: 2px;
    color: white;
    font-size: 12px;
}

.count {
    margin-left: auto;
    color: #999;
    font-size: 0.9rem;
}

/* Price Filter */
.price-range {
    margin-bottom: 1rem;
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.price-inputs input {
    flex: 1;
    padding: 0.5rem;
    border: 2px solid var(--rose-gold);
    border-radius: 8px;
    font-size: 0.9rem;
}

.price-separator {
    color: var(--dark-gray);
}

.apply-price-filter {
    width: 100%;
    background: var(--gradient-pink);
    color: var(--white);
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.9rem;
}

.price-presets {
    list-style: none;
    padding: 0;
    margin: 1rem 0 0 0;
}

.clear-filters {
    width: 100%;
    background: transparent;
    color: var(--primary-pink);
    border: 2px solid var(--primary-pink);
    padding: 0.8rem 1rem;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.clear-filters:hover {
    background: var(--primary-pink);
    color: var(--white);
}

/* Products Content */
.products-content {
    min-height: 600px;
}

.products-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1rem;
    background: var(--white);
    border-radius: 15px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
}

.results-count {
    color: var(--dark-gray);
    font-weight: 500;
}

.toolbar-right {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.view-toggle {
    display: flex;
    border: 2px solid var(--rose-gold);
    border-radius: 8px;
    overflow: hidden;
}

.view-btn {
    background: transparent;
    border: none;
    padding: 0.5rem 0.8rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.view-btn.active {
    background: var(--primary-pink);
    color: var(--white);
}

.sort-dropdown select {
    padding: 0.5rem 1rem;
    border: 2px solid var(--rose-gold);
    border-radius: 8px;
    background: var(--white);
    color: var(--dark-gray);
    font-size: 0.9rem;
}

/* Products Grid */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.products-grid.list-view {
    grid-template-columns: 1fr;
}

.products-grid.list-view .product-card {
    display: flex;
    gap: 2rem;
    padding: 1.5rem;
    background: var(--white);
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.products-grid.list-view .product-image {
    flex-shrink: 0;
    width: 200px;
}

.products-grid.list-view .product-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.product-card {
    background: var(--white);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px var(--shadow-pink);
}

.product-image {
    position: relative;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.1);
}

.product-placeholder {
    height: 250px;
    background: var(--gradient-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
}

.product-badges {
    position: absolute;
    top: 1rem;
    left: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.sale-badge, .new-badge {
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--white);
}

.sale-badge {
    background: #ff4444;
}

.new-badge {
    background: var(--gradient-pink);
}

.product-actions {
    position: absolute;
    top: 1rem;
    right: 1rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.product-card:hover .product-actions {
    opacity: 1;
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: var(--white);
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.action-btn:hover {
    background: var(--primary-pink);
    color: var(--white);
    transform: scale(1.1);
}

.product-info {
    padding: 1.5rem;
}

.product-category {
    font-size: 0.8rem;
    color: var(--primary-pink);
    text-transform: uppercase;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.product-category a {
    color: inherit;
    text-decoration: none;
}

.product-title {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
}

.product-title a {
    color: var(--dark-gray);
    text-decoration: none;
    transition: color 0.3s ease;
}

.product-title a:hover {
    color: var(--primary-pink);
}

.product-rating {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.stars {
    color: #ffd700;
    font-size: 0.9rem;
}

.rating-count {
    color: #999;
    font-size: 0.8rem;
}

.product-price {
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 0.8rem;
}

.product-description {
    color: var(--dark-gray);
    font-size: 0.9rem;
    line-height: 1.5;
    margin-bottom: 1rem;
}

.skin-type-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    background: var(--light-pink);
    color: var(--dark-pink);
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    margin-bottom: 1rem;
}

.add-to-cart {
    width: 100%;
    background: var(--gradient-pink);
    color: var(--white);
    border: none;
    padding: 0.8rem;
    border-radius: 25px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.add-to-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px var(--shadow-pink);
}

/* No Products Found */
.no-products-found {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
}

.no-products-content {
    max-width: 400px;
    margin: 0 auto;
}

.no-products-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.no-products-content h3 {
    color: var(--dark-pink);
    margin-bottom: 1rem;
}

.no-products-content p {
    color: var(--dark-gray);
    margin-bottom: 2rem;
}

/* Pagination */
.products-pagination {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
}

.products-pagination .page-numbers {
    padding: 0.8rem 1.2rem;
    background: var(--white);
    color: var(--dark-gray);
    border: 2px solid var(--rose-gold);
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.products-pagination .page-numbers:hover,
.products-pagination .page-numbers.current {
    background: var(--primary-pink);
    color: var(--white);
    border-color: var(--primary-pink);
}

/* Mobile Responsive */
@media (max-width: 1024px) {
    .products-container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .products-sidebar {
        position: static;
        max-height: none;
    }
}

@media (max-width: 768px) {
    .page-header h1 {
        font-size: 2rem;
    }
    
    .products-toolbar {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .toolbar-right {
        justify-content: space-between;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 1.5rem;
    }
    
    .products-grid.list-view .product-card {
        flex-direction: column;
    }
    
    .products-grid.list-view .product-image {
        width: 100%;
    }
}

@media (max-width: 480px) {
    .products-grid {
        grid-template-columns: 1fr;
    }
    
    .filter-group {
        margin-bottom: 1.5rem;
    }
    
    .products-sidebar {
        padding: 1.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // View toggle functionality
    const gridViewBtn = document.querySelector('.grid-view');
    const listViewBtn = document.querySelector('.list-view');
    const productsGrid = document.getElementById('products-grid');
    
    if (gridViewBtn && listViewBtn && productsGrid) {
        gridViewBtn.addEventListener('click', function() {
            productsGrid.classList.remove('list-view');
            gridViewBtn.classList.add('active');
            listViewBtn.classList.remove('active');
        });
        
        listViewBtn.addEventListener('click', function() {
            productsGrid.classList.add('list-view');
            listViewBtn.classList.add('active');
            gridViewBtn.classList.remove('active');
        });
    }
    
    // Filter functionality
    const filterCheckboxes = document.querySelectorAll('.filter-option input');
    const productCards = document.querySelectorAll('.product-card');
    
    filterCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            applyFilters();
        });
    });
    
    function applyFilters() {
        const activeCategories = Array.from(document.querySelectorAll('input[name="category"]:checked')).map(cb => cb.value);
        const activeSkinTypes = Array.from(document.querySelectorAll('input[name="skin-type"]:checked')).map(cb => cb.value);
        const activePriceRange = document.querySelector('input[name="price-range"]:checked')?.value;
        
        productCards.forEach(card => {
            let showCard = true;
            
            // Category filter
            if (activeCategories.length > 0 && !activeCategories.includes('all')) {
                const cardCategory = card.getAttribute('data-category');
                if (!activeCategories.some(cat => cardCategory.includes(cat))) {
                    showCard = false;
                }
            }
            
            // Price filter
            if (activePriceRange && activePriceRange !== 'all') {
                const cardPrice = parseInt(card.getAttribute('data-price'));
                const [minPrice, maxPrice] = activePriceRange.split('-').map(p => parseInt(p) || Infinity);
                
                if (cardPrice < minPrice || (maxPrice !== Infinity && cardPrice > maxPrice)) {
                    showCard = false;
                }
            }
            
            // Show/hide card
            if (showCard) {
                card.style.display = 'block';
                card.style.opacity = '1';
            } else {
                card.style.opacity = '0';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
        
        // Update results count
        const visibleCards = Array.from(productCards).filter(card => card.style.display !== 'none');
        const resultsCount = document.querySelector('.results-count');
        if (resultsCount) {
            resultsCount.textContent = `Menampilkan ${visibleCards.length} produk`;
        }
    }
    
    // Clear filters
    const clearFiltersBtn = document.querySelector('.clear-filters');
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function() {
            filterCheckboxes.forEach(checkbox => {
                checkbox.checked = checkbox.value === 'all';
            });
            applyFilters();
        });
    }
    
    // Sort functionality
    const sortSelect = document.getElementById('product-sort');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const sortBy = this.value;
            const cardsArray = Array.from(productCards);
            
            cardsArray.sort((a, b) => {
                switch (sortBy) {
                    case 'title':
                        return a.querySelector('.product-title a').textContent.localeCompare(b.querySelector('.product-title a').textContent);
                    case 'title-desc':
                        return b.querySelector('.product-title a').textContent.localeCompare(a.querySelector('.product-title a').textContent);
                    case 'price-low':
                        return parseInt(a.getAttribute('data-price')) - parseInt(b.getAttribute('data-price'));
                    case 'price-high':
                        return parseInt(b.getAttribute('data-price')) - parseInt(a.getAttribute('data-price'));
                    default:
                        return 0;
                }
            });
            
            // Re-append sorted cards
            cardsArray.forEach(card => {
                productsGrid.appendChild(card);
            });
        });
    }
});
</script>

<?php
get_footer();
?>
