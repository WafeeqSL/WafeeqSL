<?php
// Check if lesson-quiz.php file is being updated properly
echo "<h1>File Timestamp Checker</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

$file_path = 'modules/lesson-quiz.php';

if (file_exists($file_path)) {
    $mtime = filemtime($file_path);
    $readable_time = date('Y-m-d H:i:s', $mtime);

    echo "<h2>File Information:</h2>";
    echo "<p><strong>File:</strong> $file_path</p>";
    echo "<p><strong>Last Modified:</strong> $readable_time</p>";
    echo "<p><strong>Timestamp:</strong> $mtime</p>";
    echo "<p><strong>Current Time:</strong> " . date('Y-m-d H:i:s') . "</p>";
    echo "<p><strong>Time Difference:</strong> " . (time() - $mtime) . " seconds ago</p>";

    // Check if file contains our debug code
    $content = file_get_contents($file_path);
    if (strpos($content, 'DEBUG: Lesson 7 filtering') !== false) {
        echo "<p style='color: green;'>✅ File contains debug code</p>";
    } else {
        echo "<p style='color: red;'>❌ File does NOT contain debug code</p>";
    }

    // Check if file contains the correct query
    if (strpos($content, 'SELECT * FROM questions WHERE lesson_id = ? AND is_active = 1') !== false) {
        echo "<p style='color: green;'>✅ File contains correct query</p>";
    } else {
        echo "<p style='color: red;'>❌ File does NOT contain correct query</p>";
    }

} else {
    echo "<p style='color: red;'>File not found: $file_path</p>";
}

// Check opcode cache status
echo "<h2>PHP Cache Status:</h2>";
if (function_exists('opcache_get_status')) {
    $status = opcache_get_status();
    if ($status !== false) {
        echo "<p><strong>OPcache Enabled:</strong> " . ($status['opcache_enabled'] ? 'Yes' : 'No') . "</p>";
        echo "<p><strong>Cache Full:</strong> " . ($status['cache_full'] ? 'Yes' : 'No') . "</p>";
        echo "<p><strong>Cached Scripts:</strong> " . $status['opcache_statistics']['num_cached_scripts'] . "</p>";

        // Try to invalidate the specific file
        $full_path = realpath($file_path);
        if ($full_path && function_exists('opcache_invalidate')) {
            $invalidated = opcache_invalidate($full_path, true);
            echo "<p><strong>File Invalidated:</strong> " . ($invalidated ? 'Yes' : 'No') . "</p>";
        }
    } else {
        echo "<p>OPcache is disabled</p>";
    }
} else {
    echo "<p>OPcache not available</p>";
}

echo "<h2>🔧 Suggested Actions:</h2>";
echo "<ol>";
echo "<li><strong>Clear OPcache:</strong> Restart web server or PHP-FPM</li>";
echo "<li><strong>Hard Browser Refresh:</strong> Ctrl+Shift+R on quiz page</li>";
echo "<li><strong>Check Page Source:</strong> Look for debug comments in HTML</li>";
echo "<li><strong>Incognito Test:</strong> Open quiz in private browser window</li>";
echo "</ol>";

echo "<p><strong>Direct Quiz Link:</strong> <a href='/ar/lesson-quiz/7' target='_blank'>/ar/lesson-quiz/7</a></p>";
?>