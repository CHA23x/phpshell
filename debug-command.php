<?php
/**
 * Debug script to test command execution
 */
session_start();

// Simple test
if (isset($_POST['test_command'])) {
    $cmd = $_POST['test_command'];

    echo "<h2>Testing Command: " . htmlspecialchars($cmd) . "</h2>";

    // Test 1: Basic shell_exec
    echo "<h3>Test 1: shell_exec</h3>";
    $output = shell_exec($cmd . " 2>&1");
    echo "<pre>" . htmlspecialchars($output) . "</pre>";

    // Test 2: exec
    echo "<h3>Test 2: exec</h3>";
    exec($cmd . " 2>&1", $output_array, $return_var);
    echo "Return code: $return_var<br>";
    echo "<pre>" . htmlspecialchars(implode("\n", $output_array)) . "</pre>";

    // Test 3: proc_open (like phpshell uses)
    echo "<h3>Test 3: proc_open (phpshell method)</h3>";
    $descriptors = array(
        0 => array("pipe", "r"),
        1 => array("pipe", "w"),
        2 => array("pipe", "w")
    );

    $process = proc_open($cmd, $descriptors, $pipes, getcwd());

    if (is_resource($process)) {
        fclose($pipes[0]);

        $stdout = stream_get_contents($pipes[1]);
        fclose($pipes[1]);

        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[2]);

        $return_value = proc_close($process);

        echo "Return code: $return_value<br>";
        echo "<strong>STDOUT:</strong><pre>" . htmlspecialchars($stdout) . "</pre>";
        echo "<strong>STDERR:</strong><pre>" . htmlspecialchars($stderr) . "</pre>";
    } else {
        echo "Failed to open process<br>";
    }

    // Test 4: Check session
    echo "<h3>Test 4: Session Check</h3>";
    echo "Session ID: " . session_id() . "<br>";
    echo "Session data: <pre>" . print_r($_SESSION, true) . "</pre>";

    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Command Debug Tool</title>
    <style>
        body { font-family: monospace; margin: 20px; }
        h2, h3 { color: #2c3e50; }
        pre { background: #f5f5f5; padding: 10px; border: 1px solid #ddd; }
        input[type="text"] { width: 500px; padding: 5px; }
        input[type="submit"] { padding: 5px 15px; }
    </style>
</head>
<body>
    <h1>Command Execution Debug Tool</h1>
    <form method="post">
        <p>
            <label>Test Command:</label><br>
            <input type="text" name="test_command" value="php -v" placeholder="Enter command to test">
        </p>
        <p>
            <input type="submit" value="Run Test">
        </p>
    </form>

    <h2>Suggested Tests:</h2>
    <ul>
        <li><code>php -v</code> - Test PHP version</li>
        <li><code>pwd</code> - Print working directory</li>
        <li><code>ls -la</code> - List files</li>
        <li><code>echo "Hello World"</code> - Simple echo</li>
        <li><code>whoami</code> - Current user</li>
    </ul>
</body>
</html>
