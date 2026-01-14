<?php
/**
 * PHP Version Finder
 * Helps identify available PHP versions on the server
 */

$test_password = 'test123'; // Same as test-environment.php
session_start();

if (!isset($_SESSION['test_auth'])) {
    if (isset($_POST['test_password']) && $_POST['test_password'] === $test_password) {
        $_SESSION['test_auth'] = true;
    } else {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>PHP Version Finder - Authentication</title>
            <style>
                body { font-family: monospace; margin: 40px; }
                input[type="password"] { padding: 5px; }
                input[type="submit"] { padding: 5px 15px; }
            </style>
        </head>
        <body>
            <h1>PHP Version Finder - Authentication Required</h1>
            <form method="post">
                <label>Password: <input type="password" name="test_password"></label>
                <input type="submit" value="Login">
            </form>
            <p><small>Default password: test123</small></p>
        </body>
        </html>
        <?php
        exit;
    }
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Version Finder</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, monospace;
            margin: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1 { color: #2c3e50; }
        h2 { color: #3498db; border-bottom: 2px solid #3498db; padding-bottom: 5px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin: 5px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #3498db; color: white; }
        tr:hover { background: #f5f5f5; }
        code { background: #282c34; color: #abb2bf; padding: 2px 6px; border-radius: 3px; font-family: 'Consolas', monospace; }
        pre { background: #282c34; color: #abb2bf; padding: 15px; border-radius: 4px; overflow-x: auto; }
        .logout-btn { float: right; padding: 8px 16px; background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <form method="post" style="margin: 0;">
        <input type="submit" name="logout" value="Logout" class="logout-btn">
    </form>
    <h1>PHP Version Finder</h1>
    <p>Finding all available PHP versions on this server...</p>

    <h2>1. Current PHP Version (Web)</h2>
    <div class="success">
        <strong>This script is running on PHP <?php echo phpversion(); ?></strong>
    </div>

    <h2>2. Available PHP Binaries</h2>
    <?php
    $php_locations = [
        // Common PHP binary locations
        '/usr/bin/php',
        '/usr/bin/php5',
        '/usr/bin/php56',
        '/usr/bin/php5.6',
        '/usr/bin/php7',
        '/usr/bin/php70',
        '/usr/bin/php7.0',
        '/usr/bin/php71',
        '/usr/bin/php7.1',
        '/usr/bin/php72',
        '/usr/bin/php7.2',
        '/usr/bin/php73',
        '/usr/bin/php7.3',
        '/usr/bin/php74',
        '/usr/bin/php7.4',
        '/usr/bin/php8',
        '/usr/bin/php80',
        '/usr/bin/php8.0',
        '/usr/bin/php81',
        '/usr/bin/php8.1',
        '/usr/bin/php82',
        '/usr/bin/php8.2',
        '/usr/bin/php83',
        '/usr/bin/php8.3',
        '/usr/bin/php84',
        '/usr/bin/php8.4',
        '/usr/bin/php85',
        '/usr/bin/php8.5',
        // Plesk locations
        '/opt/plesk/php/5.6/bin/php',
        '/opt/plesk/php/7.0/bin/php',
        '/opt/plesk/php/7.1/bin/php',
        '/opt/plesk/php/7.2/bin/php',
        '/opt/plesk/php/7.3/bin/php',
        '/opt/plesk/php/7.4/bin/php',
        '/opt/plesk/php/8.0/bin/php',
        '/opt/plesk/php/8.1/bin/php',
        '/opt/plesk/php/8.2/bin/php',
        '/opt/plesk/php/8.3/bin/php',
        '/opt/plesk/php/8.4/bin/php',
        '/opt/plesk/php/8.5/bin/php',
        // Other common locations
        '/usr/local/bin/php',
        '/usr/local/bin/php74',
        '/usr/local/bin/php7.4',
        '/usr/local/bin/php80',
        '/usr/local/bin/php8.0',
        '/usr/local/bin/php81',
        '/usr/local/bin/php8.1',
        '/usr/local/bin/php82',
        '/usr/local/bin/php8.2',
        '/usr/local/bin/php83',
        '/usr/local/bin/php8.3',
        '/usr/local/bin/php84',
        '/usr/local/bin/php8.4',
        '/usr/local/bin/php85',
        '/usr/local/bin/php8.5',
    ];

    $found_versions = [];

    echo '<table>';
    echo '<tr><th>Path</th><th>Status</th><th>Version</th></tr>';

    foreach ($php_locations as $path) {
        if (@file_exists($path)) {
            // Try to get version
            $version = 'Unknown';
            $version_output = @shell_exec($path . ' -v 2>&1');
            if ($version_output && preg_match('/PHP ([0-9.]+)/', $version_output, $matches)) {
                $version = $matches[1];
            }

            $found_versions[$path] = $version;

            echo '<tr>';
            echo '<td><code>' . htmlspecialchars($path) . '</code></td>';
            echo '<td><span style="color: green;">✓ Found</span></td>';
            echo '<td><strong>' . htmlspecialchars($version) . '</strong></td>';
            echo '</tr>';
        }
    }

    echo '</table>';

    if (empty($found_versions)) {
        echo '<div class="error">No PHP binaries found in common locations.</div>';
    }
    ?>

    <h2>3. Recommended Configuration</h2>
    <div class="success">
        <?php
        if (!empty($found_versions)) {
            // Find the highest version
            $highest_version = '';
            $highest_path = '';
            foreach ($found_versions as $path => $version) {
                if (version_compare($version, $highest_version, '>')) {
                    $highest_version = $version;
                    $highest_path = $path;
                }
            }

            echo '<p><strong>Highest PHP version found:</strong> PHP ' . htmlspecialchars($highest_version) . '</p>';
            echo '<p><strong>Path:</strong> <code>' . htmlspecialchars($highest_path) . '</code></p>';
            echo '<hr style="margin: 15px 0; border: none; border-top: 1px solid #ddd;">';
            echo '<p><strong>To use this version in phpshell, add this to your config.php:</strong></p>';
            echo '<pre>php-binary = "' . htmlspecialchars($highest_path) . '"</pre>';
        } else {
            echo '<p>No PHP binaries could be detected.</p>';
        }
        ?>
    </div>

    <h2>4. Test Command</h2>
    <p>After configuring phpshell, test with this command:</p>
    <pre>php -v</pre>
    <p>It should show: <strong>PHP <?php echo !empty($highest_version) ? htmlspecialchars($highest_version) : '8.x'; ?></strong></p>

    <hr style="margin: 40px 0;">
    <p style="text-align: center; color: #7f8c8d;">
        <small>PHP Version Finder for phpshell | <?php echo date('Y'); ?></small>
    </p>
</div>
</body>
</html>
