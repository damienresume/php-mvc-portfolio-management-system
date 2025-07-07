# Public Directory - Document Root

This directory serves as the **document root** for the portfolio application. Only files in this directory should be accessible via HTTP requests.

## Security Architecture

```
/portfolio/                  (Application Root - PROTECTED)
├── config/                  (Protected: Application configuration)
├── Core/                    (Protected: Framework components)
├── controllers/             (Protected: Application logic)
├── views/                   (Protected: Templates)
├── bootstrap.php            (Protected: Application bootstrap)
├── helpers.php              (Protected: Utility functions)
└── public/                  (Document Root - PUBLIC)
    ├── index.php            (✅ ONLY public entry point)
    ├── .htaccess            (✅ Security and routing rules)
    └── assets/              (✅ Static assets)
        ├── css/             (Stylesheets)
        ├── js/              (JavaScript files)
        ├── images/          (Images and media)
        └── fonts/           (Web fonts)
```

## Configuration

### BASE_PATH
The `BASE_PATH` constant in `index.php` defines the path from the public directory to the application root:
```php
define('BASE_PATH', __DIR__ . '/../');
```

### Document Root
Your web server's document root should point to this directory:
- **Apache**: `DocumentRoot /path/to/portfolio/public`
- **Nginx**: `root /path/to/portfolio/public;`
- **Development Server**: `php -S localhost:8000 -t public/`

## Security Benefits

1. **Application Protection**: All PHP files, configuration, and sensitive data are outside the document root
2. **Single Entry Point**: Only `index.php` can execute PHP code via HTTP
3. **Asset Separation**: Static assets are clearly separated and can be cached/served efficiently
4. **Environment Protection**: `.env` files and other sensitive configuration cannot be accessed via HTTP

## File Types by Directory

### ✅ Public (Web Accessible)
- `index.php` - Front controller
- `.htaccess` - Web server configuration
- `assets/css/*.css` - Stylesheets
- `assets/js/*.js` - JavaScript files
- `assets/images/*` - Images and media
- `assets/fonts/*` - Web fonts
- `favicon.ico`, `robots.txt`, etc.

### 🔒 Protected (Not Web Accessible)
- All `.php` files except public/index.php
- Configuration files (`.env`, `config/*`)
- Templates and views
- Application logic and framework files
- Composer dependencies
- Documentation and development files

## Development vs Production

### Development
For local development with Docker or built-in PHP server:
```bash
# Using PHP built-in server
php -S localhost:8080 -t public/

# Using Docker (update docker-compose.yml document root)
volumes:
  - ./public:/var/www/html
```

### Production
Configure your web server to point to the public directory:
```apache
<VirtualHost *:80>
    DocumentRoot /var/www/portfolio/public
    ServerName your-domain.com
    
    <Directory /var/www/portfolio/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## Static Asset Management

Static assets should be placed in the appropriate subdirectories:

- **CSS**: `public/assets/css/`
- **JavaScript**: `public/assets/js/`
- **Images**: `public/assets/images/`
- **Fonts**: `public/assets/fonts/`

These assets will be directly accessible at:
- `/assets/css/app.css`
- `/assets/js/app.js`
- `/assets/images/logo.png`
- etc.

## Important Notes

⚠️ **Never place sensitive files in the public directory**
⚠️ **Always test that application files are not accessible via HTTP**
⚠️ **Keep the public directory minimal - only essential web-accessible files**
✅ **This structure follows industry security best practices**

