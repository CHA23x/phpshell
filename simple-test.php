<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Simple Test</title></head><body>";
echo "<h1>Simple Command Test</h1>";

// Test if shell execution works at all
echo "<h2>Test 1: Basic shell_exec</h2>";
$result = shell_exec("echo 'Hello World' 2>&1");
echo "<pre>Result: " . htmlspecialchars($result) . "</pre>";

// Test PHP path
echo "<h2>Test 2: PHP Version</h2>";
$php_paths = [
    '/usr/local/php84/bin/php',
    '/usr/bin/php',
    'php'
];

foreach ($php_paths as $php) {
    $result = shell_exec("$php -v 2>&1");
    if ($result) {
        echo "<strong>$php:</strong><pre>" . htmlspecialchars($result) . "</pre>";
    } else {
        echo "<strong>$php:</strong> Not found or error<br>";
    }
}

// Test working directory
echo "<h2>Test 3: Working Directory</h2>";
echo "getcwd(): <code>" . getcwd() . "</code><br>";
echo "pwd command: <pre>" . shell_exec("pwd") . "</pre>";

// Test open_basedir
echo "<h2>Test 4: open_basedir</h2>";
$open_basedir = ini_get('open_basedir');
if (empty($open_basedir)) {
    echo "No open_basedir restrictions<br>";
} else {
    echo "open_basedir = <code>" . htmlspecialchars($open_basedir) . "</code><br>";
}

// Test if session works
echo "<h2>Test 5: Session Test</h2>";
session_start();
if (!isset($_SESSION['test_counter'])) {
    $_SESSION['test_counter'] = 0;
}
$_SESSION['test_counter']++;
echo "Session counter: " . $_SESSION['test_counter'] . "<br>";
echo "Session ID: " . session_id() . "<br>";

// Test form submission
echo "<h2>Test 6: Form Submission</h2>";
if (isset($_POST['test_input'])) {
    echo "Received POST data: <strong>" . htmlspecialchars($_POST['test_input']) . "</strong><br>";

    // Execute command
    $cmd = $_POST['test_input'];
    echo "Executing: <code>" . htmlspecialchars($cmd) . "</code><br>";
    $output = shell_exec($cmd . " 2>&1");
    echo "Output:<pre>" . htmlspecialchars($output) . "</pre>";
} else {
    echo '<form method="post">';
    echo '<input type="text" name="test_input" value="ls -la" style="width: 400px;">';
    echo '<input type="submit" value="Execute">';
    echo '</form>';
}

echo "</body></html>";
?>
