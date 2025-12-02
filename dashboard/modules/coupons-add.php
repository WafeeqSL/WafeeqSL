<?php
// Check if coupons table exists
try {
    $table_check = $obj_db->query("SHOW TABLES LIKE 'coupons'");
    if($table_check->count() == 0) {
        echo '<div style="padding: 20px; text-align: center; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; margin: 20px;">';
        echo '<h4>⚠️ Coupon System Not Set Up</h4>';
        echo '<p>Please import the <code>coupons_system.sql</code> file first.</p>';
        echo '<p><a href="../coupons_system.sql" class="btn btn-primary" download>Download SQL File</a></p>';
        echo '<p><a href="coupons" class="btn btn-secondary">Back to Coupons</a></p>';
        echo '</div>';
        return;
    }
} catch(Exception $e) {
    echo '<div style="padding: 20px; text-align: center; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;">';
    echo '<h4>❌ Database Error</h4>';
    echo '<p>Error: ' . $e->getMessage() . '</p>';
    echo '</div>';
    return;
}

view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 80);

$message = "";
$code = "";
$name_en = "";
$name_ar = "";
$description_en = "";
$description_ar = "";
$discount_type = "percentage";
$discount_value = "";
$min_amount = "";
$max_discount = "";
$usage_limit = "";
$valid_from = date('Y-m-d');
$valid_until = date('Y-m-d', strtotime('+1 month'));
$applicable_to = "all";
$applicable_items = "";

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
    // $applicable_items = $_POST["applicable_items"];
    if (!empty($_POST['applicable_courses'])) {
    $applicable_items = array_merge($applicable_items, $_POST['applicable_courses']);
}

// Check if applicable_categories exists and is not empty
if (!empty($_POST['applicable_categories'])) {
    $applicable_items = array_merge($applicable_items, $_POST['applicable_categories']);
}

    // Validation
    $errors = array();
    
    if(empty($code)) {
        $errors[] = "Coupon code is required";
    } else {
        // Check if code already exists
        $existing = $obj_db->get('coupons', '*', array('code', '=', $code));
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
            'is_active' => 1,
            'created_by' => $_SESSION['userdata_admin']->id ?? 1
        );

        $result = $obj_db->insert('coupons', $data);
        if($result) {
            // Get the inserted coupon ID and redirect to edit page
            $new_coupon_id = $obj_db->lastInsertId();
            header("Location: " . URL_HOST_Dashboard . $obj_lg->GETLANG() . "/coupons-edit/" . $new_coupon_id . "?created=1");
            exit();
        } else {
            $message = '<div class="alert alert-danger">Error creating coupon. Please try again.</div>';
        }
    } else {
        $message = '<div class="alert alert-danger">'. implode('<br>', $errors) .'</div>';
    }
}

// Get courses and categories for applicable items
$courses = $obj_db->query("
    SELECT id, name_en, name_ar 
    FROM courses 
    WHERE is_active = 1 
    ORDER BY name_en
");
$categories = $obj_db->get('categories', '*', array('id', '>', 0));



$html_categories = "";
if($categories->count() > 0) {
    foreach($categories->results() as $category) {
        $cat_name = ($obj_lg->GETLANG() == "en") ? $category->name_en : $category->name_ar;
        $html_categories .= '<option value="'.$category->id.'">'.$cat_name.'</option>';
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
        $html_courses .= '<option value="'.$course->id.'">'.$course_name.'</option>';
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

// Language-specific placeholders
$code_placeholder = ($obj_lg->GETLANG() == "en") ? "e.g., SAVE20" : "مثال: SAVE20";
$name_en_placeholder = ($obj_lg->GETLANG() == "en") ? "Summer Sale 20%" : "Summer Sale 20%";
$name_ar_placeholder = ($obj_lg->GETLANG() == "en") ? "تخفيض الصيف 20%" : "تخفيض الصيف 20%";
$desc_en_placeholder = ($obj_lg->GETLANG() == "en") ? "Special summer discount for all courses" : "Special summer discount for all courses";
$desc_ar_placeholder = ($obj_lg->GETLANG() == "en") ? "خصم خاص للصيف على جميع الدورات" : "خصم خاص للصيف على جميع الدورات";

view::replace("[code_placeholder]", $code_placeholder);
view::replace("[name_en_placeholder]", $name_en_placeholder);
view::replace("[name_ar_placeholder]", $name_ar_placeholder);
view::replace("[desc_en_placeholder]", $desc_en_placeholder);
view::replace("[desc_ar_placeholder]", $desc_ar_placeholder);
view::replace("[html_courses]", $html_courses);
view::replace("[html_categories]", $html_categories);
view::display();
?>