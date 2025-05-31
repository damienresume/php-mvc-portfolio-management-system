# Docker LAMP Stack Setup

This repository contains a Docker-based LAMP (Linux, Apache, MySQL, PHP) stack configuration.

## Prerequisites

- Docker
- Docker Compose

To install Docker and Docker Compose on Ubuntu/Pop!_OS:
```bash
sudo apt update
sudo apt install docker.io docker-compose
sudo usermod -aG docker $USER  # Add your user to docker group
# Log out and log back in for group changes to take effect
```

## Stack Components

- PHP 8.3
- Apache 2.4
- MySQL 8.2
- Latest Debian base image

## Project Structure

```
.
├── docker-compose.yml    # Docker Compose configuration
├── Dockerfile           # PHP/Apache image configuration
└── index.php           # Sample PHP file
```

## Configuration Files

### Dockerfile
```dockerfile
FROM php:8.3-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd zip

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Enable Apache modules
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Configure Apache
RUN sed -i "s/DocumentRoot \/var\/www\/html/DocumentRoot \/var\/www\/html/" /etc/apache2/sites-available/000-default.conf

# Configure PHP
RUN mv "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"
```

### docker-compose.yml
```yaml
version: "3.8"

services:
  webserver:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "8080:80"
    volumes:
      - .:/var/www/html
    depends_on:
      - db
    environment:
      - APACHE_DOCUMENT_ROOT=/var/www/html

  db:
    image: mysql:8.2
    ports:
      - "3307:3306"
    environment:
      MYSQL_ROOT_PASSWORD: rootpassword
      MYSQL_DATABASE: portfolio
      MYSQL_USER: portfolio_user
      MYSQL_PASSWORD: portfolio_pass
    volumes:
      - mysql_data:/var/lib/mysql

volumes:
  mysql_data:
```

## Setup Instructions

1. Create a new directory for your project:
   ```bash
   mkdir my-lamp-project
   cd my-lamp-project
   ```

2. Create the configuration files:
   - Create `Dockerfile` and paste the Dockerfile content above
   - Create `docker-compose.yml` and paste the docker-compose content above
   - Create a test `index.php` file:
     ```php
     <?php
     phpinfo();
     ?>
     ```

3. Build and start the containers:
   ```bash
   docker-compose up -d --build
   ```

## Accessing the Services

- Web Server: http://localhost:8080
- MySQL Server: localhost:3307

### Database Credentials
- Database: portfolio
- Username: portfolio_user
- Password: portfolio_pass
- Root Password: rootpassword

## Common Tasks

### Stopping the Stack
```bash
docker-compose down
```

### Viewing Logs
```bash
docker-compose logs -f
```

### Accessing MySQL CLI
```bash
docker-compose exec db mysql -u portfolio_user -pportfolio_pass portfolio
```

### Restarting Services
```bash
docker-compose restart
```

## Development

Place your PHP files in the project directory. They will be automatically available through the web server.

## Troubleshooting

### Port Conflicts
If you see errors about ports being in use, you may need to:
1. Stop any local Apache service: `sudo service apache2 stop`
2. Stop any local MySQL service: `sudo service mysql stop`
3. Or modify the ports in docker-compose.yml to use different port numbers

### Permission Issues
If you encounter permission issues with file creation:
```bash
sudo chown -R $USER:$USER .
```

## Security Notes

This configuration is designed for development. For production:
- Change all default passwords
- Disable PHP info display
- Configure proper PHP error reporting
- Set up SSL/TLS
- Implement proper security measures

## Additional Configuration

### PHP Configuration
The default PHP configuration is development-oriented. For custom PHP settings, modify the php.ini file in the container or mount a custom php.ini file.

### Apache Configuration
For custom Apache configurations, you can modify the 000-default.conf file or add new configuration files to the Apache sites-available directory.

### MySQL Configuration
For custom MySQL configurations, you can add a custom my.cnf file through Docker volumes.


## ⚠️ Development Notice
This configuration is intended for local development and learning purposes only. Do not use these configurations or credentials in a production environment.
