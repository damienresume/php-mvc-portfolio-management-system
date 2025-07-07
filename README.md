# PHP MVC Portfolio Application

## Overview

A professional PHP MVC portfolio application built with modern architecture and dependency injection.

## Features

- 🏗️ **Clean MVC Architecture** - Separated concerns with proper routing
- 🔧 **Service Container** - Dependency injection with ServiceContainer pattern
- 🛡️ **Security** - Input validation, authorization, and secure configurations
- 🐳 **Docker Support** - Containerized development environment
- 📱 **Responsive Design** - TailwindCSS for modern UI
- 🗄️ **Database Integration** - MySQL with PDO

## Quick Start

### Prerequisites

- Docker & Docker Compose
- PHP 8.3+ (for local development)
- MySQL 8.2+

### Installation

1. **Clone the repository:**
   ```bash
   git clone [your-repo-url]
   cd php-portfolio
   ```

2. **Set up Docker environment:**
   ```bash
   cp docker-compose.yml.example docker-compose.yml
   # Edit docker-compose.yml with your database credentials
   ```

3. **Start the application:**
   ```bash
   docker-compose up -d
   ```

4. **Access the application:**
   - Web: http://localhost:8080
   - Database: localhost:3307

## Architecture

### Directory Structure
```
.
├── Core/                 # Framework core components
│   ├── Container/        # Service container for DI
│   ├── Database/         # Database abstraction layer
│   ├── Error/           # Error handling
│   ├── Orchestrator/    # Application bootstrap
│   ├── Router/          # URL routing
│   └── Validation/      # Input validation
├── controllers/         # Application controllers
├── views/              # View templates
├── config/             # Configuration files
└── public/             # Web-accessible files
```

### Service Container

The application uses a modern Service Container for dependency injection:

```php
// Register services
ServiceContainer::register('database', function() {
    return new Database($config);
});

// Use services
$db = ServiceContainer::get('database');
$db = service('database');  // Helper function
```

## Development

### Adding New Features

1. **Controllers:** Add to `controllers/` directory
2. **Views:** Add to `views/` directory
3. **Routes:** Configure in `config/routes.php`
4. **Services:** Register in `Core/Orchestrator/App.php`

### Database Usage

```php
// Using ServiceContainer (recommended)
$database = ServiceContainer::get('database');
$results = $database->query('SELECT * FROM table_name');

// Using helper function
$database = service('database');
$record = $database->queryOne('SELECT * FROM table_name WHERE id = ?', [$id]);
```

## Security

- ✅ Environment-specific configurations
- ✅ Input validation and sanitization
- ✅ Authorization checks
- ✅ Secure database connections
- ✅ No credentials in version control

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature-name`
3. Commit your changes: `git commit -m 'Add feature'`
4. Push to the branch: `git push origin feature-name`
5. Submit a pull request

## License

This project is open source and available under the [MIT License](LICENSE).

---

⚠️ **Security Note:** Never commit sensitive credentials to version control. Use environment variables or local configuration files that are gitignored.

