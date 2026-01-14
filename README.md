# PHP Shell 3.0

A modern, feature-rich web-based shell for server administration and maintenance.

![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-blue)
![License](https://img.shields.io/badge/license-GPL--2.0-green)
![Version](https://img.shields.io/badge/version-3.0-brightgreen)

## 🌟 What's New in Version 3.0

PHP Shell 3.0 is a modernized version of the classic PHP Shell 2.6, featuring:

- ✅ **PHP 8.4/8.5 Support** - Full compatibility with modern PHP versions
- ✅ **Modern UI** - Dark terminal theme with improved UX
- ✅ **Enhanced Navigation** - Fixed navigation bugs and improved path handling
- ✅ **open_basedir Compatible** - Works seamlessly with restricted hosting environments
- ✅ **Debug Tools Suite** - Comprehensive troubleshooting tools included
- ✅ **Cross-Platform** - Improved Windows/Unix path handling
- ✅ **Security Enhancements** - Updated CSRF protection and error handling

## 📖 About PHP Shell

PHP Shell is a web-based shell wrapped in a PHP script that allows you to execute arbitrary shell commands or browse the filesystem on your remote webserver. This tool is invaluable for server administration when SSH access is unavailable or restricted.

### Use Cases

- Server maintenance and administration
- File management (upload, download, edit)
- Quick command execution
- Debugging server issues
- Managing files that need web server permissions

## 🚀 Quick Start

**New to PHP Shell?** Check out the [Quick Start Guide](QUICKSTART.md) for detailed step-by-step instructions!

### Prerequisites

- PHP 8.0 or higher (PHP 8.4+ recommended)
- Web server (Apache, Nginx, etc.)
- Shell access capability on the server

### Installation in 5 Steps

1. **Download and Extract**
   ```bash
   git clone https://github.com/yourusername/phpshell.git
   cd phpshell
   ```

2. **Generate Password Hash**
   - Open `pwhash.php` in your browser
   - Generate a password hash for your user

3. **Edit config.php**
   - Add your username and password hash to the `[users]` section
   - Optionally configure PHP 8.4 binary path

4. **Set Permissions**
   ```bash
   chmod 600 config.php
   mkdir -p sessions && chmod 700 sessions
   ```

5. **Configure Security (.htaccess)**
   - Edit `.htaccess` and configure IP whitelist
   - Protect or remove debug tools
   - **Read [SECURITY-SETUP.md](SECURITY-SETUP.md) first!**

6. **Launch PHP Shell**
   - Open `phpshell.php` in your browser
   - Login with your credentials

For detailed instructions, troubleshooting, and examples, see [QUICKSTART.md](QUICKSTART.md).

**⚠️ CRITICAL:** Before deploying, read [SECURITY-SETUP.md](SECURITY-SETUP.md) for proper security configuration!

## 📚 Documentation

- **[QUICKSTART.md](QUICKSTART.md)** - Quick start guide (5 minutes setup!)
- **[SECURITY-SETUP.md](SECURITY-SETUP.md)** - 🔒 Security configuration guide (READ THIS FIRST!)
- **[README.txt](README.txt)** - General information and usage guide
- **[INSTALL](INSTALL)** - Detailed installation instructions
- **[SECURITY](SECURITY)** - Important security considerations
- **[SECURITY.md](SECURITY.md)** - GitHub security policy
- **[CHANGES-CA.txt](CHANGES-CA.txt)** - Version 3.0 detailed changelog
- **[CHANGELOG.md](CHANGELOG.md)** - Version history
- **[AUTHORS](AUTHORS)** - Contributors and credits
- **[CONTRIBUTING.md](CONTRIBUTING.md)** - Contribution guidelines

## 🛠️ Features

### Core Functionality

- **Interactive Shell** - Execute shell commands with real-time output
- **File Browser** - Navigate directories via clickable paths
- **File Editor** - Built-in text editor for quick file modifications
- **File Operations** - Download, upload, compress/decompress files
- **Command History** - Arrow keys for command history navigation
- **Session Management** - Persistent working directory and command history

### Built-in Commands

PHP Shell includes these internal commands:

- `ps_download` - Download files from server
- `ps_editor` - Edit files directly in browser
- `ps_ls` / `ps_dir` - List directory contents
- `ps_pwd` - Print working directory
- `ps_mkdir` / `ps_rmdir` - Create/remove directories
- `ps_rm` / `ps_del` - Delete files
- `ps_gzip` / `ps_gunzip` - Compress/decompress with gzip
- `ps_bzip2` / `ps_bunzip2` - Compress/decompress with bzip2
- `ps_history` - Show command history
- `ps_clear` - Clear terminal output
- `ps_help` - Display help information

### Debug Tools

Version 3.0 includes comprehensive debug tools (password-protected):

1. **test-environment.php** - Server environment analysis
2. **find-php-versions.php** - PHP version detection
3. **debug-command.php** - Command execution testing
4. **simple-test.php** - Quick functionality tests
5. **debug-runcommand.php** - Command string analysis
6. **debug-post.php** - Form submission testing
7. **debug-phpshell.php** - Full debug mode

## 🔒 Security

**⚠️ IMPORTANT:** PHP Shell is a powerful tool that can execute arbitrary commands on your server. Please take security seriously:

- ✅ **Always use HTTPS** - Never use over unencrypted connections
- ✅ **Strong passwords** - Use complex, unique passwords
- ✅ **Restrict access** - Use IP whitelisting or additional authentication
- ✅ **Regular updates** - Keep PHP and server software updated
- ✅ **Monitor usage** - Check logs regularly for suspicious activity
- ✅ **Remove when not needed** - Don't leave PHP Shell deployed permanently

Read the full [SECURITY](view-doc.php?file=SECURITY) documentation before deployment.

## 🆚 PHP Shell 3.0 vs 2.6

| Feature | PHP Shell 2.6 | PHP Shell 3.0 |
|---------|---------------|---------------|
| PHP 8.4/8.5 Support | ❌ | ✅ |
| Modern UI | ❌ | ✅ |
| open_basedir Compatible | Partial | ✅ Full |
| Debug Tools | ❌ | ✅ 7 tools |
| Navigation Bugs | Present | ✅ Fixed |
| Cross-Platform Paths | Limited | ✅ Enhanced |
| Documentation | Basic | ✅ Comprehensive |

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

### Development

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

PHP Shell 3.0 is licensed under the GNU General Public License v2.0.

- Original PHP Shell: Copyright © 2000-2020 the Phpshell-team
- Version 3.0 modifications: Copyright © 2026 Christian Ammer

See [COPYING](view-doc.php?file=COPYING) for the full license text.

## 🙏 Credits

### Original Authors

- Martin Geisler - Original author
- Wolfgang Dautermann - Current maintainer (v2.6)

### Contributors

PHP Shell has been improved by many contributors over the years. See [AUTHORS](view-doc.php?file=AUTHORS) for the complete list.

### Version 3.0 Author

**Christian Ammer** (2026)
- PHP 8.4/8.5 compatibility
- Modern UI redesign
- Bug fixes and enhancements
- Debug tools suite
- Comprehensive documentation

## 🔗 Links

- **Original Project**: [PHP Shell on SourceForge](http://phpshell.sourceforge.net/)
- **Documentation**: [Full Documentation](README.txt)
- **License**: [GNU GPL v2](COPYING)
- **Security Policy**: [SECURITY.md](SECURITY.md)
- **Changelog**: [CHANGELOG.md](CHANGELOG.md)

## ⚠️ Disclaimer

This software is provided "as is" without warranty of any kind. Use at your own risk. The authors are not responsible for any damage caused by the use or misuse of this software.

## 🐛 Bug Reports

Found a bug? Please open an issue on GitHub with:
- PHP version
- Server environment
- Steps to reproduce
- Expected vs actual behavior

## 💡 Support

For support:
1. Check the [documentation](README.txt)
2. Use the debug tools to diagnose issues
3. Open an issue on GitHub
4. Read the [SECURITY](SECURITY) guide

---

**Made with ❤️ by the PHP Shell community**
