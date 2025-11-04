<?php
/**
 * Search form template
 *
 * @package Rose_Cosmetics
 */
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <div class="search-field-container">
        <input type="search" 
               class="search-field" 
               placeholder="<?php echo esc_attr_x('Cari produk kecantikan...', 'placeholder', 'rose-cosmetics'); ?>" 
               value="<?php echo get_search_query(); ?>" 
               name="s" 
               title="<?php echo esc_attr_x('Cari untuk:', 'label', 'rose-cosmetics'); ?>" 
               autocomplete="off"
               required />
        
        <button type="submit" class="search-submit" title="<?php echo esc_attr__('Cari', 'rose-cosmetics'); ?>">
            <i class="fas fa-search"></i>
            <span class="search-text"><?php echo esc_html_x('Cari', 'submit button', 'rose-cosmetics'); ?></span>
        </button>
    </div>
    
    <!-- Search Filters -->
    <div class="search-filters-container">
        <div class="search-filter-item">
            <label for="search_type"><?php esc_html_e('Kategori:', 'rose-cosmetics'); ?></label>
            <select name="post_type" id="search_type" class="search-filter-select">
                <option value=""><?php esc_html_e('Semua', 'rose-cosmetics'); ?></option>
                <option value="product" <?php selected(get_query_var('post_type'), 'product'); ?>><?php esc_html_e('Produk', 'rose-cosmetics'); ?></option>
                <option value="post" <?php selected(get_query_var('post_type'), 'post'); ?>><?php esc_html_e('Artikel', 'rose-cosmetics'); ?></option>
            </select>
        </div>
        
        <?php if (taxonomy_exists('product_category')) : ?>
            <div class="search-filter-item">
                <label for="product_category"><?php esc_html_e('Kategori Produk:', 'rose-cosmetics'); ?></label>
                <?php
                wp_dropdown_categories(array(
                    'taxonomy' => 'product_category',
                    'name' => 'product_category',
                    'id' => 'product_category',
                    'class' => 'search-filter-select',
                    'show_option_all' => __('Semua Kategori', 'rose-cosmetics'),
                    'selected' => get_query_var('product_category'),
                    'hierarchical' => true,
                    'hide_empty' => false
                ));
                ?>
            </div>
        <?php endif; ?>
        
        <div class="search-filter-item price-range">
            <label><?php esc_html_e('Rentang Harga:', 'rose-cosmetics'); ?></label>
            <div class="price-inputs">
                <input type="number" 
                       name="min_price" 
                       placeholder="Min" 
                       value="<?php echo esc_attr(get_query_var('min_price')); ?>"
                       class="price-input">
                <span class="price-separator">-</span>
                <input type="number" 
                       name="max_price" 
                       placeholder="Max" 
                       value="<?php echo esc_attr(get_query_var('max_price')); ?>"
                       class="price-input">
            </div>
        </div>
    </div>
    
    <!-- Quick Search Suggestions -->
    <div class="quick-search-suggestions">
        <span class="suggestions-label"><?php esc_html_e('Pencarian Populer:', 'rose-cosmetics'); ?></span>
        <div class="suggestions-list">
            <button type="button" class="suggestion-btn" data-search="serum wajah">
                <i class="fas fa-magic"></i>
                <?php esc_html_e('Serum Wajah', 'rose-cosmetics'); ?>
            </button>
            <button type="button" class="suggestion-btn" data-search="lipstik matte">
                <i class="fas fa-kiss"></i>
                <?php esc_html_e('Lipstik Matte', 'rose-cosmetics'); ?>
            </button>
            <button type="button" class="suggestion-btn" data-search="foundation">
                <i class="fas fa-paint-brush"></i>
                <?php esc_html_e('Foundation', 'rose-cosmetics'); ?>
            </button>
            <button type="button" class="suggestion-btn" data-search="skincare">
                <i class="fas fa-spa"></i>
                <?php esc_html_e('Skincare', 'rose-cosmetics'); ?>
            </button>
            <button type="button" class="suggestion-btn" data-search="moisturizer">
                <i class="fas fa-tint"></i>
                <?php esc_html_e('Moisturizer', 'rose-cosmetics'); ?>
            </button>
        </div>
    </div>
</form>

<style>
/* Search Form Styles */
.search-form {
    max-width: 800px;
    margin: 0 auto;
    background: var(--white);
    border-radius: 25px;
    padding: 1.5rem;
    box-shadow: 0 10px 30px rgba(255, 107, 157, 0.1);
    border: 2px solid var(--rose-gold);
    transition: all 0.3s ease;
}

.search-form:focus-within {
    border-color: var(--primary-pink);
    box-shadow: 0 15px 40px rgba(255, 107, 157, 0.2);
    transform: translateY(-2px);
}

.search-field-container {
    position: relative;
    display: flex;
    align-items: center;
    background: var(--light-pink);
    border-radius: 20px;
    padding: 0.5rem;
    margin-bottom: 1.5rem;
}

