# PHP Shell 3.0 - Quick Start Guide

Get PHP Shell up and running in 5 minutes!

## Prerequisites

- Web server (Apache, Nginx, etc.)
- PHP 8.0 or higher (PHP 8.4+ recommended)
- Shell access enabled on server

## Installation Steps

### 1. Download and Extract

```bash
git clone https://github.com/yourusername/phpshell.git
cd phpshell
```

Or download and extract the ZIP file to your web server.

### 2. Generate Password Hash

Open your browser and navigate to:
```
https://yourdomain.com/phpshell/pwhash.php
```

1. Enter your desired username (letters and numbers only, must start with letter)
2. Enter a strong password
3. Click "Update"
4. Copy the generated line (looks like: `username = "$2y$10$..."`)

### 3. Configure Authentication

Edit `config.php` and add your user in the `[users]` section:

```ini
[users]
; Add your username and password hash here:
admin = "$2y$10$abcdefghijklmnopqrstuvwxyz1234567890"
```

Replace `admin` with your username and the hash with the one generated in step 2.

### 4. Optional: Configure PHP 8.4 Path

If you want PHP commands to use PHP 8.4+ by default, add this to `config.php` in the `[settings]` section:

```ini
[settings]
; Path to PHP 8.4 binary (optional)
php-binary = "/usr/local/php84/bin/php"
```

To find available PHP versions on your server, use:
```
https://yourdomain.com/phpshell/find-php-versions.php
```

### 5. Set File Permissions

```bash
# Make config readable only by owner
chmod 600 config.php

# Create sessions directory if it doesn't exist
mkdir -p sessions
chmod 700 sessions

# Ensure PHP files are readable
chmod 644 *.php
```

### 6. Launch PHP Shell

Navigate to:
```
https://yourdomain.com/phpshell/phpshell.php
```

Or use the landing page:
```
https://yourdomain.com/phpshell/
```

Login with your username and password!

## First Commands to Try

Once logged in, try these commands:

```bash
# Check PHP version
php -v

# List files
ls -la

# Show current directory
pwd

# Check disk space
df -h

# Show system info
uname -a
```

## Built-in Commands

PHP Shell includes these internal commands (use without shell):

- `ps_ls` or `ps_dir` - List directory contents
- `ps_pwd` - Print working directory
- `ps_mkdir <dir>` - Create directory
- `ps_rmdir <dir>` - Remove directory
- `ps_rm <file>` or `ps_del <file>` - Delete file
- `ps_editor <file>` - Edit file in browser
- `ps_download <file>` - Download file
- `ps_gzip <file>` - Compress file with gzip
- `ps_gunzip <file>` - Decompress gzip file
- `ps_bzip2 <file>` - Compress file with bzip2
- `ps_bunzip2 <file>` - Decompress bzip2 file
- `ps_history` - Show command history
- `ps_clear` - Clear terminal output
- `ps_help` - Show help
- `ps_logout` or `ps_exit` - Logout

## Troubleshooting

### Problem: Can't login / CSRF token error

**Solution**: Clear your browser cookies and try again.

### Problem: Commands don't execute / No output

1. Check that shell execution is enabled on your server
2. Use debug tool: `https://yourdomain.com/phpshell/simple-test.php`
3. Check debug-command.php to test different execution methods

### Problem: Can't navigate to certain directories

Your server may have `open_basedir` restrictions. Use the test tool:
```
https://yourdomain.com/phpshell/test-environment.php
```

This will show which directories you have access to.

### Problem: PHP commands use old PHP version

Configure the `php-binary` setting in config.php (see step 4 above).

### Problem: Getting "Fatal Error" messages

1. Check if it's an `open_basedir` restriction (these are usually handled automatically)
2. Use `debug-phpshell.php` instead of `phpshell.php` to see detailed error messages
3. Check the PHP error log on your server

## Debug Tools

PHP Shell 3.0 includes comprehensive debug tools (password: `test123` by default):

| Tool | Purpose |
|------|---------|
| **test-environment.php** | Analyze server environment and restrictions |
| **find-php-versions.php** | Find available PHP versions |
| **simple-test.php** | Quick functionality tests |
| **debug-command.php** | Test command execution methods |
| **debug-runcommand.php** | Show command string being built |
| **debug-post.php** | Test form submission |
| **debug-phpshell.php** | Run PHP Shell with full debug output |

**IMPORTANT**: Change the password in each debug file before use!

Edit each file and change this line:
```php
$test_password = 'test123'; // Change this!
```

## Security Checklist

Before using PHP Shell in production:

- [ ] HTTPS is enabled and enforced
- [ ] Strong passwords are configured
- [ ] IP whitelisting is implemented (if possible)
- [ ] File permissions are set correctly (600 for config.php)
- [ ] Debug tool passwords are changed
- [ ] Session directory is protected (700 permissions)
- [ ] Server software is up to date
- [ ] You've read [SECURITY.md](SECURITY.md)

## Next Steps

- Read the full [README.txt](README.txt) for detailed information
- Review [SECURITY.md](SECURITY.md) for security best practices
- Check [INSTALL](INSTALL) for advanced configuration options
- Explore the debug tools to understand your server environment

## Common Use Cases

### Upload and Extract Large Archive

```bash
# After uploading archive via web interface or FTP
cd /path/to/uploads
ls -lh myarchive.tar.gz
tar -xzf myarchive.tar.gz
ls -la
```

### Change File Permissions

```bash
chmod 755 script.sh
chmod 644 config.ini
```

### Find Files

```bash
find . -name "*.log"
find . -type f -mtime -7  # Files modified in last 7 days
```

### Check Disk Usage

```bash
du -sh *  # Size of each item in current directory
df -h     # Disk space on all partitions
```

### Process Management

```bash
ps aux | grep php
top -n 1  # One-time snapshot
```

### Text Processing

```bash
grep "error" logfile.txt
tail -n 50 logfile.txt
head -n 20 config.txt
```

## Getting Help

- **Documentation**: See [README.txt](README.txt)
- **Security**: Read [SECURITY.md](SECURITY.md)
- **Issues**: Open an issue on GitHub
- **Debug Tools**: Use the included debug tools to diagnose problems

## Uninstallation

To remove PHP Shell:

1. Backup any important data
2. Delete all PHP Shell files from your web server
3. Remove the sessions directory
4. Clear any saved passwords from your browser

---

**Ready to go?** Navigate to `phpshell.php` and start managing your server!

For advanced features and configuration, see [INSTALL](INSTALL) and [README.txt](README.txt).
