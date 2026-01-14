<?php
/**
 * PHP Environment Test Script for phpshell debugging
 * This script tests directory navigation and open_basedir restrictions
 */

// Prevent direct access from web if not authenticated
$test_password = 'test123'; // Change this!
session_start();

if (!isset($_SESSION['test_auth'])) {
    if (isset($_POST['test_password']) && $_POST['test_password'] === $test_password) {
        $_SESSION['test_auth'] = true;
    } else {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <title>Environment Test - Authentication</title>
            <style>
                body { font-family: monospace; margin: 40px; }
                input[type="password"] { padding: 5px; }
                input[type="submit"] { padding: 5px 15px; }
            </style>
        </head>
        <body>
            <h1>Environment Test - Authentication Required</h1>
            <form method="post">
                <label>Password: <input type="password" name="test_password"></label>
                <input type="submit" value="Login">
            </form>
            <p><small>Default password: test123 (change in script!)</small></p>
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
    <title>PHP Environment Test Results</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, monospace;
            margin: 20px;
            background: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1 { color: #2c3e50; }
        h2 {
            color: #3498db;
            border-bottom: 2px solid #3498db;
            padding-bottom: 5px;
            margin-top: 30px;
        }
        .info-box {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 4px;
            margin: 10px 0;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin: 5px 0;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin: 5px 0;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 4px;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #3498db;
            color: white;
        }
        tr:hover {
            background: #f5f5f5;
        }
        code {
            background: #282c34;
            color: #abb2bf;
            padding: 2px 6px;
            border-radius: 3px;
            font-family: 'Consolas', 'Monaco', monospace;
        }
        pre {
            background: #282c34;
            color: #abb2bf;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
            white-space: pre-wrap;
        }
        .logout-btn {
            float: right;
            padding: 8px 16px;
            background: #e74c3c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="container">
    <form method="post" style="margin: 0;">
        <input type="submit" name="logout" value="Logout" class="logout-btn">
    </form>
    <h1>PHP Environment Test Results</h1>
    <p>Generated: <?php echo date('Y-m-d H:i:s'); ?></p>

    <h2>1. Basic PHP Information</h2>
    <div class="info-box">
        <table>
            <tr><th>Setting</th><th>Value</th></tr>
            <tr><td>PHP Version</td><td><?php echo phpversion(); ?></td></tr>
            <tr><td>Server Software</td><td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td></tr>
            <tr><td>PHP SAPI</td><td><?php echo php_sapi_name(); ?></td></tr>
            <tr><td>Document Root</td><td><?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Not set'; ?></td></tr>
            <tr><td>Script Filename</td><td><?php echo __FILE__; ?></td></tr>
            <tr><td>Current Working Dir (getcwd)</td><td><?php echo getcwd(); ?></td></tr>
            <tr><td>Script Directory (dirname)</td><td><?php echo dirname(__FILE__); ?></td></tr>
        </table>
    </div>

    <h2>2. open_basedir Configuration</h2>
    <?php
    $open_basedir = ini_get('open_basedir');
    if (empty($open_basedir)) {
        echo '<div class="success">✓ open_basedir is NOT set (no restrictions)</div>';
    } else {
        echo '<div class="warning">⚠ open_basedir IS set (restrictions active)</div>';
        echo '<div class="info-box">';
        echo '<strong>Allowed paths:</strong><br>';
        $paths = explode(PATH_SEPARATOR, $open_basedir);
        echo '<ul>';
        foreach ($paths as $path) {
            echo '<li><code>' . htmlspecialchars($path) . '</code></li>';
        }
        echo '</ul>';
        echo '</div>';
    }
    ?>

    <h2>3. Directory Access Tests</h2>
    <?php
    // Test various directory operations
    echo '<table>';
    echo '<tr><th>Test</th><th>Path</th><th>Result</th></tr>';

    function test_directory($label, $path) {
        $results = [];

        // Test: file_exists
        $exists = @file_exists($path);
        $results[] = 'file_exists: ' . ($exists ? 'YES' : 'NO');

        // Test: is_dir
        $is_dir = @is_dir($path);
        $results[] = 'is_dir: ' . ($is_dir ? 'YES' : 'NO');

        // Test: is_readable
        $readable = @is_readable($path);
        $results[] = 'is_readable: ' . ($readable ? 'YES' : 'NO');

        // Test: chdir
        $old_cwd = getcwd();
        $chdir_success = @chdir($path);
        $results[] = 'chdir: ' . ($chdir_success ? 'YES' : 'NO');
        if ($chdir_success) {
            $real_path = getcwd();
            $results[] = 'real path: ' . $real_path;
            @chdir($old_cwd); // restore
        }

        $overall = $chdir_success ? 'success' : 'error';

        echo '<tr>';
        echo '<td>' . htmlspecialchars($label) . '</td>';
        echo '<td><code>' . htmlspecialchars($path) . '</code></td>';
        echo '<td class="' . $overall . '">' . implode('<br>', $results) . '</td>';
        echo '</tr>';
    }

    // Current directory
    test_directory('Current directory', getcwd());

    // Parent directory
    test_directory('Parent directory', dirname(getcwd()));

    // Two levels up
    test_directory('Two levels up', dirname(dirname(getcwd())));

    // Three levels up
    test_directory('Three levels up', dirname(dirname(dirname(getcwd()))));

    // Root
    test_directory('Root /', '/');

    // /tmp
    test_directory('/tmp directory', '/tmp');

    // /var/www if exists
    test_directory('/var/www', '/var/www');

    echo '</table>';
    ?>

    <h2>4. Subdirectory Enumeration Test</h2>
    <?php
    $current = getcwd();
    echo '<div class="info-box">';
    echo '<strong>Current directory:</strong> <code>' . htmlspecialchars($current) . '</code><br><br>';

    if (@is_readable($current)) {
        $dir_handle = @opendir($current);
        if ($dir_handle !== false) {
            echo '<strong>Subdirectories found:</strong><ul>';
            $dirs = [];
            while (($dir = @readdir($dir_handle)) !== false) {
                if ($dir != '.' && $dir != '..' && @is_dir($current . '/' . $dir)) {
                    $dirs[] = $dir;
                }
            }
            closedir($dir_handle);

            if (count($dirs) > 0) {
                sort($dirs);
                foreach ($dirs as $dir) {
                    echo '<li>' . htmlspecialchars($dir);
                    // Test if we can chdir into it
                    $oldcwd = getcwd();
                    if (@chdir($current . '/' . $dir)) {
                        echo ' <span style="color: green;">✓ accessible</span>';
                        @chdir($oldcwd);
                    } else {
                        echo ' <span style="color: red;">✗ not accessible</span>';
                    }
                    echo '</li>';
                }
            } else {
                echo '<li><em>No subdirectories found</em></li>';
            }
            echo '</ul>';
        } else {
            echo '<div class="error">Failed to open directory</div>';
        }
    } else {
        echo '<div class="error">Current directory is not readable</div>';
    }
    echo '</div>';
    ?>

    <h2>5. Navigation Path Test</h2>
    <?php
    echo '<div class="info-box">';
    echo '<p>Testing upward navigation from current directory:</p>';

    $start_dir = getcwd();
    $current_test = $start_dir;
    $level = 0;
    $max_levels = 10;

    echo '<table>';
    echo '<tr><th>Level</th><th>Path</th><th>Can Access?</th></tr>';

    while ($level < $max_levels) {
        $oldcwd = getcwd();
        $can_access = @chdir($current_test);

        echo '<tr>';
        echo '<td>' . $level . '</td>';
        echo '<td><code>' . htmlspecialchars($current_test) . '</code></td>';
        echo '<td>';
        if ($can_access) {
            echo '<span style="color: green;">✓ YES</span>';
            @chdir($oldcwd);
        } else {
            echo '<span style="color: red;">✗ NO (blocked)</span>';
        }
        echo '</td>';
        echo '</tr>';

        if (!$can_access) {
            break;
        }

        $parent = dirname($current_test);
        if ($parent === $current_test) {
            // Reached root
            break;
        }
        $current_test = $parent;
        $level++;
    }

    echo '</table>';

    // Restore original directory
    @chdir($start_dir);
    echo '</div>';
    ?>

    <h2>6. Error Handler Test</h2>
    <?php
    echo '<div class="info-box">';
    echo '<p>Testing if open_basedir errors can be suppressed:</p>';

    // Try to access a directory that might be restricted
    $test_path = dirname(dirname(dirname(getcwd())));

    echo '<strong>Test path:</strong> <code>' . htmlspecialchars($test_path) . '</code><br><br>';

    // Without error suppression
    echo '<strong>Without @ suppressor:</strong><br>';
    ob_start();
    $result1 = is_dir($test_path);
    $output1 = ob_get_clean();
    echo 'Result: ' . ($result1 ? 'true' : 'false') . '<br>';
    if (!empty($output1)) {
        echo 'Errors: <pre>' . htmlspecialchars($output1) . '</pre>';
    } else {
        echo 'No errors captured<br>';
    }

    echo '<br><strong>With @ suppressor:</strong><br>';
    ob_start();
    $result2 = @is_dir($test_path);
    $output2 = ob_get_clean();
    echo 'Result: ' . ($result2 ? 'true' : 'false') . '<br>';
    if (!empty($output2)) {
        echo 'Errors: <pre>' . htmlspecialchars($output2) . '</pre>';
    } else {
        echo 'No errors captured<br>';
    }

    echo '</div>';
    ?>

    <h2>7. Recommended Configuration</h2>
    <div class="info-box">
        <?php
        if (empty($open_basedir)) {
            echo '<div class="success">';
            echo '<strong>✓ No restrictions detected</strong><br>';
            echo 'phpshell should work normally with standard configuration.';
            echo '</div>';
        } else {
            echo '<div class="warning">';
            echo '<strong>⚠ open_basedir restrictions detected</strong><br><br>';
            echo 'Recommendations for config.php:<br>';
            echo '<pre>';
            echo '; Set home directory to script location or an accessible path within open_basedir' . "\n";
            echo 'home-directory = "."' . "\n\n";
            echo '; Navigation will be limited to paths within: ' . "\n";
            foreach (explode(PATH_SEPARATOR, $open_basedir) as $path) {
                echo '; - ' . $path . "\n";
            }
            echo '</pre>';
            echo '</div>';
        }
        ?>
    </div>

    <h2>8. Full PHP Configuration (Relevant Settings)</h2>
    <div class="info-box">
        <details>
            <summary><strong>Click to expand PHP configuration</strong></summary>
            <pre><?php
            $relevant_settings = [
                'open_basedir',
                'safe_mode',
                'disable_functions',
                'disable_classes',
                'allow_url_fopen',
                'allow_url_include',
                'file_uploads',
                'upload_max_filesize',
                'post_max_size',
                'max_execution_time',
                'memory_limit',
                'error_reporting',
                'display_errors',
                'log_errors'
            ];

            foreach ($relevant_settings as $setting) {
                $value = ini_get($setting);
                printf("%-25s = %s\n", $setting, $value === false ? '(not set)' : $value);
            }
            ?></pre>
        </details>
    </div>

    <h2>9. Export Results</h2>
    <div class="info-box">
        <p>Copy the text below and send it for analysis:</p>
        <textarea style="width: 100%; height: 150px; font-family: monospace; padding: 10px;" readonly onclick="this.select();"><?php
        echo "=== PHP ENVIRONMENT TEST RESULTS ===\n";
        echo "Generated: " . date('Y-m-d H:i:s') . "\n";
        echo "PHP Version: " . phpversion() . "\n";
        echo "Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'Unknown') . "\n";
        echo "Current Dir: " . getcwd() . "\n";
        echo "open_basedir: " . (empty($open_basedir) ? '(not set)' : $open_basedir) . "\n";
        echo "\n";

        // Test navigation capability
        echo "Navigation Test:\n";
        $test_dir = getcwd();
        for ($i = 0; $i < 5; $i++) {
            $can_access = @chdir($test_dir) ? 'YES' : 'NO';
            echo "Level $i: $test_dir - Accessible: $can_access\n";
            $parent = dirname($test_dir);
            if ($parent === $test_dir) break;
            $test_dir = $parent;
        }
        ?></textarea>
        <br><br>
        <button onclick="navigator.clipboard.writeText(this.previousElementSibling.previousElementSibling.value).then(() => alert('Copied to clipboard!'))">
            Copy to Clipboard
        </button>
    </div>

    <hr style="margin: 40px 0;">
    <p style="text-align: center; color: #7f8c8d;">
        <small>PHP Environment Test Script for phpshell debugging | <?php echo date('Y'); ?></small>
    </p>
</div>
</body>
</html>
