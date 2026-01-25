# 🐳 Docker Quick Start Guide

## Vehicle Booking System - Docker Deployment

This is a quick reference for deploying the Vehicle Booking System using Docker.

---

## ⚡ Quick Start (TL;DR)

```bash
# 1. Copy environment file
cp .env.docker .env

# 2. Edit configuration (IMPORTANT: Change passwords!)
nano .env

# 3. Initialize and start
./deploy.sh init

# 4. Access application
open http://localhost
```

**Default Login:**
- Admin: `admin@miningcompany.com` / `Admin123!`
- Approver: `approver1@miningcompany.com` / `Approver123!`

---

## 📋 Prerequisites

- Docker 20.10+
- Docker Compose 2.0+
- 4GB RAM minimum
- 5GB free disk space

---

## 🚀 Deployment Commands

### Using Helper Script

The `deploy.sh` script simplifies common tasks:

```bash
# Initialize (first time setup)
./deploy.sh init

# Start containers
./deploy.sh up

# Stop containers
./deploy.sh down

# View logs
./deploy.sh logs

# Run migrations
./deploy.sh migrate

# Seed database
./deploy.sh seed

# Access shell
./deploy.sh shell

# Run artisan command
./deploy.sh artisan cache:clear

# Create backup
./deploy.sh backup

# Update application
./deploy.sh update

# View all commands
./deploy.sh
```

### Using Docker Compose Directly

```bash
# Build and start
docker compose build
docker compose up -d

# View logs
docker compose logs -f

# Stop
docker compose down

# Run artisan commands
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

---

## 🏗️ Architecture

The application uses 6 Docker containers:

| Container | Purpose | Port |
|-----------|---------|------|
| nginx | Web server | 80, 443 |
| app | Laravel application | 9000 |
| mysql | Database | 3306 |
| redis | Cache & sessions | 6379 |
| queue | Background jobs | - |
| scheduler | Scheduled tasks | - |

---

## ⚙️ Configuration

### Environment Variables (.env)

Key settings to configure:

```env
# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=http://your-domain.com

# Database (CHANGE PASSWORDS!)
DB_DATABASE=vehicle_booking
DB_USERNAME=laravel
DB_PASSWORD=your-secure-password
DB_ROOT_PASSWORD=your-root-password

# Redis (CHANGE PASSWORD!)
REDIS_PASSWORD=your-redis-password

# Ports
APP_PORT=80
APP_SSL_PORT=443
```

⚠️ **IMPORTANT**: Always change default passwords before production deployment!

---

## 🌐 Production Deployment

### 1. Server Setup

```bash
# Update system
sudo apt-get update && sudo apt-get upgrade -y

# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Clone repository
git clone <your-repo-url>
cd vehicle-booking-system
```

### 2. Configure Environment

```bash
# Copy and edit .env
cp .env.docker .env
nano .env

# Set production values:
# - APP_ENV=production
# - APP_DEBUG=false
# - Change all passwords
# - Set correct APP_URL
```

### 3. Deploy

```bash
# Initialize application
./deploy.sh init

# Or manually:
docker compose build
docker compose up -d
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --force
```

### 4. SSL/HTTPS Setup

Using Let's Encrypt:

```bash
# Install Certbot
sudo apt-get install certbot

# Get certificate
sudo certbot certonly --standalone -d your-domain.com

# Update docker-compose.yml to mount certificates
# See DEPLOYMENT.md for detailed instructions
```

---

## 🔧 Maintenance

### View Logs

```bash
# All services
docker compose logs -f

# Specific service
docker compose logs -f app
docker compose logs -f nginx

# Laravel logs
docker compose exec app tail -f storage/logs/laravel.log
```

### Database Operations

```bash
# Access MySQL
docker compose exec mysql mysql -u laravel -p

# Backup database
docker compose exec mysql mysqldump -u root -p vehicle_booking > backup.sql

# Restore database
docker compose exec -T mysql mysql -u root -p vehicle_booking < backup.sql
```

### Clear Caches

```bash
# Using helper script
./deploy.sh cache

# Or manually
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear
docker compose exec app php artisan view:clear
```

### Update Application

```bash
# Using helper script
./deploy.sh update

# Or manually
git pull
docker compose build
docker compose down
docker compose up -d
docker compose exec app php artisan migrate --force
```

---

## 🐛 Troubleshooting

### Containers Won't Start

```bash
# Check logs
docker compose logs

# Restart services
docker compose restart

# Rebuild from scratch
docker compose down
docker compose build --no-cache
docker compose up -d
```

### Database Connection Failed

```bash
# Check MySQL is running
docker compose ps mysql

# Test connection
docker compose exec app php artisan tinker
>>> DB::connection()->getPdo();
```

### Permission Errors

```bash
# Fix storage permissions
docker compose exec app chown -R www-data:www-data storage
docker compose exec app chmod -R 775 storage
```

### Application Not Accessible

```bash
# Check nginx logs
docker compose logs nginx

# Verify port mapping
docker compose ps

# Test application container
docker compose exec app php artisan --version
```

---

## 💾 Backup & Restore

### Create Backup

```bash
# Database
./deploy.sh backup

# Full backup (database + files)
tar -czf backup-$(date +%Y%m%d).tar.gz \
  --exclude='node_modules' \
  --exclude='vendor' \
  .
```

### Restore Backup

```bash
# Database
gunzip < backup.sql.gz | docker compose exec -T mysql mysql -u root -p vehicle_booking

# Files
tar -xzf backup.tar.gz
docker compose restart
```

---

## 📊 Monitoring

### Resource Usage

```bash
# Container stats
docker stats

# Disk usage
docker system df

# Service health
./deploy.sh status
```

### Performance Optimization

```bash
# Cache everything (production)
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache

# Optimize autoloader
docker compose exec app composer dump-autoload -o
```

---

## 🔐 Security Checklist

- [ ] Changed all default passwords in `.env`
- [ ] Set `APP_ENV=production` and `APP_DEBUG=false`
- [ ] Configured SSL/HTTPS
- [ ] Restricted database port (not exposed publicly)
- [ ] Set up firewall rules
- [ ] Configured automated backups
- [ ] Reviewed nginx security headers
- [ ] Set strong Redis password

---

## 📖 Full Documentation

For detailed documentation, see:
- **[DEPLOYMENT.md](DEPLOYMENT.md)** - Complete deployment guide
- **[README.md](README.md)** - Application documentation

---

## 🆘 Support

Common Issues:
1. **Port already in use**: Change `APP_PORT` in `.env`
2. **Out of memory**: Increase Docker memory limit
3. **Permission denied**: Run `./deploy.sh` with proper permissions

For more help:
- Check logs: `docker compose logs -f`
- Review DEPLOYMENT.md
- Contact: support@miningcompany.com

---

## 📝 Quick Command Reference

```bash
# Essential commands
./deploy.sh init          # First time setup
./deploy.sh up            # Start
./deploy.sh down          # Stop
./deploy.sh logs          # View logs
./deploy.sh shell         # Access shell
./deploy.sh backup        # Create backup
./deploy.sh update        # Update app

# Artisan commands
./deploy.sh artisan migrate
./deploy.sh artisan db:seed
./deploy.sh artisan cache:clear
./deploy.sh artisan queue:work

# Docker commands
docker compose ps         # List containers
docker compose restart    # Restart all
docker compose build      # Rebuild images
docker stats             # Resource usage
```

---

**Version**: 1.0.0  
**Last Updated**: January 2026
