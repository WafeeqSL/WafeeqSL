<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 80);

$message = "";
$params = explode("/" , $_GET["url"]);
$request_id = $params[count($params) - 1];
$item_id = $request_id;

// Check for success messages after redirect
if(isset($_GET['updated']) && $_GET['updated'] == '1') {
    $message = '<div class="alert alert-success">Coupon updated successfully!</div>';
} elseif(isset($_GET['created']) && $_GET['created'] == '1') {
    $message = '<div class="alert alert-success">Coupon created successfully!</div>';
}

// Delete action
if(isset($_GET['action']) && $_GET['action'] == 'delete') {
    $result = $obj_db->delete('coupons', array('id', '=', $item_id));
    if($result) {
        header("Location: " . URL_HOST_Dashboard . $obj_lg->GETLANG() . "/coupons");
        exit();
    } else {
        $message = '<div class="alert alert-danger">Error deleting coupon.</div>';
    }
}

// Get existing coupon data
$coupon_data = $obj_db->get('coupons', '*', array('id', '=', $item_id));
if($coupon_data->count() == 0) {
    header("Location: " . URL_HOST_Dashboard . $obj_lg->GETLANG() . "/coupons");
    exit();
}

$coupon = $coupon_data->first();

$code = $coupon->code;
$name_en = $coupon->name_en;
$name_ar = $coupon->name_ar;
$description_en = $coupon->description_en;
$description_ar = $coupon->description_ar;
$discount_type = $coupon->discount_type;
$discount_value = $coupon->discount_value;
$min_amount = $coupon->min_amount;
$max_discount = $coupon->max_discount;
$usage_limit = $coupon->usage_limit;
$valid_from = date('Y-m-d', strtotime($coupon->valid_from));
$valid_until = date('Y-m-d', strtotime($coupon->valid_until));
$applicable_to = $coupon->applicable_to;
//$applicable_items = $coupon->applicable_items;
$is_active = $coupon->is_active;
if (!empty($_POST['applicable_courses'])) {
    $applicable_items = array_merge($applicable_items, $_POST['applicable_courses']);
}

// Check if applicable_categories exists and is not empty
if (!empty($_POST['applicable_categories'])) {
    $applicable_items = array_merge($applicable_items, $_POST['applicable_categories']);
}

