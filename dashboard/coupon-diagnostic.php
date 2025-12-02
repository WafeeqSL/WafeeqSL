<?php
// Coupon System Diagnostic Tool
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Coupon System Diagnostic</title>";
echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green;} .error{color:red;} .warning{color:orange;}</style></head><body>";
echo "<h1>🔧 Coupon System Diagnostic</h1>";

// Check 1: Basic file includes
echo "<h2>1. File System Check</h2>";
try {
    require_once("../includes/setting.php");
    echo "<p class='ok'>✅ settings.php loaded</p>";
} catch(Exception $e) {
    echo "<p class='error'>❌ settings.php failed: " . $e->getMessage() . "</p>";
}

try {
    require_once("../includes/DB.php");
    echo "<p class='ok'>✅ DB.php loaded</p>";
} catch(Exception $e) {
    echo "<p class='error'>❌ DB.php failed: " . $e->getMessage() . "</p>";
}

// Check 2: Database connection
echo "<h2>2. Database Connection</h2>";
try {
    $obj_db = DB::getInstance();
    echo "<p class='ok'>✅ Database connection established</p>";
} catch(Exception $e) {
    echo "<p class='error'>❌ Database connection failed: " . $e->getMessage() . "</p>";
    echo "</body></html>";
    exit;
}

// Check 3: Coupon tables
echo "<h2>3. Coupon Tables Check</h2>";
try {
    $tables = array('coupons', 'coupon_usage');
    foreach($tables as $table) {
        $check = $obj_db->query("SHOW TABLES LIKE '$table'");
        if($check->count() > 0) {
            echo "<p class='ok'>✅ Table '$table' exists</p>";
        } else {
            echo "<p class='error'>❌ Table '$table' missing</p>";
        }
    }
    
    // Check transaction table columns
    $trans_check = $obj_db->query("SHOW COLUMNS FROM transaction LIKE 'coupon%'");
    if($trans_check->count() > 0) {
        echo "<p class='ok'>✅ Transaction table has coupon columns (" . $trans_check->count() . ")</p>";
    } else {
        echo "<p class='error'>❌ Transaction table missing coupon columns</p>";
    }
    
} catch(Exception $e) {
    echo "<p class='error'>❌ Table check failed: " . $e->getMessage() . "</p>";
}

// Check 4: Module files
echo "<h2>4. Module Files Check</h2>";
$modules = array('coupons.php', 'coupons-add.php', 'coupons-edit.php', 'coupons-details.php');
foreach($modules as $module) {
    if(file_exists("modules/$module")) {
        echo "<p class='ok'>✅ modules/$module exists</p>";
    } else {
        echo "<p class='error'>❌ modules/$module missing</p>";
    }
}

// Check 5: View files
echo "<h2>5. View Files Check</h2>";
$views = array('coupons.view', 'coupons-add.view', 'coupons-edit.view', 'coupons-details.view');
foreach($views as $view) {
    if(file_exists("views/$view")) {
        echo "<p class='ok'>✅ views/$view exists</p>";
    } else {
        echo "<p class='error'>❌ views/$view missing</p>";
    }
}

// Check 6: Try loading a coupon module
echo "<h2>6. Module Loading Test</h2>";
try {
    ob_start();
    $pagename = "coupons";
    include("modules/coupons.php");
    $output = ob_get_clean();
    
    if(!empty($output)) {
        echo "<p class='ok'>✅ Coupons module loads successfully</p>";
        echo "<details><summary>Show output preview</summary><pre>" . htmlspecialchars(substr($output, 0, 500)) . "...</pre></details>";
    } else {
        echo "<p class='warning'>⚠️ Coupons module loads but produces no output</p>";
    }
} catch(Exception $e) {
    echo "<p class='error'>❌ Coupons module failed: " . $e->getMessage() . "</p>";
}

// Check 7: Sample data
echo "<h2>7. Sample Data Check</h2>";
try {
    $coupons = $obj_db->query("SELECT COUNT(*) as count FROM coupons");
    $count = $coupons->results()[0]->count;
    if($count > 0) {
        echo "<p class='ok'>✅ Found $count coupons in database</p>";
    } else {
        echo "<p class='warning'>⚠️ No coupons found - database is empty</p>";
    }
} catch(Exception $e) {
    echo "<p class='error'>❌ Could not count coupons: " . $e->getMessage() . "</p>";
}

// Recommendations
echo "<h2>8. Recommendations</h2>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px;'>";
echo "<h3>🚀 Next Steps:</h3>";
echo "<ol>";
echo "<li><strong>If tables are missing:</strong> Import <code>coupons_system.sql</code></li>";
echo "<li><strong>If no data:</strong> Visit <a href='../coupon-test.php'>coupon-test.php</a> to create sample coupons</li>";
echo "<li><strong>If all OK:</strong> Try accessing <a href='en/coupons'>dashboard/en/coupons</a></li>";
echo "</ol>";
echo "</div>";

echo "<hr><p><small>Diagnostic completed at " . date('Y-m-d H:i:s') . "</small></p>";
echo "</body></html>";
?>