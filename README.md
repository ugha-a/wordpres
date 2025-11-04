# IndoBlue WordPress Project

![IndoBlue Logo](https://via.placeholder.com/300x120/0A53B3/ffffff?text=IndoBlue)

**Platform Bisnis Digital Indonesia dengan Sentuhan Budaya Nusantara**

IndoBlue adalah proyek WordPress lengkap yang menggabungkan teknologi web modern dengan elemen desain dan budaya Indonesia. Proyek ini dikembangkan sebagai solusi bisnis digital yang memahami karakteristik unik pasar Indonesia.

## 🌟 Fitur Unggulan

### 🎨 Tema IndoBlue

- **Desain Responsif** - Tampil sempurna di semua perangkat
- **Warna Khas Indonesia** - Palet warna biru (#0A53B3) dengan aksen emas (#E4A11B)
- **Motif Tradisional** - Integrasi elemen batik dan tenun dalam desain
- **Typography Modern** - Kombinasi font Poppins dan Roboto
- **Customizer Lengkap** - Pengaturan tema melalui WordPress Customizer

### ⚙️ Plugin IB Business

- **Custom Post Type**: Layanan bisnis dengan meta fields lengkap
- **Taxonomies**: Kategori layanan untuk organisasi konten
- **Shortcodes**: `[ib_services]` dan `[ib_contact]` untuk konten dinamis
- **Widgets**: Widget layanan dan kontak untuk sidebar
- **REST API**: Endpoint API untuk integrasi external
- **Admin Interface**: Dashboard admin dengan statistik dan pengaturan

### 🚀 Teknologi Modern

- **Docker Environment** - Pengembangan dengan Docker Compose
- **Build Tools** - Vite + TailwindCSS untuk frontend modern
- **PHP 8.1+** - Menggunakan PHP versi terbaru
- **MySQL 8.0** - Database performance tinggi
- **WP-CLI** - Command line tools untuk WordPress

## 📋 Persyaratan Sistem

### Software yang Diperlukan

- **Docker Desktop** (terbaru)
- **Docker Compose** (v2.0+)
- **Node.js** (v18+)
- **NPM** (v8+)
- **Git** (untuk version control)

### Persyaratan Minimum

- **RAM**: 4GB minimum, 8GB recommended
- **Storage**: 5GB ruang kosong
- **OS**: macOS, Windows, atau Linux
- **Browser**: Chrome, Firefox, Safari, atau Edge (versi terbaru)

## 🚀 Instalasi Cepat

### 1. Clone Repository

```bash
git clone https://github.com/yourusername/indoblue-wordpress.git
cd indoblue-wordpress
```

### 2. Jalankan Setup Otomatis

```bash
./wp-setup/setup.sh
```

Script ini akan:

- ✅ Memeriksa dependensi yang diperlukan
- ✅ Membangun dan menjalankan container Docker
- ✅ Menginstall WordPress dengan WP-CLI
- ✅ Mengaktifkan tema dan plugin
- ✅ Mengkonfigurasi pengaturan dasar
- ✅ Membuat halaman dan menu navigation
- ✅ Setup environment pengembangan

### 3. Import Demo Content (Opsional)

```bash
./wp-setup/import-demo.sh
```

Script ini akan menambahkan:

- 📂 5 Kategori layanan
- ⚙️ 6 Layanan demo lengkap
- 📝 2 Artikel blog contoh
- 🏠 Homepage dengan konten menarik

## 🌐 Informasi Akses

Setelah instalasi berhasil:

| Service             | URL                            | Credentials           |
| ------------------- | ------------------------------ | --------------------- |
| **Website**         | http://localhost:8080          | -                     |
| **WordPress Admin** | http://localhost:8080/wp-admin | admin / admin123      |
| **phpMyAdmin**      | http://localhost:8081          | wordpress / wordpress |
| **MySQL Database**  | localhost:3306                 | wordpress / wordpress |

## 🛠️ Development Workflow

### Frontend Development

```bash
# Install dependencies
npm install

# Development mode (watch mode)
npm run dev

# Build for production
npm run build

# Lint CSS/JS
npm run lint
```

### Docker Management

```bash
# Start services
docker-compose up -d

# Stop services
docker-compose down

# View logs
docker-compose logs

# Rebuild containers
docker-compose up -d --build
```

### WordPress CLI

```bash
# Access WP-CLI
docker-compose exec wp-cli wp --help

# Install plugins
docker-compose exec wp-cli wp plugin install plugin-name --activate --allow-root

# Update WordPress
docker-compose exec wp-cli wp core update --allow-root
```

## 📁 Struktur Proyek

```
indoblue-wordpress/
├── docker-compose.yml              # Docker services configuration
├── package.json                    # Node.js dependencies
├── vite.config.js                  # Vite build configuration
├── tailwind.config.js              # TailwindCSS configuration
├── wp-setup/                       # Setup scripts
│   ├── setup.sh                    # Main setup script
│   └── import-demo.sh              # Demo content import
├── wp-content/
│   ├── themes/indo-blue/           # Custom IndoBlue theme
│   │   ├── style.css               # Main stylesheet
│   │   ├── functions.php           # Theme functions
│   │   ├── inc/                    # Theme includes
│   │   ├── assets/                 # Theme assets
│   │   └── *.php                   # Template files
│   └── plugins/ib-business-plugin/ # Custom business plugin
│       ├── ib-business.php         # Main plugin file
│       ├── inc/                    # Plugin includes
│       └── assets/                 # Plugin assets
└── src/                            # Source files for build
    ├── css/                        # Source CSS
    └── js/                         # Source JavaScript
```

## 🎨 Panduan Tema

### Color Palette

```css
/* Primary Colors */
--primary: #0A53B3    /* Indonesia Blue */
--secondary: #1976D2  /* Sky Blue */
--accent: #E4A11B     /* Indonesian Gold */

/* Neutral Colors */
--dark: #1a365d       /* Dark Blue */
--gray: #718096       /* Medium Gray */
--light: #f7fafc      /* Light Gray */
--white: #ffffff      /* Pure White */
```

### Typography

- **Headers**: Poppins (Google Fonts)
- **Body**: Roboto (Google Fonts)
- **Code**: 'Courier New', monospace

### Customizer Options

1. **Site Identity** - Logo, title, tagline
2. **Colors** - Primary, secondary, accent colors
3. **Header/Footer** - Layout options
4. **Homepage** - Hero section, featured content
5. **Social Links** - Facebook, Instagram, Twitter, LinkedIn

## ⚙️ Panduan Plugin IB Business

### Custom Post Type: Services

Fields yang tersedia:

- **Title** - Nama layanan
- **Content** - Deskripsi detail layanan
- **Featured Image** - Gambar utama layanan
- **Price** - Harga layanan (format: Rp 1,000,000)
- **Duration** - Estimasi waktu pengerjaan
- **Icon** - Font Awesome icon class
- **Features** - Daftar fitur (satu per baris)

### Shortcodes

#### [ib_services]

Menampilkan grid layanan dengan berbagai opsi:

```php
[ib_services cols="3" limit="6" order="DESC" category="web-development" show_excerpt="true" show_price="true"]
```

**Attributes:**

- `cols` - Jumlah kolom (1-4, default: 3)
- `limit` - Jumlah layanan (default: 6)
- `order` - Urutan (ASC/DESC, default: DESC)
- `category` - Filter berdasarkan kategori
- `show_excerpt` - Tampilkan excerpt (true/false)
- `show_price` - Tampilkan harga (true/false)

#### [ib_contact]

Menampilkan informasi kontak:

```php
[ib_contact show_email="true" show_phone="true" show_address="true" style="cards"]
```

**Attributes:**

- `show_email` - Tampilkan email (true/false)
- `show_phone` - Tampilkan telepon (true/false)
- `show_address` - Tampilkan alamat (true/false)
- `style` - Style tampilan (default/inline/cards)

### REST API Endpoints

Base URL: `http://localhost:8080/wp-json/ib/v1/`

#### GET /services

Mengambil daftar layanan:

```bash
curl "http://localhost:8080/wp-json/ib/v1/services?per_page=10&page=1"
```

#### GET /services/{id}

Mengambil detail layanan:

```bash
curl "http://localhost:8080/wp-json/ib/v1/services/123"
```

#### GET /service-categories

Mengambil kategori layanan:

```bash
curl "http://localhost:8080/wp-json/ib/v1/service-categories"
```

#### POST /contact

Submit form kontak:

```bash
curl -X POST "http://localhost:8080/wp-json/ib/v1/contact" \
  -H "Content-Type: application/json" \
  -H "X-WP-Nonce: YOUR_NONCE" \
  -d '{"name":"John Doe","email":"john@example.com","message":"Hello"}'
```

## 🔧 Kustomisasi

### Menambah Template Page Baru

1. Buat file `page-slug.php` di `/wp-content/themes/indo-blue/`
2. Gunakan struktur template WordPress standard
3. Integrate dengan design system yang ada

### Menambah Custom Field Baru

1. Edit `/wp-content/plugins/ib-business-plugin/inc/post-types.php`
2. Tambahkan meta box di function `ib_business_add_meta_boxes()`
3. Handle save di function `ib_business_save_meta_boxes()`

### Styling Kustom

1. Edit file di `/src/css/` untuk development
2. Jalankan `npm run build` untuk compile
3. File hasil build akan ada di `/wp-content/themes/indo-blue/assets/`

## 🐛 Troubleshooting

### Docker Issues

```bash
# Reset containers
docker-compose down -v
docker-compose up -d --build

# Check logs
docker-compose logs wordpress
docker-compose logs mysql
```

### Permission Issues

```bash
# Fix WordPress permissions
docker-compose exec wordpress chown -R www-data:www-data /var/www/html
```

### Database Connection Error

1. Pastikan MySQL container berjalan: `docker-compose ps`
2. Check credentials di `wp-config.php`
3. Reset database: `docker-compose down -v && docker-compose up -d`

### Build Issues

```bash
# Clear node modules and reinstall
rm -rf node_modules package-lock.json
npm install

# Clear build cache
rm -rf wp-content/themes/indo-blue/assets/dist/
npm run build
```

## 📚 Resources & Documentation

### WordPress

- [WordPress Developer Handbook](https://developer.wordpress.org/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [WP-CLI Documentation](https://wp-cli.org/)

### Frontend Tools

- [TailwindCSS Documentation](https://tailwindcss.com/docs)
- [Vite Documentation](https://vitejs.dev/)
- [Font Awesome Icons](https://fontawesome.com/icons)

### Indonesian Resources

- [Indonesia Web Design Inspiration](https://www.indonesia.design/)
- [Typography Indonesia](https://tipografi.nusantara.design/)
- [Color Psychology Indonesia](https://www.designspiration.com/search/saves/?q=indonesian%20colors)

## 🤝 Contributing

### Development Guidelines

1. Follow WordPress Coding Standards
2. Use semantic versioning
3. Write descriptive commit messages
4. Test on multiple devices/browsers
5. Document new features

### Pull Request Process

1. Fork repository
2. Create feature branch: `git checkout -b feature/amazing-feature`
3. Commit changes: `git commit -m 'Add amazing feature'`
4. Push to branch: `git push origin feature/amazing-feature`
5. Open Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support & Contact

### Technical Support

- **Email**: support@indoblue.co.id
- **Documentation**: [Wiki](https://github.com/yourusername/indoblue-wordpress/wiki)
- **Issues**: [GitHub Issues](https://github.com/yourusername/indoblue-wordpress/issues)

### Business Inquiries

- **Website**: https://indoblue.co.id
- **Email**: hello@indoblue.co.id
- **Phone**: +62 21 2950 1234

---

<div align="center">

**Dibuat dengan ❤️ untuk Indonesia**

_Menggabungkan teknologi modern dengan kearifan lokal Nusantara_

[Website](https://indoblue.co.id) • [Documentation](https://github.com/yourusername/indoblue-wordpress/wiki) • [Issues](https://github.com/yourusername/indoblue-wordpress/issues)

</div>
