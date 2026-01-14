<?php
/**
 * Document Viewer for text files
 * Displays text documentation files in a nicely formatted HTML page
 */

// Allowed files to view (security: whitelist only)
$allowed_files = [
    'README' => 'README',
    'INSTALL' => 'INSTALL',
    'SECURITY' => 'SECURITY',
    'AUTHORS' => 'AUTHORS',
    'ChangeLog' => 'ChangeLog',
    'COPYING' => 'COPYING',
    'CHANGES-CA.txt' => 'CHANGES-CA.txt'
];

$file = isset($_GET['file']) ? $_GET['file'] : 'README';

// Security check: only allow whitelisted files
if (!array_key_exists($file, $allowed_files)) {
    die('File not allowed');
}

$filepath = __DIR__ . '/' . $allowed_files[$file];

if (!file_exists($filepath)) {
    die('File not found');
}

$content = file_get_contents($filepath);
$filename = basename($file);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($filename); ?> - PHP Shell Documentation</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <style>
        body {
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .doc-container {
            background: white;
            padding: 30px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .doc-header {
            border-bottom: 2px solid #3498db;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .doc-header h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 2em;
        }
        .doc-nav {
            margin-bottom: 20px;
        }
        .doc-nav a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
        }
        .doc-nav a:hover {
            text-decoration: underline;
        }
        .doc-content {
            font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
            white-space: pre-wrap;
            word-wrap: break-word;
            line-height: 1.6;
            color: #333;
            font-size: 14px;
        }
        .back-link {
            display: inline-block;
            padding: 8px 16px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-bottom: 20px;
            transition: background 0.2s;
        }
        .back-link:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <div class="doc-container">
        <div class="doc-nav">
            <a href="index.html" class="back-link">← Back to Index</a>
        </div>

        <div class="doc-header">
            <h1><?php echo htmlspecialchars($filename); ?></h1>
        </div>

        <div class="doc-content"><?php echo htmlspecialchars($content); ?></div>

        <hr style="margin: 40px 0; border: none; border-top: 1px solid #ddd;">

        <div class="doc-nav">
            <a href="index.html" class="back-link">← Back to Index</a>
        </div>
    </div>
</body>
</html>
