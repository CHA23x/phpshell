# Security Policy

## Supported Versions

| Version | Supported          |
| ------- | ------------------ |
| 3.0.x   | :white_check_mark: |
| 2.6.x   | :x:                |
| < 2.6   | :x:                |

## Security Considerations

**⚠️ CRITICAL WARNING:** PHP Shell is a powerful administrative tool that provides direct shell access to your server. Improper use or configuration can lead to severe security vulnerabilities.

### Before Deployment

1. **Never deploy to production** without proper security measures
2. **Always use HTTPS** - Never use over unencrypted HTTP connections
3. **Strong authentication** - Use complex, unique passwords
4. **Restrict access** - Use IP whitelisting or additional authentication layers
5. **Regular updates** - Keep PHP and server software up to date
6. **Remove when done** - Don't leave PHP Shell deployed permanently

### Authentication

- PHP Shell uses password_hash()/password_verify() for secure password storage
- Passwords are never stored in plain text
- Use the included `pwhash.php` utility to generate secure password hashes
- Default credentials are **disabled** - you must configure authentication

### Access Control

Consider implementing additional security layers:

```apache
# Apache .htaccess example - IP whitelist
Order Deny,Allow
Deny from all
Allow from 192.168.1.0/24
Allow from your.static.ip.address
```

### Session Security

- Sessions are stored server-side in the `sessions/` directory
- Configure session timeout appropriately
- Session cookies should be marked as Secure and HttpOnly
- CSRF protection is implemented for all forms

### Rate Limiting

- Failed login attempts are rate-limited
- Login rate limiter uses file-based storage with flock()
- May not work correctly on FAT or some networked filesystems

### File Permissions

Recommended permissions:
- PHP files: 644 (read/write owner, read others)
- Config file: 600 (read/write owner only)
- Sessions directory: 700 (owner access only)
- Executable scripts: 755 (if needed)

### open_basedir Restrictions

PHP Shell 3.0 is compatible with open_basedir restrictions:
- Respects server-imposed directory access limitations
- Uses error suppression for filesystem operations
- Custom error handler ignores open_basedir warnings

However, open_basedir is **NOT** a substitute for proper authentication and access control.

### Debug Tools Security

Version 3.0 includes debug tools (test-environment.php, etc.) that are:
- Password-protected (default: `test123`)
- **Must change default passwords before deployment**
- Should be **deleted or moved** outside web root after debugging

### Known Limitations

1. **Command Execution**: All executed commands run with web server user privileges
2. **No Sandboxing**: Commands have full access within filesystem permissions
3. **Time Limits**: PHP scripts may have execution time limits (default 30s)
4. **Interactive Programs**: Cannot run programs requiring user input (vim, top, etc.)
5. **Graphical Programs**: Cannot run GUI applications

### What PHP Shell Cannot Protect Against

- **Compromised server** - If the server is already compromised, PHP Shell won't help
- **Weak passwords** - Use strong, unique passwords
- **Unpatched vulnerabilities** - Keep all software updated
- **Social engineering** - Train users on security awareness
- **Physical access** - Secure physical access to servers

## Reporting a Vulnerability

If you discover a security vulnerability in PHP Shell, please report it responsibly:

1. **Do NOT** open a public issue on GitHub
2. **Email** the maintainer directly with details:
   - Description of the vulnerability
   - Steps to reproduce
   - Potential impact
   - Suggested fix (if any)

3. **Allow time** for the issue to be fixed before public disclosure
4. **Coordinated disclosure** - Work with maintainers on disclosure timeline

### What to Report

Please report:
- Authentication bypasses
- Command injection vulnerabilities
- Path traversal issues
- XSS or CSRF vulnerabilities
- Privilege escalation issues
- Information disclosure vulnerabilities

### What Not to Report

Please don't report:
- Issues requiring physical access to the server
- Social engineering scenarios
- Issues in third-party dependencies (report to them)
- Theoretical vulnerabilities without proof of concept

## Security Best Practices

### Deployment Checklist

- [ ] HTTPS is enabled and enforced
- [ ] Strong passwords are configured
- [ ] IP whitelisting is implemented (if possible)
- [ ] File permissions are set correctly
- [ ] Debug tools are removed or secured
- [ ] Session directory is protected
- [ ] Server software is up to date
- [ ] PHP error reporting is configured appropriately
- [ ] Access logs are monitored
- [ ] Backup authentication method is available

### Monitoring

Monitor for suspicious activity:
- Failed login attempts
- Unusual command execution patterns
- File system changes
- Network connections from web server
- CPU/memory usage spikes

### Incident Response

If you suspect compromise:
1. **Disconnect** the server from the network immediately
2. **Preserve** logs and evidence
3. **Investigate** the extent of compromise
4. **Remediate** by removing PHP Shell and patching vulnerabilities
5. **Review** all system changes and file modifications
6. **Update** all passwords and credentials
7. **Monitor** for continued suspicious activity

## Additional Resources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Best Practices](https://www.php.net/manual/en/security.php)
- [CIS Benchmarks](https://www.cisecurity.org/cis-benchmarks/)

## Disclaimer

PHP Shell is provided "as is" without warranty of any kind. The authors are not responsible for any damage or security breaches resulting from the use or misuse of this software. Use at your own risk.

Users are responsible for:
- Proper configuration and security
- Compliance with applicable laws and regulations
- Authorization to access and modify systems
- Securing their installations
- Monitoring for security issues

---

**Remember:** With great power comes great responsibility. Use PHP Shell wisely and securely.
