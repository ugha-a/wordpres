# Rose Cosmetics WordPress Theme

Tema WordPress yang elegan dan profesional untuk toko kosmetik online dengan desain feminine yang menarik, aksen pink, dan nuansa bunga mawar yang indah.

## 🌹 Fitur Utama

### Desain & Visual
- **Desain Feminine Elegan**: Tata letak yang cantik dengan aksen pink dan nuansa bunga mawar
- **Responsif 100%**: Tampil sempurna di semua perangkat (desktop, tablet, mobile)
- **Animasi Halus**: Efek transisi dan animasi yang smooth untuk pengalaman pengguna yang menyenangkan
- **Typography Premium**: Menggunakan font Playfair Display dan Georgia untuk kesan mewah

### Fungsionalitas E-commerce
- **Custom Post Type Produk**: Sistem manajemen produk yang lengkap
- **Product Categories**: Kategorisasi produk (Skincare, Makeup, Body Care, Hair Care, Fragrance)
- **Product Attributes**: 
  - Harga reguler dan harga sale
  - Jenis kulit yang cocok
  - Bahan-bahan utama
  - Cara penggunaan
- **Product Gallery**: Galeri gambar produk dengan preview
- **Product Reviews**: Sistem ulasan dan rating produk
- **Quick View**: Modal quick view untuk preview produk cepat

### Layout & Navigation
- **Hero Section**: Banner utama dengan call-to-action yang menarik
- **Product Grid**: Grid produk yang responsif dengan filter dan sorting
- **Sidebar Widgets**: Area widget yang kaya fitur
- **Mega Menu Ready**: Dukungan untuk navigasi menu yang kompleks
- **Breadcrumb Navigation**: Navigasi breadcrumb untuk kemudahan browsing

### SEO & Performance
- **SEO Optimized**: Struktur HTML yang SEO-friendly
- **Page Speed Optimized**: Kode yang dioptimalkan untuk loading cepat
- **Schema Markup**: Markup terstruktur untuk rich snippets
- **Social Media Integration**: Open Graph dan Twitter Card support

## 🎨 Skema Warna

```css
--primary-pink: #ff6b9d
--light-pink: #ffeef4
--dark-pink: #e91e63
--rose-gold: #f4c2c2
--soft-pink: #ffb3d1
--cream: #faf7f5
```

## 📱 Responsivitas

Tema ini didesain mobile-first dengan breakpoint:
- **Mobile**: 320px - 767px
- **Tablet**: 768px - 1023px
- **Desktop**: 1024px ke atas

## 🛠️ Instalasi

1. **Download tema** atau clone repository ini
2. **Upload** folder tema ke `/wp-content/themes/`
3. **Aktifkan tema** melalui WordPress Admin > Appearance > Themes
4. **Import demo content** (opsional) untuk melihat tampilan lengkap

## ⚙️ Konfigurasi

### Custom Post Types
Tema ini secara otomatis membuat custom post type "Product" dengan meta fields:
- Harga produk
- Harga sale
- Jenis kulit
- Bahan-bahan
- Cara penggunaan

### Widget Areas
Tema menyediakan beberapa area widget:
- Sidebar utama
- 3 area footer widget
- Area widget khusus produk

### Customizer Options
Melalui WordPress Customizer, Anda dapat mengatur:
- Hero section (judul, subtitle, tombol)
- Logo dan branding
- Warna tema (opsional)
- Pengaturan layout

## 📋 Template Files

```
rose-cosmetics/
├── style.css                 # Stylesheet utama
├── functions.php             # Fungsi tema
├── index.php                 # Template utama
├── header.php               # Header template
├── footer.php               # Footer template
├── sidebar.php              # Sidebar template
├── single-product.php       # Single product template
├── archive-product.php      # Product archive template
├── 404.php                  # Error 404 template
├── search.php               # Search results template
├── assets/
│   ├── css/
│   │   └── responsive.css   # CSS responsif tambahan
│   ├── js/
│   │   └── main.js          # JavaScript utama
│   └── images/              # Direktori gambar
└── README.md                # Dokumentasi ini
```

## 🎯 Target Penggunaan

