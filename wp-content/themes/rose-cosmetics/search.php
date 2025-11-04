<?php
/**
 * The template for displaying search results pages
 *
 * @package Rose_Cosmetics
 */

get_header();
?>

<main id="primary" class="site-main search-results-page">
    <div class="container">
        
        <!-- Search Header -->
        <header class="search-header">
            <div class="search-info">
                <?php if (have_posts()) : ?>
                    <h1 class="search-title">
                        <?php
                        printf(
                            esc_html__('Hasil Pencarian untuk: %s', 'rose-cosmetics'),
                            '<span class="search-term">' . get_search_query() . '</span>'
                        );
                        ?>
                    </h1>
                    
                    <p class="search-count">
                        <?php
                        global $wp_query;
                        $total = $wp_query->found_posts;
                        printf(
                            _n('Ditemukan %d hasil', 'Ditemukan %d hasil', $total, 'rose-cosmetics'),
                            $total
                        );
                        ?>
                    </p>
                <?php else : ?>
                    <h1 class="search-title">
                        <?php
                        printf(
                            esc_html__('Tidak Ada Hasil untuk: %s', 'rose-cosmetics'),
                            '<span class="search-term">' . get_search_query() . '</span>'
                        );
                        ?>
                    </h1>
                    
                    <p class="search-count">
                        <?php esc_html_e('Maaf, pencarian Anda tidak menemukan hasil apapun.', 'rose-cosmetics'); ?>
                    </p>
                <?php endif; ?>
            </div>
            
            <!-- Search Form -->
            <div class="search-form-container">
                <h3><?php esc_html_e('Coba Pencarian Lain', 'rose-cosmetics'); ?></h3>
                <?php get_search_form(); ?>
                
                <div class="search-suggestions">
                    <h4><?php esc_html_e('Saran Pencarian:', 'rose-cosmetics'); ?></h4>
                    <div class="suggestion-tags">
                        <a href="<?php echo esc_url(home_url('/?s=serum')); ?>" class="suggestion-tag">serum</a>
                        <a href="<?php echo esc_url(home_url('/?s=lipstik')); ?>" class="suggestion-tag">lipstik</a>
                        <a href="<?php echo esc_url(home_url('/?s=foundation')); ?>" class="suggestion-tag">foundation</a>
                        <a href="<?php echo esc_url(home_url('/?s=moisturizer')); ?>" class="suggestion-tag">moisturizer</a>
                        <a href="<?php echo esc_url(home_url('/?s=cleanser')); ?>" class="suggestion-tag">cleanser</a>
                        <a href="<?php echo esc_url(home_url('/?s=mascara')); ?>" class="suggestion-tag">mascara</a>
                    </div>
                </div>
            </div>
        </header>
        
        <?php if (have_posts()) : ?>
            
            <div class="search-content">
                
                <!-- Filter Tabs -->
                <div class="search-filters">
                    <button class="filter-tab active" data-filter="all">
                        <i class="fas fa-th"></i>
                        <?php esc_html_e('Semua', 'rose-cosmetics'); ?>
                        <span class="count">(<?php echo $wp_query->found_posts; ?>)</span>
                    </button>
                    
                    <?php
                    // Count posts by type
                    $product_count = 0;
                    $post_count = 0;
                    $page_count = 0;
                    
                    foreach ($wp_query->posts as $post_item) {
                        switch ($post_item->post_type) {
                            case 'product':
                                $product_count++;
                                break;
                            case 'post':
                                $post_count++;
                                break;
                            case 'page':
                                $page_count++;
                                break;
                        }
                    }
                    ?>
                    
                    <?php if ($product_count > 0) : ?>
                        <button class="filter-tab" data-filter="product">
                            <i class="fas fa-spa"></i>
                            <?php esc_html_e('Produk', 'rose-cosmetics'); ?>
                            <span class="count">(<?php echo $product_count; ?>)</span>
                        </button>
                    <?php endif; ?>
                    
                    <?php if ($post_count > 0) : ?>
                        <button class="filter-tab" data-filter="post">
                            <i class="fas fa-newspaper"></i>
                            <?php esc_html_e('Artikel', 'rose-cosmetics'); ?>
                            <span class="count">(<?php echo $post_count; ?>)</span>
                        </button>
                    <?php endif; ?>
                    
                    <?php if ($page_count > 0) : ?>
                        <button class="filter-tab" data-filter="page">
                            <i class="fas fa-file"></i>
                            <?php esc_html_e('Halaman', 'rose-cosmetics'); ?>
                            <span class="count">(<?php echo $page_count; ?>)</span>
                        </button>
                    <?php endif; ?>
                </div>
                
                <!-- Search Results -->
                <div class="search-results">
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <article class="search-result-item <?php echo get_post_type(); ?>-item" data-type="<?php echo get_post_type(); ?>">
                            
                            <?php if (get_post_type() == 'product') : ?>
                                <!-- Product Result -->
                                <div class="result-image">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('product-thumbnail'); ?>
                                        </a>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <div class="result-placeholder product-placeholder">
                                                <span class="product-emoji">💄</span>
                                            </div>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <?php
                                    $sale_price = get_post_meta(get_the_ID(), '_product_sale_price', true);
                                    $regular_price = get_post_meta(get_the_ID(), '_product_price', true);
                                    if ($sale_price && $regular_price && $sale_price < $regular_price) :
                                        $discount = round((($regular_price - $sale_price) / $regular_price) * 100);
                                    ?>
                                        <span class="sale-badge">-<?php echo $discount; ?>%</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="result-content">
                                    <div class="result-meta">
                                        <span class="result-type product-type">
                                            <i class="fas fa-spa"></i>
                                            <?php esc_html_e('Produk', 'rose-cosmetics'); ?>
                                        </span>
                                        
                                        <?php
                                        $terms = get_the_terms(get_the_ID(), 'product_category');
                                        if ($terms && !is_wp_error($terms)) :
                                        ?>
                                            <span class="result-category">
                                                <i class="fas fa-tag"></i>
                                                <?php echo esc_html($terms[0]->name); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h2 class="result-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2>
                                    
                                    <div class="product-price">
                                        <?php echo rose_cosmetics_get_product_price(get_the_ID()); ?>
                                    </div>
                                    
                                    <div class="result-excerpt">
                                        <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                                    </div>
                                    
                                    <div class="result-actions">
                                        <button class="add-to-cart" data-product-id="<?php echo get_the_ID(); ?>">
                                            <i class="fas fa-shopping-bag"></i>
                                            <?php esc_html_e('Tambah ke Keranjang', 'rose-cosmetics'); ?>
                                        </button>
                                        
                                        <a href="<?php the_permalink(); ?>" class="view-product">
                                            <?php esc_html_e('Lihat Detail', 'rose-cosmetics'); ?>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                            <?php else : ?>
                                <!-- Post/Page Result -->
                                <div class="result-content full-width">
                                    <div class="result-meta">
                                        <span class="result-type <?php echo get_post_type(); ?>-type">
                                            <i class="fas fa-<?php echo get_post_type() == 'post' ? 'newspaper' : 'file'; ?>"></i>
                                            <?php echo get_post_type() == 'post' ? esc_html__('Artikel', 'rose-cosmetics') : esc_html__('Halaman', 'rose-cosmetics'); ?>
                                        </span>
                                        
                                        <?php if (get_post_type() == 'post') : ?>
                                            <span class="result-date">
                                                <i class="fas fa-calendar"></i>
                                                <?php echo get_the_date(); ?>
                                            </span>
                                            
                                            <?php
                                            $categories = get_the_category();
                                            if ($categories) :
                                            ?>
                                                <span class="result-category">
                                                    <i class="fas fa-folder"></i>
                                                    <?php echo esc_html($categories[0]->name); ?>
                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h2 class="result-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h2>
                                    
                                    <div class="result-excerpt">
                                        <?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?>
                                    </div>
                                    
                                    <div class="result-actions">
                                        <a href="<?php the_permalink(); ?>" class="read-more">
                                            <?php esc_html_e('Baca Selengkapnya', 'rose-cosmetics'); ?>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                                
                            <?php endif; ?>
                        </article>
                        
                    <?php endwhile; ?>
                </div>
                
                <!-- Pagination -->
                <?php
                the_posts_pagination(array(
                    'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __('Previous', 'rose-cosmetics'),
                    'next_text' => __('Next', 'rose-cosmetics') . ' <i class="fas fa-chevron-right"></i>',
                    'class' => 'search-pagination'
                ));
                ?>
                
            </div>
            
        <?php else : ?>
            
            <!-- No Results -->
            <div class="no-results">
                <div class="no-results-content">
                    <div class="no-results-icon">🔍</div>
                    <h2><?php esc_html_e('Tidak Ada Hasil Ditemukan', 'rose-cosmetics'); ?></h2>
                    <p><?php esc_html_e('Coba gunakan kata kunci yang berbeda atau lebih umum.', 'rose-cosmetics'); ?></p>
                    
                    <div class="search-tips">
                        <h3><?php esc_html_e('Tips Pencarian:', 'rose-cosmetics'); ?></h3>
                        <ul>
                            <li><?php esc_html_e('Periksa ejaan kata kunci', 'rose-cosmetics'); ?></li>
                            <li><?php esc_html_e('Gunakan kata kunci yang lebih umum', 'rose-cosmetics'); ?></li>
                            <li><?php esc_html_e('Coba gunakan sinonim', 'rose-cosmetics'); ?></li>
                            <li><?php esc_html_e('Kurangi jumlah kata kunci', 'rose-cosmetics'); ?></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Popular Products -->
                <div class="popular-products-section">
                    <h3><?php esc_html_e('Produk Populer', 'rose-cosmetics'); ?></h3>
                    <div class="products-grid">
                        <?php
                        // Show popular products as alternative
                        $popular_products = new WP_Query(array(
                            'post_type' => 'product',
                            'posts_per_page' => 6,
                            'orderby' => 'rand'
                        ));
                        
                        if ($popular_products->have_posts()) :
                            while ($popular_products->have_posts()) : $popular_products->the_post();
                        ?>
                                <div class="product-card">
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
                                    </div>
                                    
                                    <div class="product-info">
                                        <h4 class="product-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h4>
                                        <div class="product-price">
                                            <?php echo rose_cosmetics_get_product_price(get_the_ID()); ?>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>
            </div>
            
        <?php endif; ?>
        
    </div>
