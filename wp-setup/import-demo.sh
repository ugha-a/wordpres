#!/bin/bash

# IndoBlue WordPress Demo Content Import Script
# Script untuk mengimpor konten demo dan data contoh

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}========================================${NC}"
echo -e "${BLUE}   IndoBlue Demo Content Import${NC}"
echo -e "${BLUE}========================================${NC}"
echo ""

# Function to print status messages
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Check if WordPress is running
check_wordpress() {
    print_status "Memeriksa status WordPress..."
    
    if ! docker-compose ps | grep wordpress | grep -q "Up"; then
        print_error "Container WordPress tidak berjalan. Jalankan './wp-setup/setup.sh' terlebih dahulu."
        exit 1
    fi
    
    print_status "WordPress berjalan ✓"
}

# Create service categories
create_service_categories() {
    print_status "Membuat kategori layanan..."
    
    # Web Development
    docker-compose exec wp-cli wp term create service-category "Pengembangan Web" \
        --slug=web-development \
        --description="Layanan pembuatan website profesional dengan teknologi terkini" \
        --allow-root
    
    # Mobile Development
    docker-compose exec wp-cli wp term create service-category "Pengembangan Mobile" \
        --slug=mobile-development \
        --description="Pembuatan aplikasi mobile untuk Android dan iOS" \
        --allow-root
    
    # Digital Marketing
    docker-compose exec wp-cli wp term create service-category "Digital Marketing" \
        --slug=digital-marketing \
        --description="Strategi pemasaran digital untuk meningkatkan visibilitas online" \
        --allow-root
    
    # Business Consulting
    docker-compose exec wp-cli wp term create service-category "Konsultasi Bisnis" \
        --slug=business-consulting \
        --description="Konsultasi strategis untuk mengoptimalkan bisnis Anda" \
        --allow-root
    
    # Cloud Services
    docker-compose exec wp-cli wp term create service-category "Layanan Cloud" \
        --slug=cloud-services \
        --description="Solusi cloud computing yang aman dan skalabel" \
        --allow-root
    
    print_status "Kategori layanan berhasil dibuat ✓"
}

