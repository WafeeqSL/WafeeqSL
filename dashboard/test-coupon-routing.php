<?php
// Test Coupon Routing
session_start();
ob_start();

echo "<!DOCTYPE html><html><head><title>Coupon Routing Test</title>";
echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green;} .error{color:red;} .warning{color:orange;}</style></head><body>";
echo "<h1>🔍 Coupon Routing Test</h1>";

// Simulate the dashboard loading process
echo "<h2>1. Loading Dashboard Dependencies</h2>";

try {
    require_once("../includes/setting.php");
    echo "<p class='ok'>✅ Settings loaded</p>";
    
    // Set up autoloader like in index.php
    spl_autoload_register(function($class) {
        require_once ( '../includes/' . $class . '.php' );
    });
    echo "<p class='ok'>✅ Autoloader registered</p>";
    
    $obj_lg = new language();
    echo "<p class='ok'>✅ Language object created</p>";
    
    $obj_db = DB::getInstance();
    echo "<p class='ok'>✅ Database object created</p>";
    
    // Test view class
    $test_view = new view();
    echo "<p class='ok'>✅ View class loaded successfully</p>";
    
} catch(Exception $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
    echo "</body></html>";
    exit;
}

echo "<h2>2. Testing Coupon Module Loading</h2>";

try {
    // Set required variables like the dashboard does
    $pagename = "coupons";
    $obj_user = ""; // Would normally be from session
    
    // Capture output from the module
    ob_start();
    include("modules/head.php");
    $head_output = ob_get_clean();
    echo "<p class='ok'>✅ Head module loaded</p>";
    
    ob_start();
    include("modules/header.php");
    $header_output = ob_get_clean();
    echo "<p class='ok'>✅ Header module loaded</p>";
    
    ob_start();
    include("modules/coupons.php");
    $coupon_output = ob_get_clean();
    echo "<p class='ok'>✅ Coupons module loaded successfully</p>";
    
    ob_start();
    include("modules/footer.php");
    $footer_output = ob_get_clean();
    echo "<p class='ok'>✅ Footer module loaded</p>";
    
    // Show preview of output
    echo "<h3>Output Preview (first 500 chars):</h3>";
    $full_output = $head_output . $header_output . $coupon_output . $footer_output;
    echo "<div style='background:#f5f5f5;padding:10px;border:1px solid #ddd;'>";
    echo "<pre>" . htmlspecialchars(substr($full_output, 0, 500)) . "...</pre>";
    echo "</div>";
    
} catch(Exception $e) {
    echo "<p class='error'>❌ Module loading failed: " . $e->getMessage() . "</p>";
    echo "<p>Stack trace: <pre>" . $e->getTraceAsString() . "</pre></p>";
}

echo "<h2>3. Direct URL Test</h2>";
echo "<p>Try these URLs:</p>";
echo "<ul>";
echo "<li><a href='en/coupons' target='_blank'>dashboard/en/coupons</a></li>";
echo "<li><a href='ar/coupons' target='_blank'>dashboard/ar/coupons</a></li>";
echo "<li><a href='en/coupons-add' target='_blank'>dashboard/en/coupons-add</a></li>";
echo "</ul>";

echo "<h2>4. Session Check</h2>";
if(isset($_SESSION['userdata_admin'])) {
    echo "<p class='ok'>✅ Admin session exists</p>";
} else {
    echo "<p class='warning'>⚠️ No admin session - you might need to login first</p>";
    echo "<p><a href='en/login'>Login to Dashboard</a></p>";
}

echo "</body></html>";
?>