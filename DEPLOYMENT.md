# 🐳 Docker Deployment Guide

## Vehicle Booking System - Docker Setup

This guide covers deploying the Vehicle Booking System using Docker and Docker Compose.

---

## 📋 Table of Contents

- [Prerequisites](#prerequisites)
- [Architecture](#architecture)
- [Quick Start](#quick-start)
- [Configuration](#configuration)
- [Production Deployment](#production-deployment)
- [Maintenance](#maintenance)
- [Troubleshooting](#troubleshooting)
- [Backup & Restore](#backup--restore)

---

## 🔧 Prerequisites

### Required Software

- **Docker**: 20.10 or higher
- **Docker Compose**: 2.0 or higher
- **Git**: For cloning the repository

### System Requirements

- **RAM**: Minimum 2GB, Recommended 4GB+
- **Disk Space**: Minimum 5GB free space
- **CPU**: 2+ cores recommended

### Installation

#### Install Docker on Ubuntu/Debian
```bash
# Update package index
sudo apt-get update

# Install dependencies
sudo apt-get install -y apt-transport-https ca-certificates curl software-properties-common

# Add Docker's official GPG key
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Set up the stable repository
echo "deb [arch=amd64 signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker Engine
sudo apt-get update
sudo apt-get install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin

# Verify installation
docker --version
docker compose version
```

#### Install Docker on macOS
```bash
# Using Homebrew
brew install --cask docker

# Or download Docker Desktop from:
# https://www.docker.com/products/docker-desktop
```

#### Install Docker on Windows
Download and install Docker Desktop from:
https://www.docker.com/products/docker-desktop

---

## 🏗️ Architecture

The application is deployed using a multi-container architecture:

```
┌─────────────────────────────────────────────────────────┐
│                     Nginx (Port 80/443)                 │
│                   Web Server & Reverse Proxy            │
└────────────────────────┬────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────┐
│                  Laravel Application                    │
│              PHP 8.4-FPM (Port 9000)                    │
└──┬──────────────────────┬───────────────────────────┬───┘
   │                      │                           │
   ▼                      ▼                           ▼
┌──────────┐      ┌──────────────┐         ┌─────────────────┐
│  MySQL   │      │    Redis     │         │  Queue Worker   │
│  8.0     │      │   Cache &    │         │  + Scheduler    │
│          │      │   Session    │         │                 │
└──────────┘      └──────────────┘         └─────────────────┘
```

### Services

| Service | Container Name | Purpose | Port |
|---------|---------------|---------|------|
| **nginx** | vehicle-booking-nginx | Web server & reverse proxy | 80, 443 |
| **app** | vehicle-booking-app | Laravel PHP-FPM application | 9000 |
| **mysql** | vehicle-booking-mysql | Database server | 3306 |
| **redis** | vehicle-booking-redis | Cache & session storage | 6379 |
| **queue** | vehicle-booking-queue | Background job processor | - |
| **scheduler** | vehicle-booking-scheduler | Laravel task scheduler | - |

---

## 🚀 Quick Start

### 1. Clone the Repository

```bash
git clone <repository-url>
cd vehicle-booking-system
```

### 2. Environment Configuration

```bash
# Copy the Docker environment file
cp .env.docker .env

# Edit the .env file with your settings
nano .env
```

**Important Environment Variables:**

```env
# Application
APP_NAME="Vehicle Booking System"
APP_ENV=production
APP_DEBUG=false
APP_URL=http://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=mysql
DB_DATABASE=vehicle_booking
DB_USERNAME=laravel
DB_PASSWORD=CHANGE_THIS_PASSWORD
DB_ROOT_PASSWORD=CHANGE_THIS_ROOT_PASSWORD

# Redis
REDIS_HOST=redis
REDIS_PASSWORD=CHANGE_THIS_REDIS_PASSWORD

# Cache & Session
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

⚠️ **Security Note**: Change all default passwords before deploying to production!

### 3. Build and Start Containers

```bash
# Build the Docker images
docker compose build

# Start all services in detached mode
docker compose up -d

# Check if all containers are running
docker compose ps
```

Expected output:
```
NAME                        STATUS      PORTS
vehicle-booking-nginx       Up          0.0.0.0:80->80/tcp
vehicle-booking-app         Up          
vehicle-booking-mysql       Up          3306/tcp
vehicle-booking-redis       Up          6379/tcp
vehicle-booking-queue       Up
vehicle-booking-scheduler   Up
```

### 4. Initialize the Application

The entrypoint script will automatically:
- Wait for database and Redis to be ready
- Run database migrations
- Create storage symlink
- Cache configurations (if production)

To seed the database with sample data:

```bash
docker compose exec app php artisan db:seed
```

### 5. Access the Application

Open your browser and navigate to:
- **Local**: http://localhost
- **Production**: http://your-domain.com

**Default Login Credentials:**

Admin:
- Email: `admin@miningcompany.com`
- Password: `Admin123!`

Approver:
- Email: `approver1@miningcompany.com`
- Password: `Approver123!`

---

## ⚙️ Configuration

### Docker Compose Override (Development)

Create a `docker-compose.override.yml` for local development:

```yaml
version: '3.8'

services:
  app:
    volumes:
      - ./:/var/www/html
    environment:
      - APP_ENV=local
      - APP_DEBUG=true

  nginx:
    ports:
      - "8080:80"
```

This file is automatically loaded by Docker Compose and won't be committed to git.

### Environment Variables

All configuration is done through environment variables in the `.env` file:

```env
# Application Ports
APP_PORT=80              # HTTP port
APP_SSL_PORT=443         # HTTPS port (if using SSL)

# Database Seed
DB_SEED=false           # Set to 'true' to seed on startup

# Log Level
LOG_LEVEL=info          # debug, info, warning, error
```

### Volume Mounts

Persistent data is stored in Docker volumes:

```yaml
volumes:
  mysql-data:           # Database files
  redis-data:           # Redis persistence
```

To inspect volumes:
```bash
docker volume ls
docker volume inspect vehicle-booking_mysql-data
```

---

## 🌐 Production Deployment

### 1. Server Preparation

```bash
# Update system
sudo apt-get update && sudo apt-get upgrade -y

# Install required packages
sudo apt-get install -y git curl

# Install Docker (see Prerequisites section)
```

### 2. Clone and Configure

```bash
# Clone repository
cd /opt
sudo git clone <repository-url> vehicle-booking-system
cd vehicle-booking-system

# Set proper ownership
sudo chown -R $USER:$USER .

# Configure environment
cp .env.docker .env
nano .env
```

**Production Environment Settings:**

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Use strong passwords
DB_PASSWORD=$(openssl rand -base64 32)
DB_ROOT_PASSWORD=$(openssl rand -base64 32)
REDIS_PASSWORD=$(openssl rand -base64 32)

# Mail configuration (example with SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

### 3. SSL/TLS Setup (HTTPS)

#### Option A: Using Let's Encrypt with Certbot

```bash
# Install Certbot
sudo apt-get install -y certbot

# Generate certificate (make sure domain points to your server)
sudo certbot certonly --standalone -d your-domain.com -d www.your-domain.com

# Certificates will be in: /etc/letsencrypt/live/your-domain.com/
```

Update `docker-compose.yml` to mount certificates:

```yaml
services:
  nginx:
    volumes:
      - /etc/letsencrypt:/etc/letsencrypt:ro
```

Create SSL nginx configuration in `docker/nginx/conf.d/ssl.conf`:

```nginx
server {
    listen 443 ssl http2;
    server_name your-domain.com;

    ssl_certificate /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;

    # SSL configuration
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;

    # ... rest of your nginx config
}
```

#### Option B: Using Cloudflare or Reverse Proxy

If using Cloudflare or another reverse proxy that handles SSL, you can keep the default HTTP configuration.

### 4. Deploy Application

```bash
# Build images
docker compose build --no-cache

# Start services
docker compose up -d

# Check logs
docker compose logs -f

# Verify all containers are healthy
docker compose ps
```

### 5. Database Migration & Seeding

```bash
# Run migrations
docker compose exec app php artisan migrate --force

# Seed initial data
docker compose exec app php artisan db:seed --force

# Or use the environment variable
echo "DB_SEED=true" >> .env
docker compose restart app
```

### 6. Performance Optimization

```bash
# Cache configuration, routes, and views
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache

# Optimize composer autoloader
docker compose exec app composer install --optimize-autoloader --no-dev
```

### 7. Set Up Auto-Start on Boot

```bash
# Enable Docker service
sudo systemctl enable docker

# The containers will automatically restart with Docker
# (already configured with: restart: unless-stopped)
```

---

## 🔧 Maintenance

### Viewing Logs

```bash
# All services
docker compose logs -f

# Specific service
docker compose logs -f app
docker compose logs -f nginx
docker compose logs -f mysql

# Laravel logs
docker compose exec app tail -f storage/logs/laravel.log

# Queue worker logs
docker compose exec app tail -f storage/logs/worker.log
```

### Executing Commands

```bash
# Access Laravel container shell
docker compose exec app sh

# Run artisan commands
docker compose exec app php artisan <command>

# Examples:
docker compose exec app php artisan queue:restart
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
```

### Database Access

```bash
# MySQL CLI
docker compose exec mysql mysql -u laravel -p vehicle_booking

# MySQL dump (backup)
docker compose exec mysql mysqldump -u root -p vehicle_booking > backup.sql

# Import database
docker compose exec -T mysql mysql -u root -p vehicle_booking < backup.sql
```

### Redis Access

```bash
# Redis CLI
docker compose exec redis redis-cli -a redissecret

# Common Redis commands:
# PING                  # Test connection
# KEYS *                # List all keys
# FLUSHALL              # Clear all data
# INFO                  # Server info
```

### Updating the Application

```bash
# Pull latest changes
git pull origin main

# Rebuild containers (if Dockerfile changed)
docker compose build

# Restart services
docker compose down
docker compose up -d

# Run migrations
docker compose exec app php artisan migrate --force

# Clear and rebuild cache
docker compose exec app php artisan config:cache
docker compose exec app php artisan route:cache
docker compose exec app php artisan view:cache
```

### Scaling Services

```bash
# Scale queue workers
docker compose up -d --scale queue=3

# This will run 3 queue worker containers
```

---

## 🩺 Troubleshooting

### Container Won't Start

```bash
# Check container status
docker compose ps

# View logs for errors
docker compose logs <service-name>

# Restart a specific service
docker compose restart <service-name>

# Rebuild and restart
docker compose down
docker compose up -d --build
```

### Database Connection Issues

```bash
# Check MySQL is healthy
docker compose exec mysql mysqladmin ping -h localhost -u root -p

# Verify environment variables
docker compose exec app env | grep DB_

# Test database connection
docker compose exec app php artisan tinker
>>> DB::connection()->getPdo();
```

### Permission Issues

```bash
# Fix storage permissions
docker compose exec app chown -R www-data:www-data /var/www/html/storage
docker compose exec app chmod -R 775 /var/www/html/storage

# Fix bootstrap/cache permissions
docker compose exec app chown -R www-data:www-data /var/www/html/bootstrap/cache
docker compose exec app chmod -R 775 /var/www/html/bootstrap/cache
```

### Queue Not Processing

```bash
# Check queue worker is running
docker compose ps queue

# View queue worker logs
docker compose logs -f queue

# Restart queue worker
docker compose restart queue

# Clear failed jobs
docker compose exec app php artisan queue:flush
```

### High Memory Usage

```bash
# Check resource usage
docker stats

# Optimize containers
docker system prune -a --volumes

# Limit container resources in docker-compose.yml:
services:
  app:
    deploy:
      resources:
        limits:
          cpus: '0.5'
          memory: 512M
```

### Clear All Caches

```bash
# Application caches
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
docker compose exec app php artisan route:clear
docker compose exec app php artisan view:clear

# Redis cache
docker compose exec redis redis-cli -a redissecret FLUSHALL

# Restart services
docker compose restart
```

---

## 💾 Backup & Restore

### Automated Backup Script

Create `backup.sh`:

```bash
#!/bin/bash

# Configuration
BACKUP_DIR="/opt/backups/vehicle-booking"
DATE=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=7

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
echo "Backing up database..."
docker compose exec -T mysql mysqldump \
  -u root -p${DB_ROOT_PASSWORD} \
  vehicle_booking | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup uploaded files (if any)
echo "Backing up storage..."
tar -czf $BACKUP_DIR/storage_$DATE.tar.gz storage/app

# Backup .env file
echo "Backing up configuration..."
cp .env $BACKUP_DIR/.env_$DATE

# Remove old backups
echo "Cleaning old backups..."
find $BACKUP_DIR -name "*.gz" -mtime +$RETENTION_DAYS -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +$RETENTION_DAYS -delete

echo "Backup completed: $DATE"
```

Make it executable and schedule:

```bash
chmod +x backup.sh

# Add to crontab (daily at 2 AM)
crontab -e
# Add: 0 2 * * * /opt/vehicle-booking-system/backup.sh
```

### Manual Backup

```bash
# Database backup
docker compose exec mysql mysqldump -u root -p vehicle_booking > backup_$(date +%Y%m%d).sql

# Full application backup
tar -czf vehicle-booking-backup-$(date +%Y%m%d).tar.gz \
  --exclude='node_modules' \
  --exclude='vendor' \
  --exclude='storage/logs/*' \
  .
```

### Restore from Backup

```bash
# Restore database
docker compose exec -T mysql mysql -u root -p vehicle_booking < backup.sql

# Or from gzip
gunzip < backup.sql.gz | docker compose exec -T mysql mysql -u root -p vehicle_booking

# Restore storage
tar -xzf storage_backup.tar.gz

# Restart application
docker compose restart
```

---

## 📊 Monitoring

### Health Checks

```bash
# Application health
curl http://localhost/health

# Container health status
docker compose ps
```

### Resource Monitoring

```bash
# Real-time stats
docker stats

# Disk usage
docker system df
```

### Log Rotation

Configure log rotation in `/etc/logrotate.d/vehicle-booking`:

```
/opt/vehicle-booking-system/storage/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    notifempty
    create 0644 www-data www-data
    sharedscripts
}
```

---

## 🔐 Security Best Practices

1. **Change Default Passwords**: Update all passwords in `.env`
2. **Use HTTPS**: Always use SSL/TLS in production
3. **Regular Updates**: Keep Docker images and application up to date
4. **Firewall**: Configure UFW or iptables to restrict access
5. **Backups**: Implement automated backup strategy
6. **Monitoring**: Set up monitoring and alerting
7. **Limit Exposure**: Don't expose database ports publicly
8. **Environment Files**: Never commit `.env` to version control

---

## 📞 Support

For issues or questions:
- Check logs: `docker compose logs -f`
- Review this documentation
- Contact: support@miningcompany.com

---

## 📝 Quick Reference

### Common Commands

```bash
# Start all services
docker compose up -d

# Stop all services
docker compose down

# View logs
docker compose logs -f

# Restart services
docker compose restart

# Rebuild containers
docker compose build --no-cache

# Execute artisan command
docker compose exec app php artisan <command>

# Access MySQL
docker compose exec mysql mysql -u laravel -p

# Access Redis
docker compose exec redis redis-cli -a redissecret

# Clear caches
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
```

---

**Version**: 1.0.0  
**Last Updated**: January 2026  
**Maintained by**: Mining Company IT Team
