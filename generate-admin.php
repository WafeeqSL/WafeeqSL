<?php
/**
 * Admin User Management Script
 * Use this script to create admin users when needed
 * Add basic security token to prevent unauthorized access
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Basic security check - change this token for your security
$SECURITY_TOKEN = 'WAFEEQ_ADMIN_CREATE_2024';

// Include required files
include_once 'includes/setting.php';
include_once 'includes/DB.php';

$message = '';
$message_type = '';

// Handle form submission
if(isset($_POST['create_admin']) && $_POST['security_token'] === $SECURITY_TOKEN) {
    try {
        // Initialize database connection
        $obj_db = DB::getInstance();

        // Validate input
        $name = trim(strip_tags($_POST['name']));
        $email = trim(strip_tags($_POST['email']));
        $username = trim(strip_tags($_POST['username']));
        $password = $_POST['password'];
        $phone = trim(strip_tags($_POST['phone']));
        $address = trim(strip_tags($_POST['address']));

        // Basic validation
        if(empty($name) || empty($email) || empty($username) || empty($password)) {
            throw new Exception('All required fields must be filled');
        }

        if(strlen($password) < 6) {
            throw new Exception('Password must be at least 6 characters long');
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Invalid email format');
        }

        // Check if username already exists
        $check_username = $obj_db->get('admins', '*', array('username', '=', $username));
        if($check_username && $check_username->count() > 0) {
            throw new Exception("Username '{$username}' already exists");
        }

        // Check if email already exists
        $check_email = $obj_db->get('admins', '*', array('email', '=', $email));
        if($check_email && $check_email->count() > 0) {
            throw new Exception("Email '{$email}' already exists");
        }

        // Prepare admin data
        $admin_data = array(
            'name' => $name,
            'email' => $email,
            'username' => $username,
            'password' => md5($password), // Using MD5 to match existing system
            'phone' => $phone,
            'address' => $address,
            'profile' => '',
            'isonline' => 0,
            'datecreated' => date('Y-m-d H:i:s'),
            'dateupdated' => date('Y-m-d H:i:s')
        );

        // Insert admin user
        $result = $obj_db->insert('admins', $admin_data);

        if($result) {
            $message = "✅ Admin user created successfully!<br>";
            $message .= "<strong>Username:</strong> {$username}<br>";
            $message .= "<strong>Email:</strong> {$email}<br>";
            $message .= "<strong>Login URL:</strong> <a href='https://wafeeq.com/dashboard/ar/login' target='_blank'>Dashboard Login</a>";
            $message_type = 'success';
        } else {
            throw new Exception('Failed to create admin user. Database error.');
        }

    } catch (Exception $e) {
        $message = "❌ Error: " . htmlspecialchars($e->getMessage());
        $message_type = 'error';
    }
}

// Get existing admins for display
try {
    $obj_db = DB::getInstance();
    $existing_admins = $obj_db->get('admins', '*', array('1', '=', '1'));
} catch (Exception $e) {
    $existing_admins = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wafeeq - Admin User Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="email"], input[type="password"], textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 14px;
        }
        textarea {
            height: 80px;
            resize: vertical;
        }
        .required {
            color: red;
        }
        .btn {
            background-color: #007cba;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        .btn:hover {
            background-color: #005a87;
        }
        .message {
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .existing-admins {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-top: 30px;
        }
        .existing-admins h3 {
            margin-top: 0;
            color: #495057;
        }
        .admin-list {
            list-style: none;
            padding: 0;
        }
        .admin-list li {
            background: white;
            padding: 10px;
            margin: 5px 0;
            border-radius: 3px;
            border-left: 4px solid #007cba;
        }
        .security-note {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            color: #856404;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .security-token {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔐 Wafeeq Admin User Management</h1>

        <div class="security-note">
            <strong>⚠️ Security Notice:</strong><br>
            This script allows creation of admin users. Current security token:
            <div class="security-token"><?php echo htmlspecialchars($SECURITY_TOKEN); ?></div>
            Change the token in the script for additional security.
        </div>

        <?php if($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <input type="hidden" name="security_token" value="<?php echo htmlspecialchars($SECURITY_TOKEN); ?>">

            <div class="form-group">
                <label for="name">Full Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" required placeholder="Enter admin full name">
            </div>

            <div class="form-group">
                <label for="username">Username <span class="required">*</span></label>
                <input type="text" id="username" name="username" required placeholder="Enter username for login">
            </div>

            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" required placeholder="Enter email address">
            </div>

            <div class="form-group">
                <label for="password">Password <span class="required">*</span></label>
                <input type="password" id="password" name="password" required placeholder="Enter password (min 6 characters)" minlength="6">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" placeholder="Enter phone number">
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" placeholder="Enter address"></textarea>
            </div>

            <button type="submit" name="create_admin" class="btn">
                🔐 Create Admin User
            </button>
        </form>

        <?php if($existing_admins && $existing_admins->count() > 0): ?>
            <div class="existing-admins">
                <h3>📋 Existing Admin Users (<?php echo $existing_admins->count(); ?>)</h3>
                <ul class="admin-list">
                    <?php foreach($existing_admins->results() as $admin): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($admin->name); ?></strong><br>
                            Username: <?php echo htmlspecialchars($admin->username); ?> |
                            Email: <?php echo htmlspecialchars($admin->email); ?><br>
                            <small>Created: <?php echo $admin->datecreated; ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="existing-admins">
                <h3>📋 Existing Admin Users</h3>
                <p>No admin users found in the system.</p>
            </div>
        <?php endif; ?>

        <div class="security-note" style="margin-top: 30px;">
            <strong>🔗 Quick Links:</strong><br>
            <a href="https://wafeeq.com/dashboard/ar/login" target="_blank">Admin Dashboard Login</a> |
            <a href="https://wafeeq.com/" target="_blank">Wafeeq Homepage</a>
        </div>
    </div>
</body>
</html>