Tema ini sangat cocok untuk:
- **Toko kosmetik online**
- **Brand kecantikan**
- **Salon dan spa**
- **Beauty blogger**
- **Influencer kecantikan**
- **Distributor produk kecantikan**

## 💡 Tips Penggunaan

### 1. Menambah Produk
1. Masuk ke WordPress Admin
2. Pilih "Products" > "Add New"
3. Isi informasi produk lengkap
4. Upload gambar produk berkualitas tinggi (minimal 600x600px)
5. Set kategori dan atribut produk

### 2. Kustomisasi Warna
Untuk mengubah skema warna, edit variabel CSS di `style.css`:
```css
:root {
    --primary-pink: #ff6b9d;    /* Ubah sesuai keinginan */
    --light-pink: #ffeef4;
    /* ... */
}
```

### 3. Menambah Widget
1. Masuk ke "Appearance" > "Widgets"
2. Drag widget ke area yang diinginkan
3. Konfigurasikan pengaturan widget

### 4. Mengoptimalkan Gambar
- Gunakan format WebP jika memungkinkan
- Kompress gambar sebelum upload
- Ukuran gambar produk: 600x600px (minimal)
- Ukuran gambar hero: 1920x800px

## 🔧 Kustomisasi Lanjutan

### Menambah Custom CSS
Tambahkan CSS kustom melalui:
1. "Appearance" > "Customize" > "Additional CSS", atau
2. Edit langsung file `style.css`

### Menambah Custom JavaScript
Edit file `assets/js/main.js` atau tambahkan melalui `functions.php`:

```php
function add_custom_scripts() {
    wp_enqueue_script('custom-script', get_template_directory_uri() . '/js/custom.js', array('jquery'), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'add_custom_scripts');
```

### Hook dan Filter yang Tersedia
```php
// Filter untuk mengubah jumlah produk per halaman
add_filter('rose_cosmetics_products_per_page', function($count) {
    return 12; // Ganti dengan jumlah yang diinginkan
});

// Action setelah produk ditambahkan ke keranjang
add_action('rose_cosmetics_after_add_to_cart', function($product_id) {
    // Custom code disini
});
```

## 🌟 Best Practices

### Content Strategy
1. **Gunakan gambar berkualitas tinggi** untuk semua produk
2. **Tulis deskripsi produk yang detail** dan menarik
3. **Tambahkan review pelanggan** untuk meningkatkan kredibilitas
4. **Update konten secara reguler** untuk SEO yang lebih baik

### Performance
1. **Gunakan caching plugin** seperti WP Rocket atau W3 Total Cache
2. **Optimasi database** secara berkala
3. **Gunakan CDN** untuk mempercepat loading gambar
4. **Kompres gambar** sebelum upload

### SEO
1. **Install plugin SEO** seperti Yoast atau RankMath
2. **Buat sitemap XML** untuk produk dan kategori
3. **Gunakan structured data** untuk rich snippets
4. **Optimasi meta description** untuk setiap halaman

## 🔗 Integrasi Plugin

Tema ini kompatibel dengan plugin populer:
- **WooCommerce**: Untuk e-commerce lengkap
- **Yoast SEO**: Untuk optimasi SEO
- **Contact Form 7**: Untuk form kontak
- **MailChimp**: Untuk newsletter
- **Instagram Feed**: Untuk feed Instagram

## 📞 Support & Updates

Untuk mendapatkan support dan update tema:
1. Simpan bookmark dokumentasi ini
2. Ikuti best practices yang disebutkan
3. Backup website secara berkala

## 📄 Lisensi

Tema ini dikembangkan untuk penggunaan komersial dan personal. Silakan gunakan sesuai kebutuhan Anda.

## 🙏 Credits

- **Font**: Google Fonts (Playfair Display, Georgia)
- **Icons**: Font Awesome
- **Inspiration**: Modern e-commerce design trends
- **Color Palette**: Feminine beauty industry standards

---

**Dibuat dengan ❤️ untuk industri kecantikan Indonesia**

*Rose Cosmetics Theme - Wujudkan toko kosmetik online impian Anda dengan desain yang elegan dan profesional.*
