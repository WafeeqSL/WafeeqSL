<?php
// Clear all types of cache for testing
echo "<h1>Cache Clearing Tool</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

$cleared = [];
$errors = [];

// 1. Clear PHP session cache
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$session_cleared = false;
if (isset($_SESSION['wafeeq_setting'])) {
    unset($_SESSION['wafeeq_setting']);
    $session_cleared = true;
}
if (isset($_SESSION['wafeeq_list'])) {
    unset($_SESSION['wafeeq_list']);
    $session_cleared = true;
}

if ($session_cleared) {
    $cleared[] = "PHP Session cache (wafeeq_setting, wafeeq_list)";
} else {
    $cleared[] = "PHP Session cache (was already empty)";
}

// 2. Clear any cache directories if they exist
$cache_dirs = [
    '../cache/',
    'cache/',
    '../tmp/',
    'tmp/',
    '../uploads/cache/',
    'uploads/cache/'
];

foreach ($cache_dirs as $dir) {
    if (is_dir($dir)) {
        $files = glob($dir . '*');
        $file_count = 0;
        foreach ($files as $file) {
            if (is_file($file)) {
                if (unlink($file)) {
                    $file_count++;
                } else {
                    $errors[] = "Failed to delete: $file";
                }
            }
        }
        if ($file_count > 0) {
            $cleared[] = "Directory cache: $dir ($file_count files)";
        }
    }
}

// 3. Clear any opcode cache (if available)
if (function_exists('opcache_reset')) {
    if (opcache_reset()) {
        $cleared[] = "PHP OPcache";
    } else {
        $errors[] = "Failed to clear PHP OPcache";
    }
}

if (function_exists('apc_clear_cache')) {
    if (apc_clear_cache() && apc_clear_cache('user')) {
        $cleared[] = "APC cache";
    } else {
        $errors[] = "Failed to clear APC cache";
    }
}

// 4. Force browser cache headers
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

echo "<h2>✅ Cache Cleared Successfully:</h2>";
echo "<ul>";
foreach ($cleared as $item) {
    echo "<li style='color: green;'>$item</li>";
}
echo "</ul>";

if (!empty($errors)) {
    echo "<h2>⚠️ Errors:</h2>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li style='color: red;'>$error</li>";
    }
    echo "</ul>";
}

echo "<h2>🌐 Browser Cache Instructions:</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border: 1px solid #007acc; margin: 10px 0;'>";
echo "<h3>Manual Browser Cache Clearing:</h3>";
echo "<ul>";
echo "<li><strong>Hard Refresh:</strong> Ctrl+F5 (Windows) or Cmd+Shift+R (Mac)</li>";
echo "<li><strong>Incognito Mode:</strong> Open quiz in private/incognito window</li>";
echo "<li><strong>Developer Tools:</strong> F12 → Network tab → Check 'Disable cache'</li>";
echo "<li><strong>Browser Settings:</strong> Clear browsing data for last hour</li>";
echo "</ul>";
echo "</div>";

echo "<h2>🔄 Test Links:</h2>";
echo "<div style='background: #f8f9fa; padding: 15px; border: 1px solid #ddd; margin: 10px 0;'>";
echo "<p><strong>Course Dashboard:</strong> <a href='/ar/course-dashboard/11' target='_blank'>/ar/course-dashboard/11</a></p>";
echo "<p><strong>Lesson Quiz:</strong> <a href='/ar/lesson-quiz/7' target='_blank'>/ar/lesson-quiz/7</a></p>";
echo "<p><strong>Debug Tool:</strong> <a href='/debug-quiz-mismatch.php' target='_blank'>/debug-quiz-mismatch.php</a></p>";
echo "</div>";

echo "<h2>📋 Testing Steps:</h2>";
echo "<ol>";
echo "<li>Run this cache clearing tool</li>";
echo "<li>Open course dashboard in incognito mode</li>";
echo "<li>Check quiz count shows '1 اختبار'</li>";
echo "<li>Click on quiz link</li>";
echo "<li>Verify only 1 question appears (not 2)</li>";
echo "<li>If still showing 2 questions, there may be a database issue</li>";
echo "</ol>";

echo "<script>";
echo "console.log('Cache cleared at: " . date('Y-m-d H:i:s') . "');";
echo "console.log('Ready for testing');";
echo "</script>";

echo "<div style='background: #d4edda; padding: 15px; border: 1px solid #28a745; margin: 20px 0;'>";
echo "<h3>✅ Cache Clearing Complete!</h3>";
echo "<p>All server-side caches have been cleared. Please also clear your browser cache using the instructions above.</p>";
echo "</div>";
?>