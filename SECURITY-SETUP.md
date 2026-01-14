# PHP Shell 3.0 - Security Setup Guide

**IMPORTANT:** PHP Shell is a powerful tool with direct server access. Without proper security configuration, it poses a **significant security risk**!

## Security Checklist (Before Deployment!)

### 1. Configure IP Whitelist (CRITICAL!)

The .htaccess file contains an IP whitelist. This is the **most important security measure**!

#### Find out your IP address:
```
https://www.whatismyip.com/
```

#### Edit .htaccess (lines 10-18):
```apache
# Remove the comments and enter your IP:
<RequireAll>
    Require ip 203.0.113.45        # Your static IP
    Require ip 192.168.1.0/24      # Your local network (optional)
</RequireAll>
```

**OR** block completely (then access only via VPN/SSH tunnel):
```apache
Require all denied
```

### 2. Enable HTTPS (CRITICAL!)

The .htaccess enforces HTTPS automatically (lines 95-104). Make sure:
- SSL certificate is installed (Let's Encrypt recommended)
- HTTPS works on your server
- HTTP is automatically redirected to HTTPS

### 3. Protect config.php

The .htaccess already blocks direct access to config.php (lines 26-28).

Additionally set file permissions:
```bash
chmod 600 config.php
```

### 4. Secure Debug Tools

**Option A: Block completely (recommended for production)**

In .htaccess (lines 74-76):
```apache
<FilesMatch "^(test-environment|find-php-versions|debug-.*|simple-test)\.php$">
    Require all denied  # Remove the #
</FilesMatch>
```

**Option B: Allow only from your IP**

In .htaccess (lines 84-86):
```apache
<FilesMatch "^(test-environment|find-php-versions|debug-.*|simple-test)\.php$">
    Require ip 203.0.113.45  # Remove the # and enter your IP
</FilesMatch>
```

**Option C: Add HTTP Basic Auth**

1. Create .htpasswd:
```bash
htpasswd -c /absolute/path/.htpasswd debuguser
```

2. In .htaccess (lines 78-82):
```apache
<FilesMatch "^(test-environment|find-php-versions|debug-.*|simple-test)\.php$">
    AuthType Basic
    AuthName "Debug Tools - Restricted Access"
    AuthUserFile /absolute/path/.htpasswd
    Require valid-user
</FilesMatch>
```

**Option D: Delete completely (safest)**
```bash
rm test-environment.php find-php-versions.php debug-*.php simple-test.php
```

### 5. Protect Sessions Directory

```bash
mkdir -p sessions
chmod 700 sessions
```

The .htaccess already blocks access to sessions/ (line 103).

### 6. Change Passwords in Debug Tools

If you keep debug tools, you **must** change the passwords!

In each debug file (e.g. test-environment.php, line 8):
```php
$test_password = 'test123'; // CHANGE THIS!
```

Replace with:
```php
$test_password = 'your-secure-password-here';
```

### 7. Strong PHP Shell Password

1. Open pwhash.php in the browser
2. Generate a hash for a **strong password** (min. 16 characters)
3. Enter it in config.php

**Weak password:**
```
admin / admin123
```

**Strong password:**
```
admin / K$9mP#xL2@vN8qR4!wY7
```

## Advanced Security Measures

### Additional .htaccess Hardening

#### Access only from a specific domain
```apache
<IfModule mod_rewrite.c>
    RewriteCond %{HTTP_REFERER} !^$
    RewriteCond %{HTTP_REFERER} !^https://your-domain.com(/.*)?$ [NC]
    RewriteRule .* - [F,L]
</IfModule>
```

#### Time-based access restriction
```apache
# Accessible only between 9:00 and 17:00
RewriteCond %{TIME_HOUR} !^(09|10|11|12|13|14|15|16)$
RewriteRule .* - [F,L]
```

### Server-side Firewall (if you have root access)

#### UFW (Ubuntu/Debian):
```bash
# Port 22 (SSH) from anywhere
sudo ufw allow 22/tcp

# Port 443 (HTTPS) only from your IP
sudo ufw allow from 203.0.113.45 to any port 443

# Enable
sudo ufw enable
```

#### Fail2Ban for PHP Shell:
```ini
# /etc/fail2ban/jail.local
[phpshell]
enabled = true
port = http,https
filter = phpshell
logpath = /var/log/apache2/access.log
maxretry = 3
bantime = 3600
```

Create filter:
```ini
# /etc/fail2ban/filter.d/phpshell.conf
[Definition]
failregex = ^<HOST> .* "POST /.*phpshell.php.*" 200
ignoreregex =
```

### VPN Tunnel (Highest Security)

Safest: make PHP Shell reachable only via VPN.

1. Install VPN on the server (WireGuard/OpenVPN)
2. Bind PHP Shell only to a local interface
3. .htaccess: `Require all denied`
4. Access only via VPN tunnel

## Security Monitoring

### Monitor Log Files

```bash
# Apache Access Log
tail -f /var/log/apache2/access.log | grep phpshell

# Apache Error Log
tail -f /var/log/apache2/error.log
```

### Suspicious activity:

- **Many failed logins** -> brute force attack
- **Access from unknown IPs** -> compromise
- **Unusual commands** -> misuse
- **Access outside your working hours** -> unauthorized access

### Set up automatic alerts

```bash
# Script: /usr/local/bin/phpshell-monitor.sh
#!/bin/bash
LOGFILE="/var/log/apache2/access.log"
ALERT_EMAIL="your-email@example.com"

tail -f "$LOGFILE" | grep --line-buffered "phpshell.php" | while read line
do
    IP=$(echo "$line" | cut -d' ' -f1)
    if [ "$IP" != "203.0.113.45" ]; then  # Your IP
        echo "Unknown access to PHP Shell: $line" | \
        mail -s "ALERT: PHP Shell Access" "$ALERT_EMAIL"
    fi
done
```

## Incident Response Plan

### If you suspect an attack:

1. **Disable PHP Shell immediately**
```bash
chmod 000 phpshell.php
# or
mv phpshell.php phpshell.php.disabled
```

2. **Check server logs**
```bash
grep "phpshell" /var/log/apache2/access.log > phpshell-access.log
grep "phpshell" /var/log/apache2/error.log > phpshell-error.log
```

3. **Change all passwords**
- PHP Shell password
- FTP/SSH passwords
- Database passwords
- All other credentials

4. **Check system for compromise**
```bash
# Recently changed files
find / -type f -mtime -1 -ls

# Unusual processes
ps aux | grep -v "\["

# Open network connections
netstat -tulpn
```

5. **Send logs to security experts**
6. **Rebuild the server if needed**

## Test Checklist

After configuration, test:

- [ ] Can I log in from my IP? OK
- [ ] Is HTTP automatically redirected to HTTPS? OK
- [ ] Is config.php not directly accessible in the browser? OK
- [ ] Are debug tools protected or deleted? OK
- [ ] Does session handling work? OK
- [ ] Are failed logins limited? OK
- [ ] Is the sessions/ directory protected? OK
- [ ] Do the security headers work? (test with securityheaders.com) OK

## Security Scanners

### Online tools:
- https://securityheaders.com/ - header check
- https://observatory.mozilla.org/ - overall security scan
- https://www.ssllabs.com/ssltest/ - SSL/TLS configuration

### Server-side:
```bash
# Lynis Security Audit
sudo apt install lynis
sudo lynis audit system

# ClamAV Malware Scan
sudo apt install clamav
sudo clamscan -r /var/www/
```

## Emergency Contacts

- **Server administrator**: _______________
- **Hosting support**: _______________
- **Security officer**: _______________

## Uninstallation

If you no longer need PHP Shell:

```bash
# 1. Delete all files
rm -rf /path/to/phpshell/

# 2. Clean up .htaccess (if other entries exist)
# or delete it completely
rm .htaccess

# 3. Clean up sessions
rm -rf sessions/

# 4. Check and archive logs
grep phpshell /var/log/apache2/*.log > phpshell-archive.log
```

---

## IMPORTANT NOTICE

**PHP Shell should be used ONLY temporarily!**

- Install only if SSH is not available
- Use only for maintenance work
- Remove **immediately** after finishing
- **NEVER** leave it installed permanently
- Perform regular security audits

---

**Questions about security:** Read [SECURITY.md](SECURITY.md) and consult a security expert!