</main>

<style>
/* Search Results Page Styles */
.search-results-page {
    padding: 2rem 0;
}

.search-header {
    background: var(--gradient-soft);
    padding: 3rem 2rem;
    border-radius: 20px;
    margin-bottom: 3rem;
    text-align: center;
}

.search-title {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: var(--dark-pink);
}

.search-term {
    background: var(--gradient-pink);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: bold;
}

.search-count {
    font-size: 1.1rem;
    color: var(--dark-gray);
    margin-bottom: 2rem;
}

.search-form-container {
    max-width: 600px;
    margin: 0 auto;
}

.search-form-container h3 {
    color: var(--dark-pink);
    margin-bottom: 1rem;
}

.search-suggestions {
    margin-top: 2rem;
}

.search-suggestions h4 {
    color: var(--dark-pink);
    margin-bottom: 1rem;
    font-size: 1rem;
}

.suggestion-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    justify-content: center;
}

.suggestion-tag {
    background: var(--white);
    color: var(--primary-pink);
    padding: 0.5rem 1rem;
    border-radius: 20px;
    text-decoration: none;
    border: 2px solid var(--primary-pink);
    transition: all 0.3s ease;
    font-size: 0.9rem;
}

.suggestion-tag:hover {
    background: var(--primary-pink);
    color: var(--white);
}

