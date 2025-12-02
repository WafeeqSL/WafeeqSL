<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";

$html_more_details = '';
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$course_id		= "1";
$zoom_id		= "1";
$arr_cols = [
	"id"			=> "<span class='en'>ID</span><span class='ar'>الرقم التعريفي</span>",
	"course_id"		=> "<span class='en'>Course ID</span><span class='ar'>رقم تعريفي للدوره التدريبية</span>",
	"course_name"	=> "<span class='en'>Course </span><span class='ar'>الدوره التدربية</span>",
	"zoom_id"		=> "<span class='en'>Zoom ID</span><span class='ar'>رقم التعريفي للاجتماع</span>",
	"zoom_name"		=> "<span class='en'>Zoom</span><span class='ar'>اجتماع Zoom</span>",
	"is_active"		=> "<span class='en'>Is Active</span><span class='ar'>حاله التفعيل</span>",
	"datecreated"	=> "<span class='en'>Date Created</span><span class='ar'>تاريخ الانشاء</span>",
	"dateupdated"	=> "<span class='en'>Date Updated</span><span class='ar'>تاريخ التعديل</span>",
];
$html_old_images 	= "";
$row    = $obj_db->get('course_zoom',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name 		= "<span class='en'>Details Course & Zoom</span><span class='ar'>تفاصيل الربط بين الدوره و الاجتماع</span>";
  foreach($arr_cols as $k => $v ){
	
	if ($k == 'course_name') {
		if($k  == "course_name"){
			$obj = $obj_db->get('courses',"*",array('id',"=",$course_id));
			if($obj->count() > 0){
				$obj 	 = $obj->first();
				$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
				$col_val = "<a href='". $obj_lg->GETLANG() ."/courses-details/".$course_id."' >" .$col_val ."</a>";
			}else{
				$col_val = "<span class='en'>no found</span><span class='ar'>لا يوجد</span>";
			}
		}
	}
	else if ($k == 'zoom_name') {
		$obj = $obj_db->get('zoom',"*",array('id',"=",$zoom_id));
		if($obj->count() > 0){
		$obj = $obj->first();
		$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/zoom-details/".$zoom_id."' >" .$col_val ."</a>";
		}else{
			$col_val = "<span class='en'>no found</span><span class='ar'>لا يوجد</span>";
		}
	}
else{
	$col_val = $row->$k;

	
	if($k  == "course_id"){
		$course_id = $row->$k;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/courses-details/".$row->$k."' ># " .$row->$k ."</a>";
		
	}
	else if($k  == "zoom_id"){
		$zoom_id = $row->$k;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/zoom-details/".$row->$k."' ># " .$row->$k ."</a>";
	}
	else if($k  == "is_active"){
		if($row->$k== "1" ){
			$col_val = '<span class="badge bg-label-primary me-1"><span class="en">Active</span><span class="ar">مفعل</span></span>';
		}else{
			$col_val = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Active</span><span class="ar">غير مفعل</span></span>';
		}
	}

	else if($k  == "is_paid"){
		if($row->$k== "1" ){
			$col_val = '<span class="badge bg-label-primary me-1"><span class="en">Paid</span><span class="ar">مجاني</span></span>';
		}else{
			$col_val = '<span class="badge bg-label-secondary me-1"><span class="en">NOT Paid</span><span class="ar">غير مدفوع</span></span>';
		}
	}
	else if($k  == "is_agree"){
		if($row->$k == "1" ){
			$col_val = '<span class="badge bg-label-primary me-1"><span class="en">Agree</span><span class="ar">منشور</span></span>';
		}else if($row->$k == "2" ){
			$col_val = '<span class="badge bg-label-secondary me-1"><span class="en">Disagree</span><span class="ar">غير موافق</span></span>';
		}else{
			$col_val = '<span class="badge bg-warning me-1"><span class="en">Waiting</span><span class="ar">قيد المراجعه</span></span>';
		}
	}
	else if($k  == "files"){
		if($row->$k != ""){
			$view_files		= json_decode( $row->files );
			$col_val  = '';
			if(count($view_files) > 0 ){
			  foreach($view_files as $file){
				  $col_val 	.= "<a href='../".$file."'> Download File </a>";
			  }
			}
		}
	}

	else if($k  == "images_en"){
		if($row->$k != ""){
			$view_images		= json_decode( $row->images );
			$col_val  = '';
			if(count($view_images) > 0 ){
			  foreach($view_images as $img){
				  $col_val 	.= "<img class='img-output' src='../".$img."' />";
			  }
			}
		}
	}

	else if($k  == "image"){
		if($row->$k != ""){
			$col_val = "<img class='img-output' src='../".$row->$k."' />";
		}
	}

	else if($k  == "video_intro"){
		if($row->$k != ""){
			$col_val = '<video width="320" height="240" controls>';
			$col_val .= '<source src="../'.$row->$k.'" type="video/mp4">';
			$col_val .= '<source src="movie.ogg" type="video/ogg">';
			$col_val .= 'Your browser does not support the video tag.';
			$col_val .= '</video>';
		}
	}
}
	$html_more_details .= '<div class="col-md-6">';
	$html_more_details .= '<b>'. 	$obj_lg->get($v) .'</b>';
	$html_more_details .= '<span>'. $col_val .'</span>';
	$html_more_details .= '</div>';
  }
  
  
}