.search-field {
    flex: 1;
    border: none;
    background: transparent;
    padding: 1rem 1.5rem;
    font-size: 1.1rem;
    color: var(--dark-gray);
    outline: none;
    font-family: 'Georgia', serif;
}

.search-field::placeholder {
    color: var(--dark-gray);
    opacity: 0.7;
    font-style: italic;
}

.search-submit {
    background: var(--gradient-pink);
    border: none;
    padding: 1rem 2rem;
    border-radius: 15px;
    color: var(--white);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
}

.search-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 157, 0.4);
}

.search-submit:active {
    transform: translateY(0);
}

.search-text {
    font-size: 1rem;
}

/* Search Filters */
.search-filters-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: var(--gradient-soft);
    border-radius: 15px;
}

.search-filter-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.search-filter-item label {
    font-weight: 600;
    color: var(--dark-pink);
    font-size: 0.9rem;
}

.search-filter-select {
    padding: 0.8rem;
    border: 2px solid var(--rose-gold);
    border-radius: 10px;
    background: var(--white);
    color: var(--dark-gray);
    font-size: 0.9rem;
    transition: all 0.3s ease;
    outline: none;
}

.search-filter-select:focus {
    border-color: var(--primary-pink);
    box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
}

.price-range {
    grid-column: span 2;
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.price-input {
    flex: 1;
    padding: 0.8rem;
    border: 2px solid var(--rose-gold);
    border-radius: 10px;
    background: var(--white);
    color: var(--dark-gray);
    font-size: 0.9rem;
    transition: all 0.3s ease;
    outline: none;
    text-align: center;
}

.price-input:focus {
    border-color: var(--primary-pink);
    box-shadow: 0 0 0 3px rgba(255, 107, 157, 0.1);
}

.price-separator {
    color: var(--dark-pink);
    font-weight: bold;
    font-size: 1.2rem;
}

/* Quick Search Suggestions */
.quick-search-suggestions {
    text-align: center;
}

.suggestions-label {
    display: block;
    font-weight: 600;
    color: var(--dark-pink);
    margin-bottom: 1rem;
    font-size: 0.9rem;
}

.suggestions-list {
    display: flex;
    flex-wrap: wrap;
    gap: 0.8rem;
    justify-content: center;
}

.suggestion-btn {
    background: var(--white);
    border: 2px solid var(--primary-pink);
    color: var(--primary-pink);
    padding: 0.6rem 1.2rem;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    font-weight: 500;
}

.suggestion-btn:hover {
    background: var(--primary-pink);
    color: var(--white);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
}

.suggestion-btn:active {
    transform: translateY(0);
}

/* Advanced Search Toggle */
.advanced-search-toggle {
    text-align: center;
    margin-top: 1rem;
}

.toggle-btn {
    background: none;
    border: none;
    color: var(--primary-pink);
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin: 0 auto;
    transition: all 0.3s ease;
}

.toggle-btn:hover {
    color: var(--dark-pink);
}

.search-filters-container.hidden {
    display: none;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .search-form {
        padding: 1rem;
        border-radius: 20px;
    }
    
    .search-field-container {
        flex-direction: column;
        gap: 1rem;
    }
    
    .search-field {
        padding: 0.8rem 1rem;
        text-align: center;
    }
    
    .search-submit {
        width: 100%;
        justify-content: center;
        padding: 1rem;
    }
    
    .search-filters-container {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .price-range {
        grid-column: span 1;
    }
    
    .price-inputs {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .price-separator {
        transform: rotate(90deg);
    }
    
    .suggestions-list {
        gap: 0.5rem;
    }
    
    .suggestion-btn {
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .search-form {
        padding: 0.8rem;
        margin: 0 1rem;
    }
    
    .search-field {
        font-size: 1rem;
    }
    
    .search-submit .search-text {
        display: none;
    }
    
    .suggestions-list {
        flex-direction: column;
        align-items: center;
    }
    
    .suggestion-btn {
        width: 100%;
        max-width: 200px;
        justify-content: center;
    }
}

/* Search Form in Header */
.site-header .search-form {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 107, 157, 0.3);
}

.site-header .search-form:focus-within {
    background: var(--white);
    border-color: var(--primary-pink);
}

/* Search Form Animation */
@keyframes searchGlow {
    0% {
        box-shadow: 0 0 0 0 rgba(255, 107, 157, 0.4);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(255, 107, 157, 0.1);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(255, 107, 157, 0);
    }
}

.search-form.searching {
    animation: searchGlow 1.5s infinite;
}

/* Search Autocomplete */
.search-autocomplete {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: var(--white);
    border: 2px solid var(--rose-gold);
    border-top: none;
    border-radius: 0 0 15px 15px;
    max-height: 300px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
}

.autocomplete-item {
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--light-pink);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.8rem;
}

.autocomplete-item:hover {
    background: var(--light-pink);
    color: var(--primary-pink);
}

.autocomplete-item:last-child {
    border-bottom: none;
}

.autocomplete-icon {
    width: 20px;
    text-align: center;
    color: var(--primary-pink);
}

.autocomplete-text {
    flex: 1;
}

.autocomplete-type {
    font-size: 0.8rem;
    color: #666;
    background: var(--light-pink);
    padding: 0.2rem 0.5rem;
    border-radius: 10px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.querySelector('.search-form');
    const searchField = document.querySelector('.search-field');
    const suggestionBtns = document.querySelectorAll('.suggestion-btn');
    
    // Handle suggestion clicks
    suggestionBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const searchTerm = this.getAttribute('data-search');
            searchField.value = searchTerm;
            searchField.focus();
        });
    });
    
    // Add search animation
    searchForm.addEventListener('submit', function() {
        this.classList.add('searching');
        
        setTimeout(() => {
            this.classList.remove('searching');
        }, 2000);
    });
    
    // Auto-complete functionality (basic implementation)
    let autocompleteTimeout;
    
    searchField.addEventListener('input', function() {
        const query = this.value.trim();
        
        clearTimeout(autocompleteTimeout);
        
        if (query.length >= 2) {
            autocompleteTimeout = setTimeout(() => {
                // Here you would typically make an AJAX request to get suggestions
                // For now, we'll show some static suggestions
                showAutocompleteSuggestions(query);
            }, 300);
        } else {
            hideAutocompleteSuggestions();
        }
    });
    
    // Hide autocomplete when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchForm.contains(e.target)) {
            hideAutocompleteSuggestions();
        }
    });
    
    function showAutocompleteSuggestions(query) {
        // Remove existing autocomplete
        hideAutocompleteSuggestions();
        
        // Sample suggestions (in a real implementation, these would come from AJAX)
        const suggestions = [
            { text: 'Serum Vitamin C', type: 'Produk', icon: 'fas fa-magic' },
            { text: 'Lipstik Merah', type: 'Produk', icon: 'fas fa-kiss' },
            { text: 'Foundation Natural', type: 'Produk', icon: 'fas fa-paint-brush' },
            { text: 'Tips Skincare', type: 'Artikel', icon: 'fas fa-newspaper' },
            { text: 'Cara Makeup Natural', type: 'Artikel', icon: 'fas fa-newspaper' }
        ].filter(item => item.text.toLowerCase().includes(query.toLowerCase()));
        
        if (suggestions.length > 0) {
            const autocompleteDiv = document.createElement('div');
            autocompleteDiv.className = 'search-autocomplete';
            
            suggestions.forEach(suggestion => {
                const item = document.createElement('div');
                item.className = 'autocomplete-item';
                item.innerHTML = `
                    <i class="${suggestion.icon} autocomplete-icon"></i>
                    <span class="autocomplete-text">${suggestion.text}</span>
                    <span class="autocomplete-type">${suggestion.type}</span>
                `;
                
                item.addEventListener('click', function() {
                    searchField.value = suggestion.text;
                    hideAutocompleteSuggestions();
                    searchForm.submit();
                });
                
                autocompleteDiv.appendChild(item);
            });
            
            const fieldContainer = document.querySelector('.search-field-container');
            fieldContainer.style.position = 'relative';
            fieldContainer.appendChild(autocompleteDiv);
            autocompleteDiv.style.display = 'block';
        }
    }
    
    function hideAutocompleteSuggestions() {
        const existing = document.querySelector('.search-autocomplete');
        if (existing) {
            existing.remove();
        }
    }
    
    // Advanced search toggle
    const filtersContainer = document.querySelector('.search-filters-container');
    const toggleBtn = document.createElement('button');
    toggleBtn.className = 'toggle-btn';
    toggleBtn.type = 'button';
    toggleBtn.innerHTML = `
        <i class="fas fa-sliders-h"></i>
        <span>Pencarian Lanjutan</span>
    `;
    
    const toggleContainer = document.createElement('div');
    toggleContainer.className = 'advanced-search-toggle';
    toggleContainer.appendChild(toggleBtn);
    
    searchForm.insertBefore(toggleContainer, filtersContainer);
    
    // Initially hide filters on mobile
    if (window.innerWidth <= 768) {
        filtersContainer.classList.add('hidden');
    }
    
    toggleBtn.addEventListener('click', function() {
        const isHidden = filtersContainer.classList.contains('hidden');
        
        if (isHidden) {
            filtersContainer.classList.remove('hidden');
            this.innerHTML = `
                <i class="fas fa-chevron-up"></i>
                <span>Sembunyikan Filter</span>
            `;
        } else {
            filtersContainer.classList.add('hidden');
            this.innerHTML = `
                <i class="fas fa-sliders-h"></i>
                <span>Pencarian Lanjutan</span>
            `;
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            filtersContainer.classList.remove('hidden');
        } else if (!filtersContainer.classList.contains('hidden')) {
            // Keep current state on mobile
        }
    });
});
</script>
