<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 80);

$params = explode("/" , $_GET["url"]);
$request_id = $params[count($params) - 1];
$item_id = $request_id;

// Get coupon data
$coupon_data = $obj_db->get('coupons', '*', array('id', '=', $item_id));
if($coupon_data->count() == 0) {
    header("Location: " . URL_HOST_Dashboard . $obj_lg->GETLANG() . "/coupons");
    exit();
}

$coupon = $coupon_data->first();

// Get usage statistics
$usage_stats = $obj_db->get('coupon_usage', '*', array('coupon_id', '=', $item_id));
$total_usage = $usage_stats->count();
$total_discount_given = 0;
$recent_usage = array();

if($total_usage > 0) {
    foreach($usage_stats->results() as $usage) {
        $total_discount_given += $usage->discount_amount;
    }
    
    // Get recent usage with user and course details
    $recent_usage_data = $obj_db->query("
        SELECT cu.*, u.name as user_name, u.email as user_email, c.name_en as course_name_en, c.name_ar as course_name_ar
        FROM coupon_usage cu
        LEFT JOIN users u ON cu.user_id = u.id
        LEFT JOIN courses c ON cu.course_id = c.id
        WHERE cu.coupon_id = ?
        ORDER BY cu.datecreated DESC
        LIMIT 10
    ", array($item_id));
    
    if($recent_usage_data && $recent_usage_data->count() > 0) {
        $recent_usage = $recent_usage_data->results();
    }
}

// Calculate status
$now = date('Y-m-d H:i:s');
$is_expired = $now > $coupon->valid_until;
$is_limit_reached = $coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit;

if($coupon->is_active == 1 && !$is_expired && !$is_limit_reached) {
    $status = '<span class="badge bg-success">Active</span>';
    $status_text = 'Active';
} elseif($is_expired) {
    $status = '<span class="badge bg-warning">Expired</span>';
    $status_text = 'Expired';
} elseif($is_limit_reached) {
    $status = '<span class="badge bg-warning">Limit Reached</span>';
    $status_text = 'Limit Reached';
} else {
    $status = '<span class="badge bg-secondary">Inactive</span>';
    $status_text = 'Inactive';
}

// Format discount display
if($coupon->discount_type == 'percentage') {
    $discount_display = $coupon->discount_value . '%';
} else {
    $discount_display = $coupon->discount_value . ' SAR';
}

// Recent usage HTML
$html_recent_usage = '';
if(count($recent_usage) > 0) {
    foreach($recent_usage as $usage) {
        $course_name = ($obj_lg->GETLANG() == "en") ? $usage->course_name_en : $usage->course_name_ar;
        $html_recent_usage .= '<tr>';
        $html_recent_usage .= '<td>' . date('Y-m-d H:i', strtotime($usage->datecreated)) . '</td>';
        $html_recent_usage .= '<td>' . $usage->user_name . '<br><small>' . $usage->user_email . '</small></td>';
        $html_recent_usage .= '<td>' . $course_name . '</td>';
        $html_recent_usage .= '<td>' . number_format($usage->original_amount, 2) . ' SAR</td>';
        $html_recent_usage .= '<td>' . number_format($usage->discount_amount, 2) . ' SAR</td>';
        $html_recent_usage .= '<td>' . number_format($usage->final_amount, 2) . ' SAR</td>';
        $html_recent_usage .= '<td><span class="badge bg-' . ($usage->status == 'completed' ? 'success' : ($usage->status == 'pending' ? 'warning' : 'danger')) . '">' . ucfirst($usage->status) . '</span></td>';
        $html_recent_usage .= '</tr>';
    }
} else {
    $html_recent_usage = '<tr><td colspan="7" class="text-center">No usage records found</td></tr>';
}

// Set view variables
view::replace("[coupon_code]", $coupon->code);
view::replace("[coupon_name_en]", $coupon->name_en);
view::replace("[coupon_name_ar]", $coupon->name_ar);
view::replace("[coupon_description_en]", $coupon->description_en);
view::replace("[coupon_description_ar]", $coupon->description_ar);
view::replace("[discount_display]", $discount_display);
view::replace("[discount_type]", ucfirst($coupon->discount_type));
view::replace("[min_amount]", $coupon->min_amount ? $coupon->min_amount . ' SAR' : 'None');
view::replace("[max_discount]", $coupon->max_discount ? $coupon->max_discount . ' SAR' : 'None');
view::replace("[usage_limit]", $coupon->usage_limit ? $coupon->usage_limit : 'Unlimited');
view::replace("[used_count]", $coupon->used_count);
view::replace("[valid_from]", date('Y-m-d H:i', strtotime($coupon->valid_from)));
view::replace("[valid_until]", date('Y-m-d H:i', strtotime($coupon->valid_until)));
view::replace("[applicable_to]", ucfirst(str_replace('_', ' ', $coupon->applicable_to)));
view::replace("[status]", $status);
view::replace("[status_text]", $status_text);
view::replace("[total_usage]", $total_usage);
view::replace("[total_discount_given]", number_format($total_discount_given, 2));
view::replace("[created_date]", date('Y-m-d H:i', strtotime($coupon->datecreated)));
view::replace("[updated_date]", date('Y-m-d H:i', strtotime($coupon->dateupdated)));
view::replace("[html_recent_usage]", $html_recent_usage);
view::replace("[coupon_id]", $item_id);
view::replace("[request_id]", $request_id);
view::display();
?>