<?php
session_start();

if (!isset($_SESSION['counter'])) {
    $_SESSION['counter'] = 0;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['counter']++;
    $_SESSION['last_post'] = $_POST;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>POST Debug</title>
    <style>
        body { font-family: monospace; padding: 20px; }
        pre { background: #f5f5f5; padding: 10px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h1>POST Data Debug</h1>

    <h2>Session Counter: <?php echo $_SESSION['counter']; ?></h2>

    <h2>Current Request</h2>
    <p>Method: <?php echo $_SERVER['REQUEST_METHOD']; ?></p>

    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
        <h3>POST Data Received:</h3>
        <pre><?php print_r($_POST); ?></pre>

        <h3>Specific Keys:</h3>
        <ul>
            <li>command: <?php echo isset($_POST['command']) ? htmlspecialchars($_POST['command']) : 'NOT SET'; ?></li>
            <li>levelup: <?php echo isset($_POST['levelup']) ? htmlspecialchars($_POST['levelup']) : 'NOT SET'; ?></li>
            <li>changedirectory: <?php echo isset($_POST['changedirectory']) ? htmlspecialchars($_POST['changedirectory']) : 'NOT SET'; ?></li>
        </ul>
    <?php endif; ?>

    <?php if (isset($_SESSION['last_post'])): ?>
        <h3>Last POST Data:</h3>
        <pre><?php print_r($_SESSION['last_post']); ?></pre>
    <?php endif; ?>

    <h2>Test Form</h2>
    <form method="post">
        <p>
            <label>Command:</label><br>
            <input type="text" name="command" value="ls -la" style="width: 400px;">
        </p>
        <p>
            <input type="hidden" name="levelup" value="">
            <input type="hidden" name="changedirectory" value="">
            <input type="submit" value="Submit">
        </p>
    </form>

    <hr>
    <p><a href="?reset=1" onclick="return confirm('Reset session?');">Reset Session</a></p>

    <?php
    if (isset($_GET['reset'])) {
        session_destroy();
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
    ?>
</body>
</html>
