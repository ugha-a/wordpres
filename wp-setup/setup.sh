#!/bin/bash

# IndoBlue WordPress Project Setup Script
# Script untuk instalasi otomatis proyek WordPress dengan tema dan plugin custom

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Project configuration
PROJECT_NAME="IndoBlue WordPress"
DOCKER_COMPOSE_FILE="docker-compose.yml"
WP_VERSION="latest"
PHP_VERSION="8.1"
MYSQL_VERSION="8.0"

echo -e "${BLUE}========================================${NC}"
echo -e "${BLUE}   $PROJECT_NAME Setup Script${NC}"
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

# Check if required tools are installed
check_dependencies() {
    print_status "Memeriksa dependensi yang diperlukan..."
    
    if ! command -v docker &> /dev/null; then
        print_error "Docker tidak ditemukan. Silakan install Docker terlebih dahulu."
        echo "Download: https://www.docker.com/products/docker-desktop"
        exit 1
    fi
    
    if ! command -v docker-compose &> /dev/null; then
        print_error "Docker Compose tidak ditemukan. Silakan install Docker Compose terlebih dahulu."
        exit 1
    fi
    
    if ! command -v node &> /dev/null; then
        print_error "Node.js tidak ditemukan. Silakan install Node.js terlebih dahulu."
        echo "Download: https://nodejs.org/"
        exit 1
    fi
    
    print_status "Semua dependensi tersedia ✓"
}

# Check if project is already running
check_existing_containers() {
    if docker-compose ps | grep -q "Up"; then
        print_warning "Container WordPress sudah berjalan."
        read -p "Apakah Anda ingin menghentikan dan memulai ulang? (y/n): " -n 1 -r
        echo
        if [[ $REPLY =~ ^[Yy]$ ]]; then
            print_status "Menghentikan container yang ada..."
            docker-compose down
        else
            print_status "Melanjutkan dengan container yang ada..."
            return
        fi
    fi
}

# Build and start containers
start_containers() {
    print_status "Membangun dan memulai container Docker..."
    
    # Pull latest images
    docker-compose pull
    
    # Build and start containers
    docker-compose up -d --build
    
    print_status "Menunggu database siap..."
    sleep 30
    
    # Check if containers are running
    if ! docker-compose ps | grep -q "Up"; then
        print_error "Gagal memulai container. Periksa log dengan: docker-compose logs"
        exit 1
    fi
    
    print_status "Container berhasil dimulai ✓"
}

# Install WordPress using WP-CLI
install_wordpress() {
    print_status "Menginstall WordPress..."
    
    # Wait for WordPress to be ready
    print_status "Menunggu WordPress siap..."
    sleep 10
    
    # Download WordPress core
    docker-compose exec wp-cli wp core download --allow-root
    
    # Create wp-config.php
    docker-compose exec wp-cli wp config create \
        --dbname=wordpress \
        --dbuser=wordpress \
        --dbpass=wordpress \
        --dbhost=mysql \
        --allow-root
    
    # Install WordPress
    docker-compose exec wp-cli wp core install \
        --url=http://localhost:8080 \
        --title="$PROJECT_NAME" \
        --admin_user=admin \
        --admin_password=admin123 \
        --admin_email=admin@indoblue.local \
        --allow-root
    
    print_status "WordPress berhasil diinstall ✓"
    print_status "URL: http://localhost:8080"
    print_status "Admin: http://localhost:8080/wp-admin"
    print_status "Username: admin"
    print_status "Password: admin123"
}

# Setup theme and plugins
setup_theme_and_plugins() {
    print_status "Mengaktifkan tema dan plugin..."
    
    # Activate IndoBlue theme
    docker-compose exec wp-cli wp theme activate indo-blue --allow-root
    
    # Activate IB Business plugin
    docker-compose exec wp-cli wp plugin activate ib-business-plugin --allow-root
    
    # Install recommended plugins
    docker-compose exec wp-cli wp plugin install contact-form-7 --activate --allow-root
    docker-compose exec wp-cli wp plugin install wordpress-seo --activate --allow-root
    docker-compose exec wp-cli wp plugin install w3-total-cache --activate --allow-root
    
    print_status "Tema dan plugin berhasil diaktifkan ✓"
}

# Setup frontend build tools
setup_frontend() {
    print_status "Menginstall dependensi frontend..."
    
    # Install npm packages
    npm install
    
    # Build assets
    npm run build
    
    print_status "Frontend build selesai ✓"
}

