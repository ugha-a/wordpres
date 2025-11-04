# LAPORAN PROYEK 1
## PEMBUATAN WEBSITE TOKO KOSMETIK MENGGUNAKAN WORDPRESS

---

**Disusun Oleh:**
Kelompok 2

**Mata Kuliah:**
Pemrograman Web

**Tanggal:**
3 November 2025

---

## DAFTAR ISI

1. [PENDAHULUAN](#pendahuluan)
2. [PEMBAHASAN](#pembahasan)
   - 2.1 [Tahapan Pembuatan Proyek](#tahapan-pembuatan-proyek)
   - 2.2 [Hasil dan Tampilan Website](#hasil-dan-tampilan-website)
3. [PENUTUP](#penutup)
   - 3.1 [Kesimpulan](#kesimpulan)
4. [DAFTAR PUSTAKA](#daftar-pustaka)

---

## 1. PENDAHULUAN

### 1.1 Latar Belakang

Dalam era digital saat ini, bisnis kosmetik dan kecantikan semakin berkembang pesat. Untuk mengikuti perkembangan zaman dan menjangkau lebih banyak pelanggan, diperlukan sebuah platform digital yang menarik dan fungsional. Website toko online menjadi salah satu solusi terbaik untuk memasarkan produk kosmetik kepada target market yang tepat.

WordPress sebagai Content Management System (CMS) yang populer menyediakan berbagai kemudahan dalam pembuatan website toko online. Dengan menggunakan tema khusus dan plugin yang tepat, kita dapat membuat website toko kosmetik yang profesional, menarik, dan user-friendly.

### 1.2 Rumusan Masalah

1. Bagaimana cara membuat tema WordPress yang sesuai untuk toko kosmetik?
2. Plugin apa saja yang diperlukan untuk mendukung fungsi toko online?
3. Bagaimana cara membuat konten yang menarik dan sesuai dengan target market?

### 1.3 Tujuan

1. Membuat tema WordPress yang elegan dan feminin untuk toko kosmetik
2. Mengimplementasikan plugin yang mendukung fungsi e-commerce
3. Membuat konten website yang menarik dan informatif
4. Menciptakan user experience yang optimal untuk pengunjung website

### 1.4 Manfaat

1. Meningkatkan brand awareness ROSE BEAUTY SHOP
2. Memperluas jangkauan pasar melalui platform digital
3. Memberikan kemudahan bagi pelanggan dalam berbelanja produk kosmetik
4. Meningkatkan penjualan melalui channel online

---

## 2. PEMBAHASAN

### 2.1 Tahapan Pembuatan Proyek

#### 2.1.1 Analisis Kebutuhan

Sebelum memulai pengembangan, dilakukan analisis kebutuhan sebagai berikut:

**Target Audience:**
- Wanita usia 18-45 tahun
- Pecinta produk kecantikan dan skincare
- Pengguna aktif internet dan media sosial

**Fitur yang Dibutuhkan:**
- Katalog produk yang menarik
- Sistem keranjang belanja
- Formulir kontak dan konsultasi
- Blog untuk tips kecantikan
- Galeri produk dan testimoni

**Desain Requirements:**
- Warna dominan pink dengan aksen emas
- Typography yang elegan dan mudah dibaca
- Layout responsive untuk semua device
- Navigasi yang intuitif

#### 2.1.2 Pembuatan Tema Custom

**Struktur File Tema:**
```
rose-cosmetics/
├── style.css
├── index.php
├── header.php
├── footer.php
├── functions.php
├── single-product.php
├── archive-product.php
├── sidebar.php
├── searchform.php
├── search.php
├── 404.php
├── page-about.php
├── page-contact.php
└── assets/
    ├── css/
    ├── js/
    └── images/
```

**Komponen Utama Tema:**

1. **Header (header.php)**
   - Logo ROSE BEAUTY SHOP
   - Menu navigasi utama
   - Search bar
   - Shopping cart icon
   - Contact button

2. **Styling (style.css)**
   - Color scheme pink dan rose gold
   - Typography menggunakan Playfair Display dan Open Sans
   - CSS Grid dan Flexbox untuk layout
   - Responsive design dengan media queries
   - Animasi hover dan transisi yang smooth

3. **Functions (functions.php)**
   - Enqueue styles dan scripts
   - Menu support
   - Widget areas
   - Custom post types untuk produk
   - WooCommerce support

4. **Footer (footer.php)**
   - Informasi kontak
   - Social media links
   - Newsletter subscription
   - Copyright information

#### 2.1.3 Implementasi Plugin

**Plugin Utama yang Digunakan:**

1. **WooCommerce**
   - E-commerce functionality
   - Product management
   - Shopping cart dan checkout
   - Payment gateway integration

2. **Elementor Page Builder**
   - Drag & drop page builder
   - Custom layouts
   - Responsive editing
   - Pre-designed templates

3. **Yoast SEO**
   - Search engine optimization
   - Meta tags management
   - XML sitemaps
   - Social media integration

4. **Contact Form 7**
   - Custom contact forms
   - Spam protection
   - Email notifications
   - Form validation

5. **Instagram Feed**
   - Display Instagram posts
   - Social proof
   - Increase engagement
   - Auto-sync content

#### 2.1.4 Pembuatan Konten

**Struktur Konten Website:**

1. **Homepage**
   - Hero section dengan tagline menarik
   - Featured products
   - About us section
   - Testimonials
   - Instagram feed
   - Newsletter signup

2. **Product Pages**
   - Product categories (Skincare, Makeup, Fragrance)
   - Product detail pages dengan galeri foto
   - Product descriptions dan ingredients
   - Customer reviews
   - Related products

3. **About Page**
   - Brand story ROSE BEAUTY SHOP
   - Mission dan vision
   - Team information
   - Brand values

4. **Blog/Tips**
   - Beauty tips dan tutorials
   - Product reviews
   - Skincare routines
   - Makeup trends

5. **Contact Page**
   - Contact form
   - Store location map
   - Business hours
   - Social media links

### 2.2 Hasil dan Tampilan Website

#### 2.2.1 Desain Visual

**Color Palette:**
- Primary Pink: #E91E63
- Rose Gold: #F8BBD9
- Soft Pink: #FCE4EC
- White: #FFFFFF
- Dark Text: #2C2C2C

**Typography:**
- Headings: Playfair Display (Elegant serif)
- Body text: Open Sans (Clean sans-serif)
- Accent: Dancing Script (Script untuk elemen dekoratif)

**Layout Features:**
- Clean dan minimalist design
- Generous white space
- Card-based product layout
- Smooth hover animations
- Gradient overlays untuk depth

#### 2.2.2 Responsive Design

Website telah dioptimasi untuk berbagai ukuran layar:

**Desktop (1200px+):**
- Multi-column layout
- Sidebar dengan widgets
- Full navigation menu
- Large product images

**Tablet (768px - 1199px):**
- Adjusted grid layouts
- Collapsed sidebar
- Touch-friendly buttons
- Optimized image sizes

**Mobile (< 768px):**
- Single column layout
- Hamburger menu
- Swipe gestures
- Mobile-optimized forms

#### 2.2.3 Performa dan Optimasi

**Performance Optimizations:**
- Compressed images
- Minified CSS dan JavaScript
- Browser caching
- CDN integration untuk fonts
- Lazy loading untuk images

**SEO Optimizations:**
- Semantic HTML structure
- Meta tags optimization
- Schema markup
- XML sitemaps
- Fast loading speed

#### 2.2.4 User Experience (UX)

**Navigation:**
- Intuitive menu structure
- Breadcrumb navigation
- Search functionality
- Filter dan sort options

**Shopping Experience:**
- Quick view produk
- Wishlist functionality
- Easy checkout process
- Multiple payment options

**Mobile UX:**
- Touch-friendly interface
- Swipe gestures
- Mobile-optimized checkout
- App-like experience

---

## 3. PENUTUP

### 3.1 Kesimpulan

Proyek pembuatan website ROSE BEAUTY SHOP telah berhasil diselesaikan dengan menggunakan WordPress sebagai platform utama. Tema custom yang dikembangkan berhasil menciptakan identitas visual yang kuat dengan desain yang elegan, feminin, dan profesional sesuai dengan target market toko kosmetik.

**Pencapaian Utama:**

1. **Tema Custom yang Responsif**
   - Berhasil membuat tema WordPress dari nol dengan desain yang sesuai branding
   - Implementasi responsive design yang optimal di semua device
   - Color scheme pink dan rose gold yang menarik untuk target audience

2. **Integrasi Plugin E-commerce**
   - WooCommerce terintegrasi dengan baik untuk fungsi toko online
   - Plugin pendukung lainnya berfungsi optimal
   - User experience yang smooth dari browsing hingga checkout

3. **Konten yang Engaging**
   - Struktur konten yang terorganisir dengan baik
   - Copy writing yang menarik dan persuasif
   - Visual content yang mendukung brand image

4. **Optimasi Performance dan SEO**
   - Website loading speed yang optimal
   - SEO-friendly structure
   - Mobile-first approach

**Kendala yang Dihadapi:**

1. **Kompatibilitas Plugin**
   - Beberapa plugin memerlukan konfigurasi khusus
   - Perlu testing compatibility antar plugin

2. **Responsive Design**
   - Penyesuaian layout untuk berbagai screen size
   - Testing di multiple devices dan browsers

3. **Performance Optimization**
   - Balancing antara visual appeal dan loading speed
   - Image optimization untuk berbagai format

**Rekomendasi Pengembangan Selanjutnya:**

1. **Fitur Advanced**
   - Live chat customer service
   - AR try-on untuk makeup products
   - Personalized product recommendations

2. **Marketing Integration**
   - Email marketing automation
   - Social media auto-posting
   - Affiliate program system

3. **Analytics dan Reporting**
   - Google Analytics integration
   - Sales reporting dashboard
   - Customer behavior tracking

Website ROSE BEAUTY SHOP yang telah dibuat memberikan fondasi yang kuat untuk bisnis online kosmetik dengan design yang menarik, functionality yang lengkap, dan user experience yang optimal. Dengan maintenance dan pengembangan berkelanjutan, website ini dapat menjadi platform yang efektif untuk meningkatkan brand awareness dan penjualan produk kosmetik.

---

## 4. DAFTAR PUSTAKA

1. WordPress.org. (2025). *WordPress Documentation*. https://wordpress.org/documentation/

2. WooCommerce Documentation. (2025). *Building E-commerce Sites with WooCommerce*. https://docs.woocommerce.com/

3. Mozilla Developer Network. (2025). *CSS Grid Layout*. https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_Grid_Layout

4. Google Developers. (2025). *Web Performance Best Practices*. https://developers.google.com/web/fundamentals/performance

5. Nielsen, J. (2025). *Usability Engineering*. Academic Press.

6. Krug, S. (2025). *Don't Make Me Think: A Common Sense Approach to Web Usability*. New Riders.

7. Marcotte, E. (2025). *Responsive Web Design*. A Book Apart.

8. Caldwell, B., Cooper, M., Reid, L. G., & Vanderheiden, G. (2025). *Web Content Accessibility Guidelines (WCAG) 2.1*. W3C.

9. Google. (2025). *Search Engine Optimization (SEO) Starter Guide*. https://developers.google.com/search/docs/beginner/seo-starter-guide

10. Elementor. (2025). *Elementor Documentation*. https://docs.elementor.com/

---

**Lampiran:**

A. Screenshot website ROSE BEAUTY SHOP
B. Source code tema custom
C. Plugin list dan konfigurasi
D. Testing report cross-browser dan device
E. Performance analysis report
