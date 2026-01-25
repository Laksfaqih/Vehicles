#!/bin/bash

# Vehicle Booking System - Docker Deployment Helper Script
# This script helps with common deployment tasks

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored messages
print_message() {
    color=$1
    message=$2
    echo -e "${color}${message}${NC}"
}

# Function to check if Docker is running
check_docker() {
    if ! docker info > /dev/null 2>&1; then
        print_message "$RED" "❌ Docker is not running. Please start Docker and try again."
        exit 1
    fi
    print_message "$GREEN" "✅ Docker is running"
}

# Function to check if .env exists
check_env() {
    if [ ! -f .env ]; then
        print_message "$YELLOW" "⚠️  .env file not found. Creating from .env.docker..."
        cp .env.docker .env
        print_message "$GREEN" "✅ Created .env file. Please edit it with your configuration."
        print_message "$YELLOW" "⚠️  Important: Change all default passwords before deploying to production!"
        exit 0
    fi
    print_message "$GREEN" "✅ .env file exists"
}

# Function to display usage
usage() {
    echo ""
    print_message "$BLUE" "🚀 Vehicle Booking System - Docker Deployment Helper"
    echo ""
    echo "Usage: ./deploy.sh [command]"
    echo ""
    echo "Commands:"
    echo "  init          - Initialize environment (first time setup)"
    echo "  build         - Build Docker images"
    echo "  up            - Start all containers"
    echo "  down          - Stop all containers"
    echo "  restart       - Restart all containers"
    echo "  logs          - View logs (all services)"
    echo "  logs [name]   - View logs for specific service"
    echo "  shell         - Access application shell"
    echo "  artisan [cmd] - Run artisan command"
    echo "  migrate       - Run database migrations"
    echo "  seed          - Seed database with sample data"
    echo "  fresh         - Fresh migration with seed"
    echo "  cache         - Clear and rebuild all caches"
    echo "  backup        - Create database backup"
    echo "  update        - Update application (pull, build, migrate)"
    echo "  status        - Show status of all containers"
    echo "  cleanup       - Remove unused Docker resources"
    echo ""
}

# Initialize environment
init() {
    print_message "$BLUE" "🔧 Initializing Vehicle Booking System..."
    
    check_docker
    
    # Create .env if doesn't exist
    if [ ! -f .env ]; then
        cp .env.docker .env
        print_message "$GREEN" "✅ Created .env file"
    fi
    
    # Create required directories
    mkdir -p storage/logs
    mkdir -p storage/framework/{sessions,views,cache}
    mkdir -p bootstrap/cache
    print_message "$GREEN" "✅ Created required directories"
    
    # Build containers
    print_message "$BLUE" "🏗️  Building Docker images..."
    docker compose build
    
    # Start containers
    print_message "$BLUE" "🚀 Starting containers..."
    docker compose up -d
    
    # Wait for MySQL to be ready
    print_message "$BLUE" "⏳ Waiting for MySQL to be ready..."
    sleep 10
    
    # Run migrations
    print_message "$BLUE" "🗄️  Running database migrations..."
    docker compose exec app php artisan migrate --force
    
    # Generate storage link
    docker compose exec app php artisan storage:link
    
    print_message "$GREEN" "✅ Initialization complete!"
    print_message "$YELLOW" "💡 Don't forget to update your .env file with production settings!"
    print_message "$BLUE" "📝 To seed sample data, run: ./deploy.sh seed"
    print_message "$BLUE" "🌐 Access the application at: http://localhost"
}

# Build containers
build() {
    print_message "$BLUE" "🏗️  Building Docker images..."
    check_docker
    docker compose build --no-cache
    print_message "$GREEN" "✅ Build complete"
}

# Start containers
up() {
    print_message "$BLUE" "🚀 Starting containers..."
    check_docker
    check_env
    docker compose up -d
    print_message "$GREEN" "✅ All containers started"
    docker compose ps
}

# Stop containers
down() {
    print_message "$BLUE" "🛑 Stopping containers..."
    docker compose down
    print_message "$GREEN" "✅ All containers stopped"
}

# Restart containers
restart() {
    print_message "$BLUE" "🔄 Restarting containers..."
    docker compose restart
    print_message "$GREEN" "✅ All containers restarted"
}

# View logs
logs() {
    if [ -z "$1" ]; then
        docker compose logs -f
    else
        docker compose logs -f "$1"
    fi
}

# Access shell
shell() {
    print_message "$BLUE" "🐚 Accessing application shell..."
    docker compose exec app sh
}

