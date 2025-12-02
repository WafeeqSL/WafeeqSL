<?php
// Debug Course Enrollment Issues
require_once '../init.php';

$db = DB::getInstance();
$print_data = "";
$print_message = "success";

function checkFound($arr , $course_id , $user_id){
    foreach($arr as $row){
        if($course_id == $row->course_id && $user_id == $row->user_id) return true;
    }
    return false;
}

if(isset($_POST["token"]) || isset($_GET["debug"])){
    $course_id = isset($_POST["course_id"]) ? strip_tags($_POST["course_id"]) : (isset($_GET["course_id"]) ? $_GET["course_id"] : 22);
    $user_id = isset($_POST["user_id"]) ? strip_tags($_POST["user_id"]) : (isset($_GET["user_id"]) ? $_GET["user_id"] : 1);
    
    // Get user data
    $row_user = $db->get('users',"*",array('id',"=",$user_id));
    $user_exists = $row_user->count() > 0;
    
    $debug_info = [
        "course_id" => $course_id,
        "user_id" => $user_id,
        "user_exists" => $user_exists,
        "user_complete_profile" => false,
        "already_enrolled" => false,
        "has_transaction" => false,
        "can_create_enrollment" => false,
        "can_create_transaction" => false,
        "user_data" => null,
        "enrollments" => [],
        "transactions" => []
    ];
    
    if($user_exists) {
        $obj_user = $row_user->first();
        $debug_info["user_data"] = [
            "name" => $obj_user->name,
            "lastname" => $obj_user->lastname,
            "email" => $obj_user->email,
            "mobile" => $obj_user->mobile
        ];
        
        // Check if profile is complete
        $profile_complete = ($obj_user->mobile != "" && $obj_user->lastname != "" && 
                           $obj_user->name != "" && $obj_user->email != "");
        $debug_info["user_complete_profile"] = $profile_complete;
        
        if($profile_complete) {
            // Check enrollments
            $result_course = $db->get('user_course',"*",array('id',">",0));
            $course_list = $result_course->results();
            $debug_info["enrollments"] = array_filter($course_list, function($enrollment) use ($user_id) {
                return $enrollment->user_id == $user_id;
            });
            
            $already_enrolled = checkFound($course_list, $course_id, $user_id);
            $debug_info["already_enrolled"] = $already_enrolled;
            $debug_info["can_create_enrollment"] = !$already_enrolled;
            
            // Check transactions
            $arr_transaction = $db->get('transaction',"*",array('user_id',"=",$user_id));
            $transaction_list = [];
            if($arr_transaction->count() > 0){
                $transaction_list = $arr_transaction->results();
            }
            $debug_info["transactions"] = array_filter($transaction_list, function($transaction) use ($course_id) {
                return $transaction->course_id == $course_id;
            });
            
            $has_transaction = checkFound($transaction_list, $course_id, $user_id);
            $debug_info["has_transaction"] = $has_transaction;
            $debug_info["can_create_transaction"] = !$has_transaction;
            
            // Overall status
            $debug_info["overall_status"] = [
                "can_proceed" => !$already_enrolled && !$has_transaction,
                "blocking_reason" => $already_enrolled ? "already_enrolled" : ($has_transaction ? "has_transaction" : "none")
            ];
        }
    }
    
    $print_data = $debug_info;
}

$array_print = [
    "data" => $print_data,
    "message" => $print_message,
];

header('Content-Type: application/json');
echo json_encode($array_print, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
?>