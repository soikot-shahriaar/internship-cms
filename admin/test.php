<?php
echo "<h2>Admin Directory Test</h2>";
echo "<p>If you can see this, the admin directory is accessible.</p>";
echo "<p>Current file: " . __FILE__ . "</p>";
echo "<p>Current directory: " . __DIR__ . "</p>";

// Test if required files exist
echo "<h3>Required Files Check:</h3>";
$requiredFiles = [
    '../includes/config.php',
    '../includes/functions.php',
    '../includes/Admin.php'
];

foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "<p style='color: green;'>✓ $file exists</p>";
    } else {
        echo "<p style='color: red;'>✗ $file NOT found</p>";
    }
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If all files exist, try <a href='login.php'>login.php</a></li>";
echo "<li>If files are missing, check the file paths</li>";
echo "<li>Check if there are any .htaccess restrictions</li>";
echo "</ol>";
?>
