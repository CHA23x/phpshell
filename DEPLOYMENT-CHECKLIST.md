# PHP Shell 3.0 - Deployment Checklist

Use this checklist to ensure that PHP Shell is securely configured before deploying it to your server.

## 📋 Before Upload

- [ ] **All files prepared locally**
  - [ ] config.php configured with a strong password
  - [ ] .htaccess adapted with IP whitelist
  - [ ] Debug tool passwords changed (or files deleted)

- [ ] **Documentation read**
  - [ ] SECURITY-SETUP.md read completely
  - [ ] SECURITY.md understood
  - [ ] QUICKSTART.md reviewed

- [ ] **Decisions made**
  - [ ] Do I need debug tools? (If no → delete!)
  - [ ] Do I have a static IP? (If yes → whitelist!)
  - [ ] Is HTTPS available? (Must be!)

## 🚀 Upload and Configuration

### Step 1: Upload files

```bash
# Upload all files via FTP/SFTP EXCEPT:
- config.php (comes later with correct credentials)
- phpshell-2.6-original.php (not needed)
- .git/ (if present - do not upload!)
```

### Schritt 2: Berechtigungen setzen

```bash
# Via SSH auf dem Server:
cd /pfad/zu/phpshell/

# Verzeichnis-Berechtigungen
chmod 755 .
mkdir -p sessions
chmod 700 sessions

# PHP-Dateien
chmod 644 *.php
chmod 644 .htaccess

# config.php kommt als nächstes
```

### Schritt 3: config.php konfigurieren und hochladen

1. **Lokal pwhash.php öffnen** (oder auf Server via HTTPS)
2. **Starkes Passwort generieren** (min. 16 Zeichen, Zahlen, Sonderzeichen)
3. **config.php bearbeiten:**
   ```ini
   [users]
   ihr-username = "$2y$10$GENERIERTER_HASH_HIER"

   [settings]
   home-directory = ".."
   php-binary = "/usr/local/php84/bin/php"  ; optional
   ```
4. **config.php hochladen**
5. **Berechtigungen setzen:**
   ```bash
   chmod 600 config.php
   ```

### Schritt 4: .htaccess konfigurieren

1. **Ihre IP-Adresse ermitteln:** https://www.whatismyip.com/

2. **.htaccess bearbeiten (Zeile 10-15):**
   ```apache
   <RequireAll>
       Require ip 203.0.113.45  # Ihre IP hier eintragen!
   </RequireAll>
   ```

3. **Debug-Tools schützen (Zeile 74-87):**

   **Option A - Komplett blockieren (empfohlen):**
   ```apache
   <FilesMatch "^(test-environment|find-php-versions|debug-.*|simple-test)\.php$">
       Require all denied
   </FilesMatch>
   ```

   **Option B - Nur von Ihrer IP:**
   ```apache
   <FilesMatch "^(test-environment|find-php-versions|debug-.*|simple-test)\.php$">
       Require ip 203.0.113.45
   </FilesMatch>
   ```

### Schritt 5: HTTPS prüfen

- [ ] Server hat gültiges SSL-Zertifikat
- [ ] HTTPS funktioniert ohne Fehler
- [ ] HTTP wird automatisch zu HTTPS umgeleitet (durch .htaccess)

**Test:** `http://ihre-domain.de/phpshell/` sollte zu `https://...` umleiten

### Schritt 6: Erster Test

1. **Browser öffnen:** `https://ihre-domain.de/phpshell/`
2. **Login testen** mit Ihren Credentials
3. **Einfachen Befehl ausführen:** `pwd` oder `ls -la`
4. **Navigation testen:** In Verzeichnisse wechseln

## ✅ Sicherheits-Tests

### Test 1: IP-Whitelist funktioniert?

**Von anderer IP/VPN aus testen:**
- Versuch, phpshell.php zu öffnen → Sollte **403 Forbidden** zeigen
- Falls nicht: .htaccess Whitelist nicht aktiv!

### Test 2: config.php geschützt?

**Im Browser öffnen:** `https://ihre-domain.de/phpshell/config.php`
- Sollte **403 Forbidden** zeigen
- Falls Dateiinhalt sichtbar: **KRITISCH - SOFORT FIXEN!**

### Test 3: Sessions-Verzeichnis geschützt?

**Im Browser öffnen:** `https://ihre-domain.de/phpshell/sessions/`
- Sollte **403 Forbidden** zeigen
- Falls Verzeichnisliste: **KRITISCH - SOFORT FIXEN!**

### Test 4: Debug-Tools geschützt?

**Im Browser öffnen:** `https://ihre-domain.de/phpshell/test-environment.php`
- Option A: **403 Forbidden** (wenn blockiert) ✓
- Option B: Passwort-Abfrage (wenn geschützt) ✓
- **NIEMALS:** Direkter Zugriff ohne Schutz! ✗

### Test 5: HTTPS erzwungen?

**HTTP-URL testen:** `http://ihre-domain.de/phpshell/` (ohne S)
- Sollte automatisch zu HTTPS umleiten
- Falls nicht: mod_rewrite nicht aktiv oder .htaccess wird ignoriert

### Test 6: Security Headers aktiv?

**Online testen:** https://securityheaders.com/
- URL eingeben: `https://ihre-domain.de/phpshell/phpshell.php`
- Mindestens "C" oder besser erreichen
- X-Frame-Options, X-Content-Type-Options sollten gesetzt sein

