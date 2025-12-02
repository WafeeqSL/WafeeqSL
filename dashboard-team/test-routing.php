<?php
// Test routing functionality
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Dashboard Team Routing Test</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

echo "<h2>🔍 Testing Routes:</h2>";

$test_routes = [
    'courses-add',
    'courses',
    'home',
    'courses-edit'
];

foreach($test_routes as $route) {
    $file_path = "modules/$route.php";
    if(file_exists($file_path)) {
        echo "<p>✅ <strong>$route</strong> → $file_path (EXISTS)</p>";
    } else {
        echo "<p>❌ <strong>$route</strong> → $file_path (MISSING)</p>";
    }
}

echo "<h2>🌐 URL Analysis:</h2>";
echo "<p><strong>REQUEST_URI:</strong> " . (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : 'NOT SET') . "</p>";
echo "<p><strong>GET url:</strong> " . (isset($_GET['url']) ? $_GET['url'] : 'NOT SET') . "</p>";

if(isset($_GET['url'])) {
    $params = explode("/", $_GET['url']);
    echo "<p><strong>URL params:</strong> " . print_r($params, true) . "</p>";

    if(count($params) == 2) {
        echo "<p><strong>Language:</strong> {$params[0]}</p>";
        echo "<p><strong>Page:</strong> {$params[1]}</p>";
    }
}

echo "<h2>📤 Form Test:</h2>";
echo "<p>Test form submission to courses-add:</p>";
echo '<form action="ar/courses-add" method="post">';
echo '<input type="hidden" name="test" value="routing_test" />';
echo '<button type="submit">Test Submit to courses-add</button>';
echo '</form>';

if($_POST && isset($_POST['test'])) {
    echo "<div style='background: #d4edda; padding: 10px; margin: 10px 0; border: 1px solid #c3e6cb;'>";
    echo "<h3>✅ Form Submission Received!</h3>";
    echo "<p>POST data:</p>";
    echo "<pre>" . print_r($_POST, true) . "</pre>";
    echo "<p><strong>This means routing to courses-add is working!</strong></p>";
    echo "</div>";
}

echo "<h2>🔧 Debugging Info:</h2>";
echo "<p><strong>Current working directory:</strong> " . getcwd() . "</p>";
echo "<p><strong>Script filename:</strong> " . __FILE__ . "</p>";
echo "<p><strong>Include path:</strong> " . get_include_path() . "</p>";

echo "<h2>📝 Next Steps:</h2>";
echo "<ol>";
echo "<li>If routing test works, the issue is in courses-add.php processing</li>";
echo "<li>If routing test fails, the issue is in URL rewriting or routing logic</li>";
echo "<li>Check .htaccess file for URL rewriting rules</li>";
echo "<li>Verify all required includes are accessible</li>";
echo "</ol>";

echo "<p><strong>Test completed at:</strong> " . date('Y-m-d H:i:s') . "</p>";
?>