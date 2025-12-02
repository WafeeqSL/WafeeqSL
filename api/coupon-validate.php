<?php
require_once '../init.php';

header('Content-Type: application/json');

$db = DB::getInstance();
$response = array(
    'success' => false,
    'message' => '',
    'discount' => 0,
    'discount_amount' => 0,
    'final_amount' => 0,
    'coupon_data' => null
);

if(isset($_POST["token"]) && $_POST["token"] == "REEMSHWKY"){
    
    $coupon_code = isset($_POST["coupon_code"]) ? strtoupper(strip_tags($_POST["coupon_code"])) : "";
    $course_id = isset($_POST["course_id"]) ? intval($_POST["course_id"]) : 0;
    $user_id = isset($_POST["user_id"]) ? intval($_POST["user_id"]) : 0;
    $amount = isset($_POST["amount"]) ? floatval($_POST["amount"]) : 0;
    
    if(empty($coupon_code)) {
        $response['message'] = 'Coupon code is required';
        echo json_encode($response);
        exit();
    }
    
    if($amount <= 0) {
        $response['message'] = 'Invalid amount';
        echo json_encode($response);
        exit();
    }
    
    // Get coupon from database
    $coupon_result = $db->get('coupons', '*', array('code', '=', $coupon_code));
    
    if($coupon_result->count() == 0) {
        $response['message'] = 'Invalid coupon code';
        echo json_encode($response);
        exit();
    }
    
    $coupon = $coupon_result->first();
    
    // Check if coupon is active
    if($coupon->is_active != 1) {
        $response['message'] = 'This coupon is not active';
        echo json_encode($response);
        exit();
    }
    
    // Check validity dates
    $now = date('Y-m-d H:i:s');
    if($now < $coupon->valid_from) {
        $response['message'] = 'This coupon is not yet valid';
        echo json_encode($response);
        exit();
    }
    
    if($now > $coupon->valid_until) {
        $response['message'] = 'This coupon has expired';
        echo json_encode($response);
        exit();
    }
    
    // Check usage limit
    if($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
        $response['message'] = 'This coupon has reached its usage limit';
        echo json_encode($response);
        exit();
    }
    
    // Check minimum amount
    if($coupon->min_amount && $amount < $coupon->min_amount) {
        $response['message'] = 'Minimum order amount of ' . $coupon->min_amount . ' SAR required';
        echo json_encode($response);
        exit();
    }
    
    // Check if user has already used this coupon
    if($user_id > 0) {
        $usage_check = $db->query("SELECT * FROM coupon_usage WHERE coupon_id = ? AND user_id = ? AND status = 'completed'", 
                                  array($coupon->id, $user_id));
        if($usage_check->count() > 0) {
            $response['message'] = 'You have already used this coupon';
            echo json_encode($response);
            exit();
        }
    }
    
    // Check applicable courses/categories
    if($course_id > 0 && $coupon->applicable_to != 'all') {
        $applicable = false;
        
        if($coupon->applicable_to == 'specific_courses') {
            $applicable_items = json_decode($coupon->applicable_items, true);
            if($applicable_items && in_array($course_id, $applicable_items)) {
                $applicable = true;
            }
        } 
        elseif($coupon->applicable_to == 'specific_categories') {
            // Get course category
            $course_result = $db->get('courses', 'category_id', array('id', '=', $course_id));
            if($course_result->count() > 0) {
                $course = $course_result->first();
                $applicable_items = json_decode($coupon->applicable_items, true);
                if($applicable_items && in_array($course->category_id, $applicable_items)) {
                    $applicable = true;
                }
            }
        }
        
        if(!$applicable) {
            $response['message'] = 'This coupon is not applicable to the selected course';
            echo json_encode($response);
            exit();
        }
    }
    
    // Calculate discount
    $discount_amount = 0;
    
    if($coupon->discount_type == 'percentage') {
        $discount_amount = ($amount * $coupon->discount_value) / 100;
        
        // Apply maximum discount limit
        if($coupon->max_discount && $discount_amount > $coupon->max_discount) {
            $discount_amount = $coupon->max_discount;
        }
    } else {
        $discount_amount = $coupon->discount_value;
        
        // Discount cannot exceed the total amount
        if($discount_amount > $amount) {
            $discount_amount = $amount;
        }
    }
    
    $final_amount = $amount - $discount_amount;
    
    // Ensure final amount is not negative
    if($final_amount < 0) {
        $final_amount = 0;
    }
    
    $response['success'] = true;
    $response['message'] = 'Coupon applied successfully';
    $response['discount'] = $coupon->discount_value;
    $response['discount_type'] = $coupon->discount_type;
    $response['discount_amount'] = number_format($discount_amount, 2);
    $response['final_amount'] = number_format($final_amount, 2);
    $response['coupon_data'] = array(
        'id' => $coupon->id,
        'code' => $coupon->code,
        'name_en' => $coupon->name_en,
        'name_ar' => $coupon->name_ar,
        'discount_type' => $coupon->discount_type,
        'discount_value' => $coupon->discount_value
    );
    
} else {
    $response['message'] = 'Invalid token';
}

echo json_encode($response);
?>