### Test 7: Login Rate Limiting

**5x falsches Passwort eingeben**
- Nach 3-5 Versuchen: Temporäre Sperre (einige Minuten)
- Falls keine Sperre: Rate Limiting funktioniert nicht (prüfen Sie flock Support)

## 🔍 Post-Deployment Monitoring

### Erste 24 Stunden

- [ ] **Logs überwachen:**
  ```bash
  tail -f /var/log/apache2/access.log | grep phpshell
  ```

- [ ] **Auf verdächtige IPs achten:**
  - Zugriffe aus unbekannten Ländern
  - Viele 403 Fehler (Angriffs-Versuche)
  - Viele fehlgeschlagene Logins

- [ ] **Session-Dateien prüfen:**
  ```bash
  ls -la sessions/
  # Sollten nur Ihre Sessions sein
  ```

### Wöchentlich

- [ ] Logs auf Anomalien prüfen
- [ ] Keine unbekannten Session-Dateien
- [ ] Keine neuen Dateien im phpshell-Verzeichnis
- [ ] Passwort ändern (alle 1-2 Wochen)

## 🚨 Notfall-Prozedur

Wenn Sie vermuten, dass PHP Shell kompromittiert wurde:

```bash
# 1. SOFORT DEAKTIVIEREN
chmod 000 phpshell.php
# oder
mv phpshell.php phpshell.php.DISABLED

# 2. Logs sichern
cp /var/log/apache2/access.log phpshell-incident-$(date +%Y%m%d).log

# 3. Alle Sessions löschen
rm -f sessions/*

# 4. Alle Passwörter ändern
# - PHP Shell
# - FTP/SSH
# - Datenbank
# - Alle anderen Server-Zugänge

# 5. System-Check durchführen
find /var/www -type f -mtime -1  # Kürzlich geänderte Dateien
ps aux | grep -v "^\["          # Verdächtige Prozesse
netstat -tulpn                   # Offene Verbindungen

# 6. Ggf. Sicherheitsexperten kontaktieren
```

## 📊 Wartung

### Nach jedem Einsatz

- [ ] Ausloggen (nicht nur Browser schließen!)
- [ ] Session-Dateien prüfen und ggf. löschen
- [ ] Logs auf Anomalien überprüfen

### Nach Abschluss der Wartungsarbeiten

**WICHTIG: PHP Shell entfernen!**

```bash
# 1. Backup der Logs
grep phpshell /var/log/apache2/*.log > phpshell-archive.log

# 2. Alle Dateien löschen
rm -rf /pfad/zu/phpshell/

# 3. Prüfen, dass alles weg ist
ls -la /pfad/zu/phpshell/  # Sollte "not found" sein

# 4. .htaccess aufräumen (falls in parent-Verzeichnis)
# Entfernen Sie phpshell-spezifische Regeln
```

## 📱 Kontakt-Liste

Für den Notfall vorbereiten:

- **Server-Administrator:** _______________________
- **Hosting-Support:** _______________________
- **Ihre Telefonnummer:** _______________________
- **Alternative Kontakt-Email:** _______________________

## ✨ Best Practices

### DO's ✅

- ✅ Nur über HTTPS verwenden
- ✅ Starke Passwörter (16+ Zeichen)
- ✅ IP-Whitelist konfigurieren
- ✅ Regelmäßig Logs prüfen
- ✅ Nach Verwendung entfernen
- ✅ Passwörter regelmäßig ändern
- ✅ Nur für temporäre Wartung verwenden

### DON'Ts ❌

- ❌ Über HTTP verwenden (unverschlüsselt)
- ❌ Schwache Passwörter (admin/123456)
- ❌ Ohne IP-Whitelist betreiben
- ❌ Dauerhaft installiert lassen
- ❌ Debug-Tools ohne Schutz lassen
- ❌ config.php im Browser aufrufbar lassen
- ❌ Sessions-Verzeichnis offen lassen
- ❌ Vergessen zu entfernen nach Gebrauch

## 🎓 Schulung

Stellen Sie sicher, dass alle Benutzer wissen:

1. **Wie man sich sicher anmeldet** (HTTPS, richtiges Passwort)
2. **Welche Befehle sicher sind** (keine gefährlichen rm -rf / etc.)
3. **Wie man sich richtig abmeldet** (Logout-Button, nicht nur Browser schließen)
4. **Was bei Problemen zu tun ist** (Notfall-Kontakte)
5. **Dass PHP Shell temporär ist** (nach Gebrauch entfernen!)

## 📄 Dokumentation aufbewahren

Speichern Sie diese Dateien extern:

- [ ] SECURITY-SETUP.md
- [ ] Dieser DEPLOYMENT-CHECKLIST.md
- [ ] Ihre config.php (ohne Passwort-Hash!)
- [ ] Ihre .htaccess-Konfiguration
- [ ] Notfall-Kontakte
- [ ] Zugriffs-Logs vom letzten Einsatz

---

**Letzte Erinnerung:** PHP Shell ist ein **mächtiges Werkzeug** mit **großer Verantwortung**.

Verwenden Sie es nur, wenn unbedingt nötig, und entfernen Sie es sofort nach Abschluss der Arbeiten!

Bei Unsicherheiten: Konsultieren Sie einen Sicherheitsexperten!