if(isset($_POST['save'])) {
    $code = strip_tags($_POST["code"]);
    $name_en = strip_tags($_POST["name_en"]);
    $name_ar = strip_tags($_POST["name_ar"]);
    $description_en = $_POST["description_en"];
    $description_ar = $_POST["description_ar"];
    $discount_type = strip_tags($_POST["discount_type"]);
    $discount_value = floatval($_POST["discount_value"]);
    $min_amount = $_POST["min_amount"] ? floatval($_POST["min_amount"]) : null;
    $max_discount = $_POST["max_discount"] ? floatval($_POST["max_discount"]) : null;
    $usage_limit = $_POST["usage_limit"] ? intval($_POST["usage_limit"]) : null;
    $valid_from = $_POST["valid_from"];
    $valid_until = $_POST["valid_until"];
    $applicable_to = strip_tags($_POST["applicable_to"]);
    $applicable_items = $_POST["applicable_items"];
    $is_active = isset($_POST["is_active"]) ? 1 : 0;

    // Validation
    $errors = array();
    
    if(empty($code)) {
        $errors[] = "Coupon code is required";
    } else {
        // Check if code already exists (exclude current coupon)
        $existing = $obj_db->query("SELECT * FROM coupons WHERE code = ? AND id != ?", array($code, $item_id));
        if($existing->count() > 0) {
            $errors[] = "Coupon code already exists";
        }
    }
    
    if(empty($name_en)) $errors[] = "English name is required";
    if(empty($name_ar)) $errors[] = "Arabic name is required";
    if($discount_value <= 0) $errors[] = "Discount value must be greater than 0";
    if($discount_type == 'percentage' && $discount_value > 100) $errors[] = "Percentage discount cannot exceed 100%";
    if(strtotime($valid_until) <= strtotime($valid_from)) $errors[] = "End date must be after start date";

    if(count($errors) == 0) {
        $data = array(
            'code' => $code,
            'name_en' => $name_en,
            'name_ar' => $name_ar,
            'description_en' => $description_en,
            'description_ar' => $description_ar,
            'discount_type' => $discount_type,
            'discount_value' => $discount_value,
            'min_amount' => $min_amount,
            'max_discount' => $max_discount,
            'usage_limit' => $usage_limit,
            'valid_from' => $valid_from . ' 00:00:00',
            'valid_until' => $valid_until . ' 23:59:59',
            'applicable_to' => $applicable_to,
            'applicable_items' => $applicable_items,
            'is_active' => $is_active
        );

        $result = $obj_db->update('coupons', array("id" => $item_id), $data);
        if($result) {
            $message = '<div class="alert alert-success">Coupon updated successfully!</div>';
            // Redirect to prevent resubmission
            header("Location: " . URL_HOST_Dashboard . $obj_lg->GETLANG() . "/coupons-edit/" . $item_id . "?updated=1");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Error updating coupon. Please try again.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">'. implode('<br>', $errors) .'</div>';
    }
}

// Get courses and categories for applicable items
$categories = $obj_db->get('categories', '*', array('id', '>', 0));



$html_categories = "";
if($categories->count() > 0) {
    foreach($categories->results() as $category) {
        $cat_name = ($obj_lg->GETLANG() == "en") ? $category->name_en : $category->name_ar;
        $selected = "";
        if($applicable_items && strpos($applicable_items, $category->id) !== false) {
            $selected = "selected";
        }
        $html_categories .= '<option value="'.$category->id.'" '.$selected.'>'.$cat_name.'</option>';
    }
}

$courses = $obj_db->query("
    SELECT id, name_en, name_ar 
    FROM courses 
    WHERE is_active = 1 
    ORDER BY name_en
");
$html_courses = "";
if($courses && $courses->count() > 0) {
    foreach($courses->results() as $course) {
        $course_name = ($obj_lg->GETLANG() == "en") ? $course->name_en : $course->name_ar;
        $selected = "";
        if($applicable_items && strpos($applicable_items, $course->id) !== false) {
            $selected = "selected";
        }
        $html_courses .= '<option value="'.$course->id.'" '.$selected.'>'.$course_name.'</option>';
    }
}
// Get usage statistics
$usage_stats = $obj_db->get('coupon_usage', '*', array('coupon_id', '=', $item_id));
$total_usage = $usage_stats->count();
$total_discount_given = 0;
if($total_usage > 0) {
    foreach($usage_stats->results() as $usage) {
        $total_discount_given += $usage->discount_amount;
    }
}

view::replace("[message]", $message);
view::replace("[code]", $code);
view::replace("[name_en]", $name_en);
view::replace("[name_ar]", $name_ar);
view::replace("[description_en]", $description_en);
view::replace("[description_ar]", $description_ar);
view::replace("[discount_type]", $discount_type);
view::replace("[discount_value]", $discount_value);
view::replace("[min_amount]", $min_amount);
view::replace("[max_discount]", $max_discount);
view::replace("[usage_limit]", $usage_limit);
view::replace("[valid_from]", $valid_from);
view::replace("[valid_until]", $valid_until);
view::replace("[applicable_to]", $applicable_to);
view::replace("[applicable_items]", $applicable_items);
view::replace("[is_active]", $is_active);
view::replace("[html_courses]", $html_courses);
view::replace("[html_categories]", $html_categories);
view::replace("[total_usage]", $total_usage);
view::replace("[total_discount_given]", number_format($total_discount_given, 2));
view::replace("[request_id]", $request_id);
view::display();
?>