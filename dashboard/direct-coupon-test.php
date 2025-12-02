<?php
// Direct Coupon Test - Minimal loading
session_start();
ob_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Load required files in correct order
    require_once("../includes/setting.php");
    
    // Set up autoloader
    spl_autoload_register(function($class) {
        require_once ( '../includes/' . $class . '.php' );
    });
    
    // Create required objects
    $obj_lg = new language();
    $obj_db = DB::getInstance();
    $pagename = "coupons";
    
    // Load and display
    require_once("modules/head.php");
    require_once("modules/header.php");
    require_once("modules/coupons.php");
    require_once("modules/footer.php");
    
} catch(Throwable $e) {
    echo "<!DOCTYPE html><html><body>";
    echo "<h1>Error Loading Coupon Page</h1>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>File:</strong> " . $e->getFile() . "</p>";
    echo "<p><strong>Line:</strong> " . $e->getLine() . "</p>";
    echo "<p><strong>Stack Trace:</strong></p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
    echo "</body></html>";
}
?>