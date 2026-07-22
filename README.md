# Library360

![License](https://img.shields.io/badge/license-MIT-green)
![PHP](https://img.shields.io/badge/php-%5E8.2-blue)
![Laravel](https://img.shields.io/badge/laravel-12.x-red)

Library360 is a modern library management system built with Laravel and MongoDB. It provides cataloging, patron management, circulation tracking, reservation handling, reporting, and administrative dashboards for educational or institutional libraries.

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Getting Started](#getting-started)
- [Configuration](#configuration)
- [Available Scripts](#available-scripts)
- [Testing](#testing)
- [Project Structure](#project-structure)
- [Contributing](#contributing)
- [License](#license)

## Features

- User authentication and role-based access
- Patron and staff management
- Book, magazine, and catalog entry management
- Circulation and reservation workflows
- Search engine and reporting views
- MongoDB-backed data storage with Laravel integration
- API logging, security logs, and export tracking
- Responsive UI built with Vite and Tailwind

## Tech Stack

- PHP 8.2+
- Laravel 12.x
- MongoDB via `jenssegers/mongodb` and `mongodb/mongodb`
- Laravel Sanctum for API authentication
- Vite + Tailwind CSS for frontend assets
- PHPUnit for automated testing

## Getting Started

### Prerequisites

- PHP 8.2 or newer
- Composer
- Node.js 20+ and npm
- MongoDB 6.x or newer

### Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/<your-org>/library360.git
   cd library360
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install JavaScript dependencies:

   ```bash
   npm install
   ```

4. Copy the environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Update `.env` to use MongoDB and application settings.

7. Start the development server:

   ```bash
   php artisan serve
   npm run dev
   ```

## Configuration

Update `.env` with your local MongoDB settings. Example:

```env
APP_NAME=Library360
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mongodb
MONGO_DSN=mongodb://127.0.0.1:27017
DB_DATABASE=Library360

SESSION_DRIVER=file

FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
CACHE_STORE=file
```

> Note: MongoDB is the primary datastore for this project. If you need relational migrations, switch `DB_CONNECTION` and database settings accordingly.

## Available Scripts

### `composer test`

Run the Laravel test suite:

```bash
composer test
```

### `npm run dev`

Build frontend assets for development:

```bash
npm run dev
```

### `npm run build`

Build production assets:

```bash
npm run build
```

## Testing

Run PHPUnit tests with:

```bash
composer test
```

If your tests depend on a MongoDB connection, ensure `MONGO_DSN` and `DB_DATABASE` are configured in `.env`.

## Project Structure

- `app/` — application controllers, models, and business logic
- `config/` — framework and package configuration
- `database/` — migrations, factories, and seeders
- `public/` — application entry point and public assets
- `resources/` — views, frontend assets, and Blade templates
- `routes/` — route definitions for web and API endpoints
- `tests/` — automated feature and unit tests

## Contributing

Please review the `.github/CONTRIBUTING.md` guide before submitting issues or pull requests.

## License

This project is licensed under the MIT License. See the [LICENSE](LICENSE) file for details.
