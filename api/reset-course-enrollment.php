<?php
// Reset Course Enrollment for Testing
// WARNING: This will delete enrollment and transaction records
require_once '../init.php';

$db = DB::getInstance();

if(isset($_POST["reset_token"]) && $_POST["reset_token"] == "RESET_ENROLLMENT_123") {
    $course_id = isset($_POST["course_id"]) ? intval($_POST["course_id"]) : 0;
    $user_id = isset($_POST["user_id"]) ? intval($_POST["user_id"]) : 0;
    
    if($course_id > 0 && $user_id > 0) {
        $results = [];
        
        // Remove user_course enrollment
        $enrollment_deleted = $db->query("DELETE FROM user_course WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
        $results["enrollment_deleted"] = $enrollment_deleted;
        
        // Remove transaction records
        $transaction_deleted = $db->query("DELETE FROM transaction WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
        $results["transaction_deleted"] = $transaction_deleted;
        
        // Remove coupon usage records if table exists
        try {
            $coupon_usage_deleted = $db->query("DELETE FROM coupon_usage WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
            $results["coupon_usage_deleted"] = $coupon_usage_deleted;
        } catch(Exception $e) {
            $results["coupon_usage_deleted"] = "table_not_exists";
        }
        
        echo json_encode([
            "status" => "success",
            "message" => "Enrollment and transactions reset successfully",
            "course_id" => $course_id,
            "user_id" => $user_id,
            "results" => $results
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "Invalid course_id or user_id"
        ], JSON_PRETTY_PRINT);
    }
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid reset token or missing parameters",
        "usage" => "POST with reset_token=RESET_ENROLLMENT_123, course_id, user_id"
    ], JSON_PRETTY_PRINT);
}
?>