/* Search Filters */
.search-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 2rem;
    justify-content: center;
}

.filter-tab {
    background: var(--white);
    border: 2px solid var(--rose-gold);
    padding: 0.8rem 1.5rem;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
}

.filter-tab.active {
    background: var(--primary-pink);
    color: var(--white);
    border-color: var(--primary-pink);
}

.filter-tab:hover:not(.active) {
    background: var(--light-pink);
    border-color: var(--primary-pink);
}

.filter-tab .count {
    background: rgba(255, 255, 255, 0.2);
    padding: 0.2rem 0.5rem;
    border-radius: 10px;
    font-size: 0.8rem;
}

.filter-tab.active .count {
    background: rgba(255, 255, 255, 0.3);
}

/* Search Results */
.search-results {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.search-result-item {
    background: var(--white);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    display: flex;
    gap: 2rem;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.search-result-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px var(--shadow-pink);
    border-color: var(--rose-gold);
}

.search-result-item.hidden {
    display: none;
}

.result-image {
    flex-shrink: 0;
    width: 200px;
    position: relative;
}

.result-image img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 15px;
}

.result-placeholder {
    width: 100%;
    height: 200px;
    background: var(--gradient-soft);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
}

.sale-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    background: #ff4444;
    color: var(--white);
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 600;
}

.result-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.result-content.full-width {
    width: 100%;
}

.result-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1rem;
}

.result-type {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.9rem;
    font-weight: 600;
    padding: 0.3rem 0.8rem;
    border-radius: 15px;
}

.product-type {
    background: var(--light-pink);
    color: var(--primary-pink);
}

.post-type {
    background: #e3f2fd;
    color: #1976d2;
}

.page-type {
    background: #f3e5f5;
    color: #7b1fa2;
}