# Run artisan command
artisan() {
    if [ -z "$1" ]; then
        print_message "$RED" "❌ Please provide an artisan command"
        exit 1
    fi
    docker compose exec app php artisan "$@"
}

# Run migrations
migrate() {
    print_message "$BLUE" "🗄️  Running database migrations..."
    docker compose exec app php artisan migrate --force
    print_message "$GREEN" "✅ Migrations complete"
}

# Seed database
seed() {
    print_message "$BLUE" "🌱 Seeding database..."
    docker compose exec app php artisan db:seed --force
    print_message "$GREEN" "✅ Database seeded"
    print_message "$BLUE" "📝 Default credentials:"
    echo "   Admin: admin@miningcompany.com / Admin123!"
    echo "   Approver: approver1@miningcompany.com / Approver123!"
}

# Fresh migration
fresh() {
    print_message "$YELLOW" "⚠️  WARNING: This will delete all data!"
    read -p "Are you sure? (yes/no): " confirm
    if [ "$confirm" != "yes" ]; then
        print_message "$YELLOW" "❌ Cancelled"
        exit 0
    fi
    
    print_message "$BLUE" "🗄️  Running fresh migrations..."
    docker compose exec app php artisan migrate:fresh --seed --force
    print_message "$GREEN" "✅ Fresh migration complete"
}

# Clear and rebuild caches
cache() {
    print_message "$BLUE" "🧹 Clearing caches..."
    docker compose exec app php artisan cache:clear
    docker compose exec app php artisan config:clear
    docker compose exec app php artisan route:clear
    docker compose exec app php artisan view:clear
    
    print_message "$BLUE" "🔨 Rebuilding caches..."
    docker compose exec app php artisan config:cache
    docker compose exec app php artisan route:cache
    docker compose exec app php artisan view:cache
    
    print_message "$GREEN" "✅ Cache operations complete"
}

# Backup database
backup() {
    BACKUP_DIR="./backups"
    DATE=$(date +%Y%m%d_%H%M%S)
    
    mkdir -p $BACKUP_DIR
    
    print_message "$BLUE" "💾 Creating database backup..."
    docker compose exec -T mysql mysqldump -u root -p$(grep DB_ROOT_PASSWORD .env | cut -d '=' -f2) vehicle_booking | gzip > $BACKUP_DIR/db_$DATE.sql.gz
    
    print_message "$GREEN" "✅ Backup created: $BACKUP_DIR/db_$DATE.sql.gz"
}

# Update application
update() {
    print_message "$BLUE" "🔄 Updating application..."
    
    # Pull latest changes
    print_message "$BLUE" "📥 Pulling latest changes..."
    git pull origin main
    
    # Rebuild containers
    print_message "$BLUE" "🏗️  Rebuilding containers..."
    docker compose build
    
    # Restart containers
    print_message "$BLUE" "🔄 Restarting containers..."
    docker compose down
    docker compose up -d
    
    # Run migrations
    print_message "$BLUE" "🗄️  Running migrations..."
    docker compose exec app php artisan migrate --force
    
    # Clear and cache
    cache
    
    print_message "$GREEN" "✅ Update complete"
}

# Show status
status() {
    print_message "$BLUE" "📊 Container Status:"
    docker compose ps
    echo ""
    print_message "$BLUE" "💾 Volume Usage:"
    docker volume ls | grep vehicle-booking
    echo ""
    print_message "$BLUE" "📈 Resource Usage:"
    docker stats --no-stream
}

# Cleanup
cleanup() {
    print_message "$YELLOW" "⚠️  This will remove unused Docker resources"
    read -p "Continue? (yes/no): " confirm
    if [ "$confirm" != "yes" ]; then
        print_message "$YELLOW" "❌ Cancelled"
        exit 0
    fi
    
    print_message "$BLUE" "🧹 Cleaning up Docker resources..."
    docker system prune -f
    print_message "$GREEN" "✅ Cleanup complete"
}

# Main script
case "$1" in
    init)
        init
        ;;
    build)
        build
        ;;
    up)
        up
        ;;
    down)
        down
        ;;
    restart)
        restart
        ;;
    logs)
        logs "$2"
        ;;
    shell)
        shell
        ;;
    artisan)
        shift
        artisan "$@"
        ;;
    migrate)
        migrate
        ;;
    seed)
        seed
        ;;
    fresh)
        fresh
        ;;
    cache)
        cache
        ;;
    backup)
        backup
        ;;
    update)
        update
        ;;
    status)
        status
        ;;
    cleanup)
        cleanup
        ;;
    *)
        usage
        exit 1
        ;;
esac

exit 0
