# Contributing to WordPress Site Migration Plugin

Thank you for your interest in contributing to the WordPress Site Migration Plugin! This document provides guidelines and information for contributors.

## 🚀 Getting Started

### Prerequisites

- PHP 8.0 or higher
- Node.js 16.0 or higher
- Composer
- WordPress 6.0 or higher
- Git

### Development Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/esreal/sd-migration.git
   cd sd-migration
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Build assets**
   ```bash
   npm run build
   ```

5. **Start development server**
   ```bash
   npm run dev
   ```

## 📁 Project Structure

```
wp-site-migration/
├── admin/                 # Admin interface templates
├── assets/               # Frontend assets
│   ├── src/             # Source files
│   │   ├── admin/       # Admin JavaScript
│   │   ├── frontend/    # Frontend JavaScript
│   │   └── styles/      # SCSS styles
│   └── dist/            # Built assets
├── includes/             # PHP classes
│   ├── Core/            # Core functionality
│   ├── Admin/           # Admin features
│   ├── Api/             # REST API
│   ├── Migration/       # Migration logic
│   └── Utils/           # Utilities
├── languages/            # Translation files
├── templates/            # PHP templates
└── tests/               # Test files
```

## 🛠️ Development Workflow

### Code Style

We follow WordPress Coding Standards and modern JavaScript/TypeScript practices:

- **PHP**: WordPress Coding Standards
- **JavaScript**: ESLint with TypeScript support
- **SCSS**: Stylelint with SCSS support

### Running Code Quality Checks

```bash
# PHP CodeSniffer
composer run cs

# Fix PHP code style issues
composer run cs:fix

# JavaScript/TypeScript linting
npm run lint

# Fix JavaScript/TypeScript issues
npm run lint:fix

# SCSS linting
npm run stylelint

# Fix SCSS issues
npm run stylelint:fix
```

### Testing

```bash
# Run PHP tests
composer run test

# Run JavaScript tests
npm test
```

## 📝 Contributing Guidelines

### Pull Request Process

1. **Fork the repository** and create a feature branch
2. **Follow the coding standards** and run quality checks
3. **Write tests** for new functionality
4. **Update documentation** if needed
5. **Submit a pull request** with a clear description

### Commit Message Format

We use conventional commits:

```
type(scope): description

[optional body]

[optional footer]
```

**Types:**
- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `style`: Code style changes
- `refactor`: Code refactoring
- `test`: Test changes
- `chore`: Build process or auxiliary tool changes

**Examples:**
```
feat(migration): add database validation
fix(ui): resolve progress bar animation issue
docs(readme): update installation instructions
```

### Branch Naming

- `feature/description` - New features
- `fix/description` - Bug fixes
- `docs/description` - Documentation updates
- `refactor/description` - Code refactoring

## 🐛 Reporting Issues

### Bug Reports

When reporting bugs, please include:

1. **WordPress version**
2. **PHP version**
3. **Plugin version**
4. **Steps to reproduce**
5. **Expected behavior**
6. **Actual behavior**
7. **Error messages** (if any)
8. **Screenshots** (if applicable)

### Feature Requests

For feature requests, please include:

1. **Use case description**
2. **Proposed solution**
3. **Alternative solutions considered**
4. **Additional context**

## 🔧 Development Tools

### VS Code Setup

Recommended extensions:

- PHP Intelephense
- ESLint
- Stylelint
- Prettier
- GitLens
- WordPress Snippets

### Debugging

Enable WordPress debug mode in `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

## 📋 Code Review Checklist

Before submitting a pull request, ensure:

- [ ] Code follows WordPress Coding Standards
- [ ] JavaScript/TypeScript follows ESLint rules
- [ ] SCSS follows Stylelint rules
- [ ] Tests pass
- [ ] Documentation is updated
- [ ] No console errors
- [ ] Accessibility guidelines followed
- [ ] Performance considerations addressed

## 🚀 Release Process

1. **Update version numbers** in all relevant files
2. **Update changelog** with new features and fixes
3. **Run full test suite**
4. **Build production assets**
5. **Create release tag**
6. **Deploy to WordPress.org**

## 📞 Support

- **GitHub Issues**: For bug reports and feature requests
- **Discussions**: For general questions and discussions
- **Email**: For security issues (esreal@example.com)

## 📄 License

This project is licensed under the GPL v2 or later. By contributing, you agree that your contributions will be licensed under the same license.

## 🙏 Recognition

Contributors will be recognized in:

- README.md contributors section
- Release notes
- Plugin credits

Thank you for contributing to WordPress Site Migration Plugin! 🎉