.result-category,
.result-date {
    display: flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.8rem;
    color: #666;
}

.result-title {
    font-size: 1.3rem;
    margin-bottom: 1rem;
}

.result-title a {
    color: var(--dark-gray);
    text-decoration: none;
    transition: color 0.3s ease;
}

.result-title a:hover {
    color: var(--primary-pink);
}

.product-price {
    font-size: 1.2rem;
    font-weight: bold;
    margin-bottom: 1rem;
}

.result-excerpt {
    color: var(--dark-gray);
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.result-actions {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.add-to-cart {
    background: var(--gradient-pink);
    color: var(--white);
    border: none;
    padding: 0.8rem 1.5rem;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
}

.add-to-cart:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px var(--shadow-pink);
}

.view-product,
.read-more {
    color: var(--primary-pink);
    text-decoration: none;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: all 0.3s ease;
}

.view-product:hover,
.read-more:hover {
    color: var(--dark-pink);
    gap: 1rem;
}

/* No Results */
.no-results {
    text-align: center;
    padding: 4rem 2rem;
}

.no-results-content {
    max-width: 600px;
    margin: 0 auto 4rem auto;
}

.no-results-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.no-results h2 {
    color: var(--dark-pink);
    margin-bottom: 1rem;
}

.search-tips {
    background: var(--light-pink);
    padding: 2rem;
    border-radius: 15px;
    text-align: left;
    margin-top: 2rem;
}

.search-tips h3 {
    color: var(--dark-pink);
    margin-bottom: 1rem;
}

.search-tips ul {
    list-style-type: none;
    padding: 0;
}

.search-tips li {
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--rose-gold);
}

.search-tips li:before {
    content: "✓";
    color: var(--primary-pink);
    margin-right: 0.5rem;
}

.popular-products-section h3 {
    color: var(--dark-pink);
    margin-bottom: 2rem;
    font-size: 2rem;
}

.popular-products-section .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    max-width: 1000px;
    margin: 0 auto;
}

.popular-products-section .product-card {
    background: var(--white);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.popular-products-section .product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px var(--shadow-pink);
}

/* Pagination */
.search-pagination {
    display: flex;
    justify-content: center;
    margin-top: 3rem;
}

.search-pagination .page-numbers {
    padding: 0.8rem 1.2rem;
    margin: 0 0.3rem;
    background: var(--white);
    color: var(--dark-gray);
    border: 2px solid var(--rose-gold);
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.search-pagination .page-numbers:hover,
.search-pagination .page-numbers.current {
    background: var(--primary-pink);
    color: var(--white);
    border-color: var(--primary-pink);
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .search-title {
        font-size: 2rem;
    }
    
    .search-result-item {
        flex-direction: column;
        padding: 1.5rem;
    }
    
    .result-image {
        width: 100%;
    }
    
    .result-actions {
        flex-direction: column;
        align-items: stretch;
    }
    
    .add-to-cart {
        justify-content: center;
    }
    
    .search-filters {
        justify-content: flex-start;
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }
    
    .filter-tab {
        white-space: nowrap;
    }
    
    .suggestion-tags {
        justify-content: flex-start;
    }
    
    .popular-products-section .products-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .search-header {
        padding: 2rem 1rem;
    }
    
    .search-title {
        font-size: 1.5rem;
    }
    
    .search-result-item {
        padding: 1rem;
    }
    
    .popular-products-section .products-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const filterTabs = document.querySelectorAll('.filter-tab');
    const resultItems = document.querySelectorAll('.search-result-item');
    
    filterTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active tab
            filterTabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            
            // Filter results
            resultItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-type') === filter) {
                    item.classList.remove('hidden');
                    item.style.display = 'flex';
                } else {
                    item.classList.add('hidden');
                    item.style.display = 'none';
                }
            });
        });
    });
    
    // Highlight search terms in results
    const searchTerm = '<?php echo esc_js(get_search_query()); ?>';
    if (searchTerm) {
        const regex = new RegExp(`(${searchTerm})`, 'gi');
        
        resultItems.forEach(item => {
            const titleElement = item.querySelector('.result-title');
            const excerptElement = item.querySelector('.result-excerpt');
            
            if (titleElement) {
                titleElement.innerHTML = titleElement.innerHTML.replace(regex, '<mark>$1</mark>');
            }
            
            if (excerptElement) {
                excerptElement.innerHTML = excerptElement.innerHTML.replace(regex, '<mark>$1</mark>');
            }
        });
    }
});
</script>

<?php
get_footer();
?>