# Configure WordPress settings
configure_wordpress() {
    print_status "Mengkonfigurasi pengaturan WordPress..."
    
    # Set permalink structure
    docker-compose exec wp-cli wp rewrite structure '/%postname%/' --allow-root
    
    # Update site options
    docker-compose exec wp-cli wp option update blogdescription "Platform Bisnis Digital Indonesia dengan Sentuhan Budaya Nusantara" --allow-root
    docker-compose exec wp-cli wp option update start_of_week 1 --allow-root
    docker-compose exec wp-cli wp option update timezone_string "Asia/Jakarta" --allow-root
    docker-compose exec wp-cli wp option update date_format "d F Y" --allow-root
    docker-compose exec wp-cli wp option update time_format "H:i" --allow-root
    
    # Create navigation menus
    docker-compose exec wp-cli wp menu create "Primary Menu" --allow-root
    docker-compose exec wp-cli wp menu location assign primary-menu primary --allow-root
    
    # Set theme customizer options
    docker-compose exec wp-cli wp option update indo_blue_primary_color "#0A53B3" --allow-root
    docker-compose exec wp-cli wp option update indo_blue_accent_color "#E4A11B" --allow-root
    
    print_status "Konfigurasi WordPress selesai ✓"
}

# Create basic pages
create_pages() {
    print_status "Membuat halaman dasar..."
    
    # Create pages
    docker-compose exec wp-cli wp post create \
        --post_type=page \
        --post_title="Tentang Kami" \
        --post_content="<h2>Tentang IndoBlue</h2><p>IndoBlue adalah platform bisnis digital yang menggabungkan teknologi modern dengan kearifan budaya Indonesia. Kami menyediakan solusi teknologi yang dapat diandalkan dengan sentuhan budaya Nusantara.</p>" \
        --post_status=publish \
        --allow-root
    
    docker-compose exec wp-cli wp post create \
        --post_type=page \
        --post_title="Layanan" \
        --post_content="[ib_services cols=3 limit=6]" \
        --post_status=publish \
        --allow-root
    
    docker-compose exec wp-cli wp post create \
        --post_type=page \
        --post_title="Kontak" \
        --post_content="<h2>Hubungi Kami</h2>[ib_contact style=cards]<p>Atau gunakan form kontak di bawah ini:</p>[contact-form-7 id=1 title=\"Contact form 1\"]" \
        --post_status=publish \
        --allow-root
    
    # Add pages to menu
    docker-compose exec wp-cli wp menu item add-post primary-menu 2 --allow-root
    docker-compose exec wp-cli wp menu item add-post primary-menu 3 --allow-root
    docker-compose exec wp-cli wp menu item add-post primary-menu 4 --allow-root
    
    print_status "Halaman dasar berhasil dibuat ✓"
}

# Set up development environment
setup_development() {
    print_status "Mengatur environment pengembangan..."
    
    # Enable debug mode
    docker-compose exec wp-cli wp config set WP_DEBUG true --allow-root
    docker-compose exec wp-cli wp config set WP_DEBUG_LOG true --allow-root
    docker-compose exec wp-cli wp config set WP_DEBUG_DISPLAY false --allow-root
    
    # Install development plugins
    docker-compose exec wp-cli wp plugin install query-monitor --activate --allow-root
    docker-compose exec wp-cli wp plugin install debug-bar --activate --allow-root
    
    print_status "Environment pengembangan siap ✓"
}

# Main setup function
main() {
    echo -e "${GREEN}Memulai setup proyek $PROJECT_NAME...${NC}"
    echo ""
    
    # Check if we're in the right directory
    if [ ! -f "$DOCKER_COMPOSE_FILE" ]; then
        print_error "File docker-compose.yml tidak ditemukan. Pastikan Anda berada di direktori yang benar."
        exit 1
    fi
    
    # Run setup steps
    check_dependencies
    check_existing_containers
    start_containers
    install_wordpress
    setup_theme_and_plugins
    setup_frontend
    configure_wordpress
    create_pages
    setup_development
    
    echo ""
    echo -e "${GREEN}========================================${NC}"
    echo -e "${GREEN}       Setup Berhasil Diselesaikan!${NC}"
    echo -e "${GREEN}========================================${NC}"
    echo ""
    echo -e "${BLUE}Informasi Akses:${NC}"
    echo -e "🌐 Website: ${YELLOW}http://localhost:8080${NC}"
    echo -e "⚙️  Admin Panel: ${YELLOW}http://localhost:8080/wp-admin${NC}"
    echo -e "👤 Username: ${YELLOW}admin${NC}"
    echo -e "🔑 Password: ${YELLOW}admin123${NC}"
    echo -e "🗄️  phpMyAdmin: ${YELLOW}http://localhost:8081${NC}"
    echo ""
    echo -e "${BLUE}Perintah Berguna:${NC}"
    echo -e "• Start services: ${YELLOW}docker-compose up -d${NC}"
    echo -e "• Stop services: ${YELLOW}docker-compose down${NC}"
    echo -e "• View logs: ${YELLOW}docker-compose logs${NC}"
    echo -e "• Build frontend: ${YELLOW}npm run dev${NC}"
    echo -e "• Import demo data: ${YELLOW}./wp-setup/import-demo.sh${NC}"
    echo ""
    echo -e "${GREEN}Selamat menggunakan $PROJECT_NAME! 🇮🇩${NC}"
}

# Run main function
main "$@"
