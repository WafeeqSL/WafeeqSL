<?php
// File download handler for lesson attachments
// Note: This is called through index.php routing, so all objects are already initialized

// Get file path from URL
$params = explode("/", $_GET["url"]);
$file_id = $params[count($params) - 1];

// Validate user access
$user_id = 0;
$session_type = "";

// Check both possible session types
if(isset($_SESSION['userdata_web'])){
    $row = $_SESSION['userdata_web'];
    $user_id = $row->id;
    $session_type = "userdata_web";
} else if(isset($_SESSION['userdata'])){
    $row = $_SESSION['userdata'];
    $user_id = $row->id;
    $session_type = "userdata";
}

// Debug: Log session information
error_log("Download File Debug - Session type: " . $session_type . ", User ID: " . $user_id);
error_log("Download File Debug - Available sessions: " . implode(", ", array_keys($_SESSION)));

// Allow guest access but log it for monitoring
if($user_id == 0) {
    error_log("Download File Debug - Guest user accessing file: " . $file_path);
    // Guest users can access files - same logic as course dashboard
}

// Decode the file path (base64 encoded for security)
$file_path = base64_decode($file_id);

// Debug: Log the decoded file path
error_log("Download File Debug - Decoded path: " . $file_path);
error_log("Download File Debug - Requested from: " . $_SERVER['HTTP_REFERER']);
error_log("Download File Debug - Language: " . $obj_lg->GETLANG());

// Validate file path
if(!$file_path || strpos($file_path, '..') !== false) {
    header("HTTP/1.0 400 Bad Request");
    exit("Invalid file path.");
}

// Check if file exists - try multiple path combinations
// For live server, files are in /uploads/lessons/ from web root
$possible_paths = [
    "../" . $file_path,                    // Standard path from modules (../uploads/lessons/file.pdf)
    $file_path,                            // Direct path (uploads/lessons/file.pdf)
    __DIR__ . "/../" . $file_path,         // Absolute from current directory
    $_SERVER['DOCUMENT_ROOT'] . "/" . $file_path,  // From document root
    dirname(__DIR__) . "/" . $file_path    // Parent directory of modules
];

$full_path = null;
foreach($possible_paths as $path) {
    $resolved_path = realpath($path);
    error_log("Download File Debug - Checking path: " . $path . " -> " . ($resolved_path ?: 'not found'));
    if($resolved_path && file_exists($resolved_path)) {
        $full_path = $resolved_path;
        error_log("Download File Debug - Found file at: " . $resolved_path);
        break;
    }
}

if(!$full_path) {
    error_log("Download File Debug - File not found. Original path: " . $file_path);
    error_log("Download File Debug - Current working directory: " . getcwd());
    error_log("Download File Debug - Script directory: " . __DIR__);
    header("HTTP/1.0 404 Not Found");
    exit("File not found. Please contact support if this continues.");
}

// Get file info
$file_name = basename($file_path);
$file_size = filesize($full_path);
$mime_type = mime_content_type($full_path);

// Set headers for download
header('Content-Type: ' . $mime_type);
header('Content-Disposition: attachment; filename="' . $file_name . '"');
header('Content-Length: ' . $file_size);
header('Cache-Control: no-cache, must-revalidate');
header('Expires: 0');

// Output the file
readfile($full_path);
exit();
?>