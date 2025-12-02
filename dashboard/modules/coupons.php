<?php
// Check if coupons table exists
try {
    $table_check = $obj_db->query("SHOW TABLES LIKE 'coupons'");
    if($table_check->count() == 0) {
        echo '<div style="padding: 20px; text-align: center; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 5px; margin: 20px;">';
        echo '<h4>⚠️ Coupon System Not Set Up</h4>';
        echo '<p>The coupon database tables have not been created yet.</p>';
        echo '<p><strong>Next Steps:</strong></p>';
        echo '<ol style="text-align: left; display: inline-block;">';
        echo '<li>Import the <code>coupons_system.sql</code> file into your database</li>';
        echo '<li>Or visit <a href="../coupon-test.php" target="_blank">coupon-test.php</a> for setup instructions</li>';
        echo '</ol>';
        echo '<p><a href="../coupons_system.sql" class="btn btn-primary" download>Download SQL File</a></p>';
        echo '</div>';
        return;
    }
} catch(Exception $e) {
    echo '<div style="padding: 20px; text-align: center; background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;">';
    echo '<h4>❌ Database Error</h4>';
    echo '<p>Error checking coupon tables: ' . $e->getMessage() . '</p>';
    echo '<p>Please check your database connection and try again.</p>';
    echo '</div>';
    return;
}

view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 100);
$msg_search = "";
$html_data  = "";       $html_grid  = "";

function DrawRow($count , $line , $obj_lg){
  $name = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  $desc = ($obj_lg->GETLANG() == "en") ? $line->description_en : $line->description_ar;
  $html_data    = "";
  $html_data 	 .='<tr>';
  $html_data 	 .='<td data-label="#">'.$count.'</td>';
  
  $html_data 	 .='<td data-label="Coupon Code"><strong>'.$line->code.'</strong></td>';
  $html_data 	 .='<td data-label="Name">'.  $name .'</td>';
  
  // Discount display
  if($line->discount_type == 'percentage') {
    $discount_display = $line->discount_value . '%';
  } else {
    $discount_display = $line->discount_value . ' SAR';
  }
  $html_data 	 .='<td data-label="Discount">'.  $discount_display .'</td>';
  
  // Usage
  $usage_limit = $line->usage_limit ? $line->usage_limit : '∞';
  $html_data 	 .='<td data-label="Usage">'. $line->used_count .' / '. $usage_limit .'</td>';
  
  // Validity
  $valid_from = date('Y-m-d', strtotime($line->valid_from));
  $valid_until = date('Y-m-d', strtotime($line->valid_until));
  $html_data 	 .='<td data-label="Valid Period">'. $valid_from .' to '. $valid_until .'</td>';

  // Status
  $now = date('Y-m-d H:i:s');
  $is_expired = $now > $line->valid_until;
  $is_limit_reached = $line->usage_limit && $line->used_count >= $line->usage_limit;
  
  if($line->is_active == "1" && !$is_expired && !$is_limit_reached){
    $txt_active = '<span class="badge bg-label-success me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
  } elseif($is_expired) {
    $txt_active = '<span class="badge bg-label-warning me-1"><span class="en">Expired</span><span class="ar">منتهي الصلاحية</span></span>';
  } elseif($is_limit_reached) {
    $txt_active = '<span class="badge bg-label-warning me-1"><span class="en">Limit Reached</span><span class="ar">وصل للحد الأقصى</span></span>';
  } else {
    $txt_active = '<span class="badge bg-label-secondary me-1"><span class="en">Inactive</span><span class="ar">غير مفعل</span></span>';
  }

  $html_data 	 .='<td data-label="Status">'.  $txt_active .'</td>';

  $html_data 	 .='<td data-label="Created">'.$line->datecreated.'</td>';
  $html_data 	 .='<td data-label="Actions">';
  $html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/coupons-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
  $html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/coupons-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
  $html_data 	 .= '<a class="btn-del" data-bs-toggle="modal" data-bs-target="#modalCenter" onclick="OnDelete(\''. $line->id .'\');"><i class="bx bx-trash-alt"></i></a>';
  $html_data 	 .='</td>';
  $html_data 	 .='</tr>';
  return $html_data;
}

if(isset($_POST['search']))
{
	$search_term         = isset( $_POST["search_term"] ) ? strip_tags( $_POST["search_term"] ) : "";
	$search_status       = isset( $_POST["search_status"] ) ? strip_tags( $_POST["search_status"] ) : "";
	
	$search_where = array();
	if($search_term != "") {
		$search_where[] = "(code LIKE '%".$search_term."%' OR name_en LIKE '%".$search_term."%' OR name_ar LIKE '%".$search_term."%')";
	}
	if($search_status != "") {
		$search_where[] = "is_active = '".$search_status."'";
	}
	
	if(count($search_where) > 0) {
		$where_clause = " WHERE " . implode(" AND ", $search_where);
		$resultdata = $obj_db->query("SELECT * FROM coupons" . $where_clause . " ORDER BY id DESC");
	} else {
		$resultdata = $obj_db->query("SELECT * FROM coupons ORDER BY id DESC");
	}
	
	$msg_search = "Search Results for: " . $search_term;
}
else
{
	$resultdata           = $obj_db->query("SELECT * FROM coupons ORDER BY id DESC");
}

if($resultdata && $resultdata->count() > 0){
  $count = 1;
  foreach($resultdata->results() as $line){
    $html_data .= DrawRow($count , $line , $obj_lg);
    $count++;
  }
}else{
  $html_data = '<tr><td colspan="9" class="text-center">No coupons found</td></tr>';
}

// Language-specific text
$search_placeholder = ($obj_lg->GETLANG() == "en") ? "Search coupons" : "البحث في الكوبونات";
$all_status = ($obj_lg->GETLANG() == "en") ? "All Status" : "جميع الحالات";
$active_text = ($obj_lg->GETLANG() == "en") ? "Active" : "مفعل";
$inactive_text = ($obj_lg->GETLANG() == "en") ? "Inactive" : "غير مفعل";
$total_coupons_label = ($obj_lg->GETLANG() == "en") ? "Total Coupons" : "إجمالي الكوبونات";
$no_coupons_text = ($obj_lg->GETLANG() == "en") ? "No coupons found" : "لم يتم العثور على كوبونات";

if($html_data == '') {
  $html_data = '<tr><td colspan="9" class="text-center">' . $no_coupons_text . '</td></tr>';
}

// Count total coupons
$total_count = $obj_db->query("SELECT COUNT(*) as count FROM coupons")->first()->count;

view::replace("[msg_search]", $msg_search);
view::replace("[html_data]", $html_data);
view::replace("[html_grid]", $html_grid);
view::replace("[search_placeholder]", $search_placeholder);
view::replace("[all_status]", $all_status);
view::replace("[active_text]", $active_text);
view::replace("[inactive_text]", $inactive_text);
view::replace("[total_coupons_label]", $total_coupons_label);
view::replace("[total_count]", $total_count);
view::display();
?>

<script>
function OnDelete(id){
  document.getElementById("item_id").value = id;
}

function DeleteAction(){
  var id = document.getElementById("item_id").value;
  if(id != ""){
    window.location.href = "<?php echo $obj_lg->GETLANG(); ?>/coupons-edit/"+id+"?action=delete";
  }
}
</script>