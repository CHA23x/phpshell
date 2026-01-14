<?php
/**
 * Debug the runcommand function
 */

// Load config
$ini = parse_ini_file('config.php', true);

// Set basedir
$basedir = getcwd();

// Set rows and columns
$rows = 24;
$columns = 80;

echo "<h1>Debug runcommand()</h1>";

// Simulate what runcommand does
$cmd = "ls -la";  // Test command

echo "<h2>Building Command String</h2>";

$extra_env =
    "export ROWS=$rows\n".
    "export COLUMNS=$columns\n".
    "export HOME=\"" . $basedir . "\"\n";

echo "<h3>1. Environment Variables:</h3>";
echo "<pre>" . htmlspecialchars($extra_env) . "</pre>";

// Determine PHP binary to use
$php_binary = '';

// First check if user configured a specific PHP binary in config.php
if (isset($ini['settings']['php-binary']) && !empty($ini['settings']['php-binary'])) {
    if (@file_exists($ini['settings']['php-binary'])) {
        $php_binary = $ini['settings']['php-binary'];
    }
}

// If not configured, auto-detect PHP 8.4 or 8.5 in common locations
if (empty($php_binary)) {
    $php_paths = [
        '/usr/local/php84/bin/php',
        '/usr/local/php85/bin/php',
        '/usr/bin/php85',
        '/usr/bin/php8.5',
        '/usr/bin/php84',
        '/usr/bin/php8.4',
        '/opt/plesk/php/8.5/bin/php',
        '/opt/plesk/php/8.4/bin/php',
        '/usr/local/bin/php85',
        '/usr/local/bin/php8.5',
        '/usr/local/bin/php84',
        '/usr/local/bin/php8.4'
    ];

    foreach ($php_paths as $path) {
        if (@file_exists($path)) {
            $php_binary = $path;
            break;
        }
    }
}

echo "<h3>2. PHP Binary Detection:</h3>";
if ($php_binary) {
    echo "Found: <code>" . htmlspecialchars($php_binary) . "</code><br>";
    $php_bin_dir = dirname($php_binary);
    $extra_env .= "export PATH=\"$php_bin_dir:\$PATH\"\n";
    echo "Added to PATH: <code>" . htmlspecialchars($php_bin_dir) . "</code><br>";
} else {
    echo "No PHP 8.4+ binary found<br>";
}

echo "<h3>3. Updated Environment:</h3>";
echo "<pre>" . htmlspecialchars($extra_env) . "</pre>";

$aliases = '';
if (isset($ini['aliases']) && is_array($ini['aliases'])) {
    foreach ($ini['aliases'] as $al => $expansion) {
        $aliases .= "alias $al=".escapeshellarg($expansion)."\n";
    }
}

// Add PHP alias to point to the detected/configured PHP binary
if ($php_binary) {
    $aliases .= "alias php='$php_binary'\n";
}

echo "<h3>4. Aliases:</h3>";
if (!empty($aliases)) {
    echo "<pre>" . htmlspecialchars($aliases) . "</pre>";
} else {
    echo "No aliases defined<br>";
}

$command =
    $extra_env.
    $aliases.
    $cmd." \n".   # extra space in case the command ends in \
    "pwd >&9\n";

echo "<h3>5. Final Command String:</h3>";
echo "<pre>" . htmlspecialchars($command) . "</pre>";

echo "<h3>6. Command Length:</h3>";
echo "Length: " . strlen($command) . " bytes<br>";

echo "<h3>7. Test Execution:</h3>";
echo "Executing command via shell_exec...<br>";
$test_result = shell_exec($command . " 2>&1");
echo "<pre>" . htmlspecialchars($test_result) . "</pre>";
?>