function DrawRowRejected($count , $line , $obj_lg){
    $html_data    = "";
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("lessons-details-11").'">'.  $line->reason .'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("lessons-details-12").'">'.$line->datecreated.'</td>';
    
    $html_data 	 .='</tr>';
    return $html_data;
}

$html_rejected 	 = "";
$re_rejected = $obj_db->get('lessons_rejected',"*",array('lesson_id',"=",$request_id));
if($re_rejected->count() > 0){
    $arr_service = array_reverse( $re_rejected->results() );
    $count = 1;
    $html_data_services      = "";
    foreach( $arr_service as $line){
      $html_rejected   .= DrawRowRejected($count , $line , $obj_lg);
      $count ++;
    }
}else{
	$html_rejected 	  ='<tr>';
	$html_rejected 	 .='<td colspan="3" class="notfound">';
	$html_rejected   .= "( 0 ) عدد اسباب رفض الدرس ";
	$html_rejected 	 .='</td>';
	$html_rejected 	 .='</tr>';
}

/*
$html_categories 	 = "";
$re_category = $obj_db->get('categories',"*",array('id',">",0));
foreach( $re_category->results() as $line){
	if($line->is_active == "1"){
		$name	  = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected = ($category_id == $line->id) ? "selected='selected'" : "";
  		$html_categories .= "<option value='".$line->id."' ".$selected."> $name </option>";
	}
}

$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";
*/


view::replace("[request_id]",       	$request_id);
view::replace("[html_rejected]",        $html_rejected);
view::replace("[html_more_details]",    $html_more_details);
/*

view::replace("[desc_ar]",          $desc_ar);
view::replace("[desc_en]",          $desc_en);
view::replace("[short_en]",         $short_en);
view::replace("[short_ar]",         $short_ar);

view::replace("[includes_en]",      $includes_en);
view::replace("[includes_ar]",      $includes_ar);
view::replace("[condition_en]",     $condition_en);
view::replace("[condition_ar]",     $condition_ar);

view::replace("[date_start]",      	$date_start);
view::replace("[date_end]",      	$date_end);
view::replace("[status]",      	   	$status);
view::replace("[team_id]",      	$team_id);
view::replace("[price]",      	   	$price);
view::replace("[keywords]",      	$keywords);

view::replace("[old_image_en]",         $old_image_en);
view::replace("[old_imgcourses]",       $old_imgcourses);
view::replace("[html_old_images]",      $html_old_images);

//
view::replace("[html_categories]",	$html_categories);
view::replace("[html_teams]",		$html_teams);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[old_video]", 		$old_video);

*/

view::replace("[name]",      	$name);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);



view::display();
?>
