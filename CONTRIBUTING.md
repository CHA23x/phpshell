# Contributing to PHP Shell 3.0

Thank you for considering contributing to PHP Shell! This document provides guidelines for contributing to the project.

## Code of Conduct

- Be respectful and constructive
- Welcome newcomers and help them get started
- Focus on what is best for the community
- Show empathy towards other community members

## How to Contribute

### Reporting Bugs

Before submitting a bug report:
1. Check the [documentation](view-doc.php?file=README)
2. Use the debug tools to diagnose the issue
3. Search existing issues to avoid duplicates

When reporting bugs, include:
- PHP version (`php -v`)
- Server environment (Apache, Nginx, etc.)
- Operating system
- Steps to reproduce the issue
- Expected vs. actual behavior
- Relevant error messages or logs
- Screenshots if applicable

### Suggesting Enhancements

Enhancement suggestions are welcome! Please:
1. Check if the enhancement is already requested
2. Clearly describe the enhancement and its benefits
3. Explain how it would work
4. Consider backward compatibility

### Pull Requests

1. **Fork the repository**
   ```bash
   git clone https://github.com/yourusername/phpshell.git
   cd phpshell
   ```

2. **Create a feature branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

3. **Make your changes**
   - Follow the existing code style
   - Add comments for complex logic
   - Update documentation if needed
   - Test your changes thoroughly

4. **Commit your changes**
   ```bash
   git add .
   git commit -m "Add: brief description of changes"
   ```

   Commit message format:
   - `Add: new feature`
   - `Fix: bug description`
   - `Update: what was updated`
   - `Docs: documentation changes`
   - `Style: formatting changes`
   - `Refactor: code restructuring`

5. **Push to your fork**
   ```bash
   git push origin feature/your-feature-name
   ```

6. **Create a Pull Request**
   - Describe what your PR does
   - Reference any related issues
   - Include screenshots if UI changes
   - Ensure all tests pass

## Development Guidelines

### Code Style

- Use 4 spaces for indentation (no tabs)
- Follow PSR-12 coding standards where applicable
- Use meaningful variable and function names
- Add comments for complex logic
- Keep functions focused and concise

### Security

- Never commit passwords or sensitive data
- Always use prepared statements for database queries
- Validate and sanitize all user input
- Use `htmlspecialchars()` for output
- Follow principle of least privilege
- Document security considerations

### Testing

Before submitting:
- Test on PHP 8.0, 8.1, 8.2, 8.3, 8.4
- Test with and without open_basedir restrictions
- Test on both Windows and Linux if possible
- Use the debug tools to verify functionality
- Check for PHP errors and warnings

### Documentation

- Update README.md for new features
- Add entries to CHANGES-CA.txt
- Update inline documentation
- Provide examples where helpful

## Areas for Contribution

We welcome contributions in these areas:

### High Priority
- Security improvements
- Bug fixes
- PHP 8.5+ compatibility
- Performance optimization
- Accessibility improvements

### Medium Priority
- UI/UX enhancements
- Additional debug tools
- Documentation improvements
- Test coverage
- Cross-platform compatibility

### Nice to Have
- Internationalization (i18n)
- Themes and customization
- Plugin system
- API for programmatic access
- Mobile responsive improvements

## Questions?

- Open an issue for questions
- Check existing documentation
- Use debug tools for troubleshooting

## License

By contributing, you agree that your contributions will be licensed under the GNU GPL v2 License.

---

**Thank you for contributing to PHP Shell!** 🎉
