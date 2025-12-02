<?php
require_once("init.php");
$db = DB::getInstance();

echo "<!DOCTYPE html><html><head><title>Reset User Courses</title>";
echo "<style>
body{font-family:Arial;padding:20px;background:#f5f5f5;} 
.container{max-width:800px;margin:0 auto;background:white;padding:30px;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.1);}
.ok{color:green;background:#e8f5e9;padding:10px;border-radius:5px;margin:10px 0;} 
.error{color:red;background:#ffebee;padding:10px;border-radius:5px;margin:10px 0;} 
.warning{color:orange;background:#fff3e0;padding:10px;border-radius:5px;margin:10px 0;}
.form-group{margin:15px 0;}
label{display:block;margin-bottom:5px;font-weight:bold;}
input,select{padding:8px;width:200px;border:1px solid #ddd;border-radius:4px;}
button{background:#007cba;color:white;padding:10px 20px;border:none;border-radius:4px;cursor:pointer;margin:10px 5px 0 0;}
button:hover{background:#005a87;}
button.danger{background:#d32f2f;}
button.danger:hover{background:#b71c1c;}
table{width:100%;border-collapse:collapse;margin:20px 0;}
th,td{padding:10px;border:1px solid #ddd;text-align:left;}
th{background:#f5f5f5;}
.stats{display:flex;gap:20px;margin:20px 0;}
.stat-box{background:#e3f2fd;padding:15px;border-radius:5px;flex:1;text-align:center;}
</style></head><body>";

echo "<div class='container'>";
echo "<h1>🔄 Reset User Courses</h1>";
echo "<p>This tool allows you to delete user course enrollments and related data.</p>";

// Get some statistics first
try {
    $total_enrollments = $db->query("SELECT COUNT(*) as count FROM user_course")->first()->count;
    $total_transactions = $db->query("SELECT COUNT(*) as count FROM transaction")->first()->count;
    $total_users = $db->query("SELECT COUNT(*) as count FROM users")->first()->count;
    $total_courses = $db->query("SELECT COUNT(*) as count FROM course WHERE active = 1")->first()->count;
    
    echo "<div class='stats'>";
    echo "<div class='stat-box'><strong>{$total_users}</strong><br>Total Users</div>";
    echo "<div class='stat-box'><strong>{$total_courses}</strong><br>Active Courses</div>";
    echo "<div class='stat-box'><strong>{$total_enrollments}</strong><br>Enrollments</div>";
    echo "<div class='stat-box'><strong>{$total_transactions}</strong><br>Transactions</div>";
    echo "</div>";
} catch(Exception $e) {
    echo "<div class='error'>Error getting statistics: " . $e->getMessage() . "</div>";
}

// Handle form submission
if(isset($_POST['action'])) {
    $action = $_POST['action'];
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $course_id = isset($_POST['course_id']) ? intval($_POST['course_id']) : 0;
    $confirm_token = isset($_POST['confirm_token']) ? $_POST['confirm_token'] : '';
    
    if($confirm_token !== 'CONFIRM_RESET_USER_COURSES') {
        echo "<div class='error'>❌ Invalid confirmation token. Please type 'CONFIRM_RESET_USER_COURSES' exactly.</div>";
    } else {
        try {
            $results = [];
            
            switch($action) {
                case 'reset_specific_user_course':
                    if($user_id > 0 && $course_id > 0) {
                        // Delete specific user-course enrollment
                        $deleted_enrollment = $db->query("DELETE FROM user_course WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
                        $results['enrollment_deleted'] = $deleted_enrollment;
                        
                        // Delete related transactions
                        $deleted_transactions = $db->query("DELETE FROM transaction WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
                        $results['transactions_deleted'] = $deleted_transactions;
                        
                        // Delete coupon usage if table exists
                        try {
                            $deleted_coupon_usage = $db->query("DELETE FROM coupon_usage WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
                            $results['coupon_usage_deleted'] = $deleted_coupon_usage;
                        } catch(Exception $e) {
                            $results['coupon_usage_deleted'] = 'table_not_exists';
                        }
                        
                        echo "<div class='ok'>✅ Successfully reset enrollment for User ID {$user_id} in Course ID {$course_id}</div>";
                    } else {
                        echo "<div class='error'>❌ Please provide valid User ID and Course ID</div>";
                    }
                    break;
                    
                case 'reset_all_user_courses':
                    if($user_id > 0) {
                        // Delete all enrollments for specific user
                        $deleted_enrollments = $db->query("DELETE FROM user_course WHERE user_id = ?", array($user_id));
                        $results['enrollments_deleted'] = $deleted_enrollments;
                        
                        // Delete all transactions for user
                        $deleted_transactions = $db->query("DELETE FROM transaction WHERE user_id = ?", array($user_id));
                        $results['transactions_deleted'] = $deleted_transactions;
                        
                        // Delete coupon usage for user
                        try {
                            $deleted_coupon_usage = $db->query("DELETE FROM coupon_usage WHERE user_id = ?", array($user_id));
                            $results['coupon_usage_deleted'] = $deleted_coupon_usage;
                        } catch(Exception $e) {
                            $results['coupon_usage_deleted'] = 'table_not_exists';
                        }
                        
                        echo "<div class='ok'>✅ Successfully reset ALL enrollments for User ID {$user_id}</div>";
                    } else {
                        echo "<div class='error'>❌ Please provide valid User ID</div>";
                    }
                    break;
                    
                case 'reset_course_enrollments':
                    if($course_id > 0) {
                        // Delete all enrollments for specific course
                        $deleted_enrollments = $db->query("DELETE FROM user_course WHERE course_id = ?", array($course_id));
                        $results['enrollments_deleted'] = $deleted_enrollments;
                        
                        // Delete all transactions for course
                        $deleted_transactions = $db->query("DELETE FROM transaction WHERE course_id = ?", array($course_id));
                        $results['transactions_deleted'] = $deleted_transactions;
                        
                        // Delete coupon usage for course
                        try {
                            $deleted_coupon_usage = $db->query("DELETE FROM coupon_usage WHERE course_id = ?", array($course_id));
                            $results['coupon_usage_deleted'] = $deleted_coupon_usage;
                        } catch(Exception $e) {
                            $results['coupon_usage_deleted'] = 'table_not_exists';
                        }
                        
                        echo "<div class='ok'>✅ Successfully reset ALL enrollments for Course ID {$course_id}</div>";
                    } else {
                        echo "<div class='error'>❌ Please provide valid Course ID</div>";
                    }
                    break;
                    
                case 'reset_all_enrollments':
                    // WARNING: This deletes ALL data
                    $deleted_enrollments = $db->query("DELETE FROM user_course");
                    $results['enrollments_deleted'] = $deleted_enrollments;
                    
                    $deleted_transactions = $db->query("DELETE FROM transaction");
                    $results['transactions_deleted'] = $deleted_transactions;
                    
                    try {
                        $deleted_coupon_usage = $db->query("DELETE FROM coupon_usage");
                        $results['coupon_usage_deleted'] = $deleted_coupon_usage;
                    } catch(Exception $e) {
                        $results['coupon_usage_deleted'] = 'table_not_exists';
                    }
                    
                    echo "<div class='ok'>✅ Successfully reset ALL enrollments and transactions (COMPLETE RESET)</div>";
                    echo "<div class='warning'>⚠️ This action deleted ALL user course data from the system!</div>";
                    break;
            }
            
            echo "<div class='ok'>";
            echo "<h3>Reset Results:</h3>";
            echo "<ul>";
            foreach($results as $key => $value) {
                echo "<li>{$key}: " . ($value === true ? "Success" : ($value === false ? "Failed" : $value)) . "</li>";
            }
            echo "</ul>";
            echo "</div>";
            
        } catch(Exception $e) {
            echo "<div class='error'>❌ Error during reset: " . $e->getMessage() . "</div>";
        }
    }
}

// Display current enrollments
echo "<h2>📊 Current Enrollments</h2>";
try {
    $enrollments = $db->query("
        SELECT uc.*, u.name, u.email, c.title_en as course_title 
        FROM user_course uc 
        LEFT JOIN users u ON uc.user_id = u.id 
        LEFT JOIN course c ON uc.course_id = c.id 
        ORDER BY uc.id DESC 
        LIMIT 20
    ");
    
    if($enrollments->count() > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>User</th><th>Email</th><th>Course</th><th>User ID</th><th>Course ID</th></tr>";
        foreach($enrollments->results() as $enrollment) {
            echo "<tr>";
            echo "<td>{$enrollment->id}</td>";
            echo "<td>{$enrollment->name}</td>";
            echo "<td>{$enrollment->email}</td>";
            echo "<td>{$enrollment->course_title}</td>";
            echo "<td>{$enrollment->user_id}</td>";
            echo "<td>{$enrollment->course_id}</td>";
            echo "</tr>";
        }
        echo "</table>";
        if($enrollments->count() == 20) {
            echo "<p><em>Showing first 20 enrollments...</em></p>";
        }
    } else {
        echo "<div class='warning'>No enrollments found in database.</div>";
    }
} catch(Exception $e) {
    echo "<div class='error'>Error loading enrollments: " . $e->getMessage() . "</div>";
}

?>

<h2>🗑️ Reset Options</h2>

<form method="POST" onsubmit="return confirm('Are you sure you want to perform this reset action? This cannot be undone!');">
    
    <h3>1. Reset Specific User-Course Enrollment</h3>
    <div class="form-group">
        <label>User ID:</label>
        <input type="number" name="user_id" placeholder="Enter user ID" min="1">
    </div>
    <div class="form-group">
        <label>Course ID:</label>
        <input type="number" name="course_id" placeholder="Enter course ID" min="1">
    </div>
    <div class="form-group">
        <label>Confirmation Token:</label>
        <input type="text" name="confirm_token" placeholder="Type: CONFIRM_RESET_USER_COURSES" required>
    </div>
    <button type="submit" name="action" value="reset_specific_user_course">Reset Specific Enrollment</button>
    
    <hr style="margin: 30px 0;">
    
    <h3>2. Reset ALL Courses for Specific User</h3>
    <div class="form-group">
        <label>User ID:</label>
        <input type="number" name="user_id" placeholder="Enter user ID" min="1">
    </div>
    <div class="form-group">
        <label>Confirmation Token:</label>
        <input type="text" name="confirm_token" placeholder="Type: CONFIRM_RESET_USER_COURSES" required>
    </div>
    <button type="submit" name="action" value="reset_all_user_courses" class="danger">Reset All User Enrollments</button>
    
    <hr style="margin: 30px 0;">
    
    <h3>3. Reset ALL Enrollments for Specific Course</h3>
    <div class="form-group">
        <label>Course ID:</label>
        <input type="number" name="course_id" placeholder="Enter course ID" min="1">
    </div>
    <div class="form-group">
        <label>Confirmation Token:</label>
        <input type="text" name="confirm_token" placeholder="Type: CONFIRM_RESET_USER_COURSES" required>
    </div>
    <button type="submit" name="action" value="reset_course_enrollments" class="danger">Reset All Course Enrollments</button>
    
    <hr style="margin: 30px 0;">
    
    <h3>4. ⚠️ DANGER: Reset ALL Enrollments (Complete System Reset)</h3>
    <div class="warning">
        <strong>WARNING:</strong> This will delete ALL user course enrollments, transactions, and coupon usage data from the entire system. This action cannot be undone!
    </div>
    <div class="form-group">
        <label>Confirmation Token:</label>
        <input type="text" name="confirm_token" placeholder="Type: CONFIRM_RESET_USER_COURSES" required>
    </div>
    <button type="submit" name="action" value="reset_all_enrollments" class="danger">🚨 RESET EVERYTHING</button>
    
</form>

<div style="margin-top: 40px; padding: 20px; background: #e8f5e9; border-radius: 5px;">
    <h3>📋 What This Script Does:</h3>
    <ul>
        <li><strong>user_course table:</strong> Deletes enrollment records</li>
        <li><strong>transaction table:</strong> Deletes payment/transaction records</li>
        <li><strong>coupon_usage table:</strong> Deletes coupon usage records (if exists)</li>
    </ul>
    
    <h3>🔒 Safety Features:</h3>
    <ul>
        <li>Requires confirmation token for all operations</li>
        <li>Shows current enrollments before reset</li>
        <li>Provides detailed results after each operation</li>
        <li>Handles missing tables gracefully</li>
    </ul>
</div>

</div>
</body></html>