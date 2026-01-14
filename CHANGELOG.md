# Changelog

All notable changes to PHP Shell will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [3.0.0] - 2026-01-12

### Added
- PHP 8.4 and 8.5 full support
- Automatic PHP binary detection with configurable path
- Modern dark terminal theme UI
- Comprehensive debug tools suite (7 tools):
  - test-environment.php - Environment analysis
  - find-php-versions.php - PHP version detection
  - debug-command.php - Command execution testing
  - simple-test.php - Quick functionality tests
  - debug-runcommand.php - Command string analysis
  - debug-post.php - Form submission testing
  - debug-phpshell.php - Full debug mode
- Professional documentation (README.md, CONTRIBUTING.md)
- GitHub-ready project structure
- Issue templates for bug reports and feature requests
- view-doc.php for browser-friendly documentation viewing
- Comprehensive CHANGES-CA.txt documentation
- index.html landing page with navigation

### Changed
- Renamed project to PHP Shell 3.0
- Completely redesigned CSS with modern aesthetics
- Improved error_handler to ignore open_basedir restrictions
- Enhanced navigation with better directory change detection
- Updated all documentation to version 3.0
- Modernized footer attribution
- Improved cross-platform path handling

### Fixed
- Critical bug where empty POST values cleared commands
- Navigation bugs preventing directory traversal
- open_basedir compatibility issues causing Fatal Errors
- CSRF token check incorrectly applied to login requests
- Path validation accepting invalid relative paths
- Deprecated PHP 8 array access syntax
- Session initialization with open_basedir restrictions

### Security
- Added @ suppression to all filesystem functions
- Improved error_handler security for open_basedir
- Whitelist security in view-doc.php
- Password protection for all debug tools
- Updated CSRF token handling

## [2.6.0] - 2020

### Original PHP Shell 2.6 by Phpshell-team

Features from the original version:
- Interactive web-based shell
- File browser and navigation
- Built-in text editor
- File upload/download
- File compression (gzip, bzip2)
- Command history
- Session management
- Rate limiting for logins
- Multiple user support

## Version History

For complete version history of PHP Shell 2.6 and earlier, see the original ChangeLog file.

## Migration Guide

### From 2.6 to 3.0

No breaking changes for end users. Configuration and user data remain compatible.

**Optional updates:**
1. Add `php-binary` setting to config.php for PHP 8.4 path
2. Update any custom CSS (style.css has been redesigned)
3. Review new debug tools for troubleshooting capabilities

## Links

- [GitHub Repository](https://github.com/yourusername/phpshell)
- [Original Project](http://phpshell.sourceforge.net/)
- [Documentation](view-doc.php?file=README)
