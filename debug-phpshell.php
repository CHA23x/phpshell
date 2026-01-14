<?php
/**
 * Debug wrapper for phpshell to show errors
 */

// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "<!-- DEBUG MODE ACTIVE -->\n";
echo "<!-- PHP Version: " . phpversion() . " -->\n";
echo "<!-- Error Reporting: " . error_reporting() . " -->\n";
echo "<!-- Session Status: " . (session_status() == PHP_SESSION_ACTIVE ? 'Active' : 'Inactive') . " -->\n";

// Add debug output for POST data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "<!-- POST Data Received:\n";
    echo "command: " . (isset($_POST['command']) ? htmlspecialchars($_POST['command']) : 'NOT SET') . "\n";
    echo "All POST keys: " . implode(', ', array_keys($_POST)) . "\n";
    echo "-->\n";
}

// Include the actual phpshell
include('phpshell.php');
?>
