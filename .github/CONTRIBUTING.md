# Contributing to Library360

Thank you for your interest in improving Library360! We welcome issues, bug reports, and pull requests.

## How to Contribute

1. Fork the repository.
2. Create a feature branch:
   ```bash
   git checkout -b feature/my-change
   ```
3. Make your changes.
4. Add tests for new or changed behavior.
5. Run the test suite.
6. Submit a pull request.

## Development Workflow

- Use descriptive branch names like `feature/login-page`, `fix/mongo-connection`, or `docs/readme-update`.
- Keep pull requests focused on a single change or related set of changes.
- Ensure formatting is consistent with the existing codebase.

## Running Locally

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan serve
npm run dev
```

## Tests

Run the Laravel test suite:

```bash
composer test
```

## Reporting Issues

- Use bug reports for defects and unexpected behavior.
- Use feature requests for enhancements, new features, or UX improvements.
- Provide clear reproduction steps and environment details when possible.

## Code Style

- Follow PSR-12 for PHP code.
- Keep Blade views and JavaScript clean and readable.
- Prefer explicit naming and avoid deeply nested logic when possible.

## Commit Messages

Use clear, concise commit messages. Example:

- `Add patron search filters`
- `Fix MongoDB connection handling in DashboardController`
- `Update README with installation instructions`

## Thank You

Your contributions help make Library360 more reliable and easier to use. We appreciate your support!