# Create demo services
create_demo_services() {
    print_status "Membuat layanan demo..."
    
    # Service 1: Website Development
    SERVICE_ID=$(docker-compose exec wp-cli wp post create \
        --post_type=services \
        --post_title="Pembuatan Website Profesional" \
        --post_content="<p>Kami menyediakan layanan pembuatan website profesional yang responsif dan modern. Setiap website yang kami buat mengintegrasikan elemen budaya Indonesia dengan teknologi terkini.</p>

<h3>Yang Anda Dapatkan:</h3>
<ul>
<li>Desain responsif yang cantik dan fungsional</li>
<li>Optimasi SEO untuk mesin pencari</li>
<li>Integrasi dengan sistem pembayaran lokal</li>
<li>Dashboard admin yang mudah digunakan</li>
<li>Maintenance dan support 6 bulan</li>
</ul>

<h3>Teknologi yang Digunakan:</h3>
<p>WordPress, React, TailwindCSS, PHP 8.1, MySQL</p>" \
        --post_status=publish \
        --porcelain \
        --allow-root)
    
    # Add metadata for service 1
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_price "Rp 15,000,000" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_duration "4-6 minggu" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_icon "fas fa-globe" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_features "Desain Responsif
SEO Optimized
Payment Gateway
Admin Dashboard
6 Bulan Support
Hosting Gratis 1 Tahun" --allow-root
    
    # Assign to category
    docker-compose exec wp-cli wp post term set $SERVICE_ID service-category web-development --allow-root
    
    # Service 2: Mobile App Development
    SERVICE_ID=$(docker-compose exec wp-cli wp post create \
        --post_type=services \
        --post_title="Aplikasi Mobile Native" \
        --post_content="<p>Kembangkan aplikasi mobile yang powerful untuk business Anda. Kami mengkhususkan diri dalam pembuatan aplikasi yang user-friendly dengan performa tinggi.</p>

<h3>Platform yang Didukung:</h3>
<ul>
<li>Android (Kotlin/Java)</li>
<li>iOS (Swift)</li>
<li>React Native (Cross-platform)</li>
<li>Flutter (Cross-platform)</li>
</ul>

<h3>Fitur Unggulan:</h3>
<ul>
<li>Push notifications</li>
<li>Offline capability</li>
<li>Real-time updates</li>
<li>Analytics integration</li>
</ul>" \
        --post_status=publish \
        --porcelain \
        --allow-root)
    
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_price "Rp 25,000,000" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_duration "8-12 minggu" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_icon "fas fa-mobile-alt" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_features "Android & iOS
Push Notifications
Offline Mode
Real-time Sync
Analytics
App Store Submit" --allow-root
    docker-compose exec wp-cli wp post term set $SERVICE_ID service-category mobile-development --allow-root
    
    # Service 3: Digital Marketing
    SERVICE_ID=$(docker-compose exec wp-cli wp post create \
        --post_type=services \
        --post_title="Strategi Digital Marketing" \
        --post_content="<p>Tingkatkan visibilitas online business Anda dengan strategi digital marketing yang tepat sasaran. Kami mengombinasikan pendekatan data-driven dengan kreativitas lokal Indonesia.</p>

<h3>Layanan Meliputi:</h3>
<ul>
<li>Social Media Management</li>
<li>Google Ads & Facebook Ads</li>
<li>Content Marketing</li>
<li>Email Marketing</li>
<li>SEO & SEM</li>
<li>Analytics & Reporting</li>
</ul>

<h3>Keunggulan Kami:</h3>
<p>Tim yang memahami pasar Indonesia, strategi yang disesuaikan dengan budaya lokal, dan hasil yang terukur.</p>" \
        --post_status=publish \
        --porcelain \
        --allow-root)
    
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_price "Rp 8,000,000" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_duration "1-3 bulan" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_icon "fas fa-chart-line" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_features "Social Media Management
Google & Facebook Ads
SEO Optimization
Content Creation
Monthly Reporting
24/7 Monitoring" --allow-root
    docker-compose exec wp-cli wp post term set $SERVICE_ID service-category digital-marketing --allow-root
    
    # Service 4: Business Consulting
    SERVICE_ID=$(docker-compose exec wp-cli wp post create \
        --post_type=services \
        --post_title="Konsultasi Transformasi Digital" \
        --post_content="<p>Akselerasi transformasi digital perusahaan Anda dengan konsultasi strategis dari para ahli. Kami membantu mengidentifikasi peluang digitalisasi yang sesuai dengan karakteristik bisnis Indonesia.</p>

<h3>Area Konsultasi:</h3>
<ul>
<li>Digital Strategy Planning</li>
<li>Technology Assessment</li>
<li>Process Automation</li>
<li>Change Management</li>
<li>Digital Culture Development</li>
</ul>

<h3>Metodologi:</h3>
<p>Pendekatan holistik yang mempertimbangkan aspek teknologi, people, dan process dengan memahami konteks bisnis Indonesia.</p>" \
        --post_status=publish \
        --porcelain \
        --allow-root)
    
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_price "Rp 12,000,000" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_duration "2-4 bulan" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_icon "fas fa-users" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_features "Digital Strategy
Technology Assessment
Process Analysis
Change Management
Training & Workshop
Implementation Support" --allow-root
    docker-compose exec wp-cli wp post term set $SERVICE_ID service-category business-consulting --allow-root
    
    # Service 5: Cloud Infrastructure
    SERVICE_ID=$(docker-compose exec wp-cli wp post create \
        --post_type=services \
        --post_title="Infrastruktur Cloud Enterprise" \
        --post_content="<p>Bangun infrastruktur cloud yang robust dan aman untuk mendukung operasional bisnis Anda. Kami menyediakan solusi cloud yang optimized untuk perusahaan Indonesia.</p>

<h3>Layanan Cloud:</h3>
<ul>
<li>Cloud Architecture Design</li>
<li>Migration Planning & Execution</li>
<li>Security Implementation</li>
<li>Monitoring & Maintenance</li>
<li>Disaster Recovery</li>
<li>Cost Optimization</li>
</ul>

<h3>Platform yang Didukung:</h3>
<p>AWS, Google Cloud Platform, Microsoft Azure, dan cloud provider lokal Indonesia.</p>" \
        --post_status=publish \
        --porcelain \
        --allow-root)
    
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_price "Rp 20,000,000" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_duration "6-8 minggu" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_icon "fas fa-cloud" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_features "Cloud Architecture
Migration Services
Security Setup
24/7 Monitoring
Backup & Recovery
Cost Optimization" --allow-root
    docker-compose exec wp-cli wp post term set $SERVICE_ID service-category cloud-services --allow-root
    
    # Service 6: E-commerce Solution
    SERVICE_ID=$(docker-compose exec wp-cli wp post create \
        --post_type=services \
        --post_title="Solusi E-commerce Terintegrasi" \
        --post_content="<p>Wujudkan toko online yang powerful dengan integrasi payment gateway lokal dan fitur-fitur yang disesuaikan dengan perilaku konsumen Indonesia.</p>

<h3>Fitur E-commerce:</h3>
<ul>
<li>Multi-vendor marketplace</li>
<li>Payment gateway Indonesia (Midtrans, DOKU, dll)</li>
<li>Integrasi ekspedisi lokal</li>
<li>Live chat customer service</li>
<li>Inventory management</li>
<li>Analytics & reporting</li>
</ul>

<h3>Keunggulan:</h3>
<p>Platform yang user-friendly, aman, dan optimized untuk pasar Indonesia dengan dukungan multi-bahasa dan multi-mata uang.</p>" \
        --post_status=publish \
        --porcelain \
        --allow-root)
    
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_price "Rp 18,000,000" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_duration "6-10 minggu" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_icon "fas fa-shopping-cart" --allow-root
    docker-compose exec wp-cli wp post meta set $SERVICE_ID service_features "Multi-vendor Support
Payment Gateway Lokal
Shipping Integration
Live Chat
Inventory Management
Mobile Optimized" --allow-root
    docker-compose exec wp-cli wp post term set $SERVICE_ID service-category web-development --allow-root
    
    print_status "Layanan demo berhasil dibuat ✓"
}

# Create sample blog posts
create_blog_posts() {
    print_status "Membuat artikel blog contoh..."
    
    # Blog post 1
    docker-compose exec wp-cli wp post create \
        --post_title="Tren Teknologi 2024: Peluang Digital untuk Bisnis Indonesia" \
        --post_content="<p>Tahun 2024 membawa berbagai peluang teknologi baru yang dapat dimanfaatkan oleh pelaku bisnis Indonesia. Dari artificial intelligence hingga blockchain, mari kita jelajahi tren yang akan membentuk landscape digital Indonesia.</p>

<h2>Artificial Intelligence di Indonesia</h2>
<p>AI semakin terjangkau dan dapat diimplementasikan oleh UKM. Peluang besar tersedia di sektor e-commerce, finansial, dan layanan kesehatan.</p>

<h2>Blockchain untuk Transparansi</h2>
<p>Teknologi blockchain mulai diadopsi untuk meningkatkan transparansi dalam supply chain dan sistem pembayaran digital.</p>

<h2>Internet of Things (IoT)</h2>
<p>IoT membuka peluang untuk smart cities dan industri 4.0 di Indonesia, terutama di sektor manufaktur dan pertanian.</p>" \
        --post_status=publish \
        --post_category=1 \
        --allow-root
    
    # Blog post 2
    docker-compose exec wp-cli wp post create \
        --post_title="Mengapa Transformasi Digital Penting untuk UMKM Indonesia?" \
        --post_content="<p>Transformasi digital bukan lagi pilihan, tetapi keharusan bagi UMKM Indonesia untuk tetap kompetitif di era digital. Artikel ini membahas langkah-langkah praktis untuk memulai digitalisasi bisnis.</p>

<h2>Manfaat Transformasi Digital</h2>
<ul>
<li>Jangkauan pasar yang lebih luas</li>
<li>Efisiensi operasional</li>
<li>Data-driven decision making</li>
<li>Pengalaman pelanggan yang lebih baik</li>
</ul>

<h2>Langkah Awal Digitalisasi</h2>
<p>Mulai dengan website profesional, presence di media sosial, dan sistem pembayaran digital. Tingkatkan secara bertahap dengan analytics dan automation.</p>

<h2>Tantangan dan Solusi</h2>
<p>Keterbatasan SDM dan budget dapat diatasi dengan partnership strategis dan pemanfaatan teknologi cloud yang cost-effective.</p>" \
        --post_status=publish \
        --post_category=1 \
        --allow-root
    
    print_status "Artikel blog berhasil dibuat ✓"
}

# Configure plugin settings
configure_plugin_settings() {
    print_status "Mengkonfigurasi pengaturan plugin..."
    
    # IB Business plugin settings
    docker-compose exec wp-cli wp option update ib_business_services_per_page 6 --allow-root
    docker-compose exec wp-cli wp option update ib_business_show_service_excerpt true --allow-root
    docker-compose exec wp-cli wp option update ib_business_enable_service_icons true --allow-root
    docker-compose exec wp-cli wp option update ib_business_contact_email "info@indoblue.co.id" --allow-root
    docker-compose exec wp-cli wp option update ib_business_contact_phone "+62 21 2950 1234" --allow-root
    docker-compose exec wp-cli wp option update ib_business_business_address "Jl. Sudirman Kav. 25
Jakarta Selatan 12920
Indonesia" --allow-root
    
    print_status "Pengaturan plugin berhasil dikonfigurasi ✓"
}

# Update homepage
update_homepage() {
    print_status "Mengupdate halaman depan..."
    
    # Create front page content
    FRONT_PAGE_CONTENT="<div class=\"hero-section\" style=\"background: linear-gradient(135deg, #0A53B3, #1976D2); color: white; padding: 4rem 2rem; text-align: center; margin-bottom: 3rem;\">
    <h1 style=\"color: white; font-size: 3rem; margin-bottom: 1rem;\">Selamat Datang di IndoBlue</h1>
    <p style=\"font-size: 1.25rem; margin-bottom: 2rem;\">Platform Bisnis Digital Indonesia dengan Sentuhan Budaya Nusantara</p>
    <a href=\"/layanan\" style=\"background: #E4A11B; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; font-weight: 600;\">Jelajahi Layanan Kami</a>
</div>

<h2>Layanan Unggulan Kami</h2>
<p>Kami menyediakan solusi teknologi terdepan yang disesuaikan dengan kebutuhan bisnis Indonesia.</p>

[ib_services cols=3 limit=3]

<div style=\"text-align: center; margin: 3rem 0;\">
    <a href=\"/layanan\" style=\"background: #0A53B3; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px;\">Lihat Semua Layanan</a>
</div>

<h2>Mengapa Memilih IndoBlue?</h2>
<div style=\"display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; margin: 2rem 0;\">
    <div style=\"text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px;\">
        <i class=\"fas fa-heart\" style=\"font-size: 3rem; color: #E4A11B; margin-bottom: 1rem;\"></i>
        <h3>Budaya Indonesia</h3>
        <p>Setiap solusi kami mengintegrasikan nilai-nilai dan estetika budaya Indonesia.</p>
    </div>
    <div style=\"text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px;\">
        <i class=\"fas fa-rocket\" style=\"font-size: 3rem; color: #0A53B3; margin-bottom: 1rem;\"></i>
        <h3>Teknologi Terdepan</h3>
        <p>Menggunakan teknologi modern dan best practices dalam setiap proyek.</p>
    </div>
    <div style=\"text-align: center; padding: 2rem; background: #f8f9fa; border-radius: 8px;\">
        <i class=\"fas fa-users\" style=\"font-size: 3rem; color: #1976D2; margin-bottom: 1rem;\"></i>
        <h3>Tim Berpengalaman</h3>
        <p>Didukung oleh profesional berpengalaman yang memahami pasar Indonesia.</p>
    </div>
</div>

<h2>Hubungi Kami</h2>
[ib_contact style=inline]"
    
    # Update front page
    docker-compose exec wp-cli wp post update 1 \
        --post_content="$FRONT_PAGE_CONTENT" \
        --allow-root
    
    # Set static front page
    docker-compose exec wp-cli wp option update show_on_front page --allow-root
    docker-compose exec wp-cli wp option update page_on_front 1 --allow-root
    
    print_status "Halaman depan berhasil diupdate ✓"
}

# Main import function
main() {
    echo -e "${GREEN}Memulai import demo content...${NC}"
    echo ""
    
    check_wordpress
    create_service_categories
    create_demo_services
    create_blog_posts
    configure_plugin_settings
    update_homepage
    
    echo ""
    echo -e "${GREEN}========================================${NC}"
    echo -e "${GREEN}    Demo Content Berhasil Diimpor!${NC}"
    echo -e "${GREEN}========================================${NC}"
    echo ""
    echo -e "${BLUE}Konten yang Ditambahkan:${NC}"
    echo -e "📂 5 Kategori Layanan"
    echo -e "⚙️  6 Layanan Demo"
    echo -e "📝 2 Artikel Blog"
    echo -e "🏠 Homepage dengan Konten Menarik"
    echo -e "⚙️  Konfigurasi Plugin"
    echo ""
    echo -e "${GREEN}Kunjungi http://localhost:8080 untuk melihat hasilnya! 🎉${NC}"
}

# Run main function
main "$@"
