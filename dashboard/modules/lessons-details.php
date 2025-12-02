<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";

$html_more_details = '';
$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

$arr_cols = [
	"id"			=> "<span class='en'>ID</span><span class='ar'>الرقم التعريفي</span>",
	"course_id"		=> "<span class='en'>Course</span><span class='ar'>الدوره التدربية</span>",
	"name_en"		=> "<span class='en'>Name ( english )</span><span class='ar'>الاسم بالانجليزية</span>",
	"name_ar"		=> "<span class='en'>Name ( arabic )</span><span class='ar'>الاسم بالعربية</span>",
	//"video"			=> "<span class='en'>Video</span><span class='ar'>الفيديو</span>",
	"duration"		=> "<span class='en'>Duration</span><span class='ar'>المده</span>",
	"files"			=> "<span class='en'>Files</span><span class='ar'>الملفات</span>",
	"is_paid"		=> "<span class='en'>Is Paid</span><span class='ar'>مجاني / مدفوع</span>",
	"is_active"		=> "<span class='en'>Is Active</span><span class='ar'>حاله التفعيل</span>",
	"is_agree"		=> "<span class='en'>Publish</span><span class='ar'>حاله النشر</span>",
	"datecreated"	=> "<span class='en'>Date Created</span><span class='ar'>تاريخ الانشاء</span>",
	"dateupdated"	=> "<span class='en'>Date Updated</span><span class='ar'>تاريخ التعديل</span>",
];
$html_old_images 	= "";
$row    = $obj_db->get('lessons',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name = ($obj_lg->GETLANG() == "en") ? $row->name_en : $row->name_ar;
  foreach($arr_cols as $k => $v ){

	$col_val = $row->$k;
	if($k  == "course_id"){
		$obj = $obj_db->get('courses',"*",array('id',"=",$row->$k));
		if($obj->count() > 0){
			$obj 	 = $obj->first();
			$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
			$col_val = "<a href='". $obj_lg->GETLANG() ."/courses-details/".$row->$k."' >" .$col_val ."</a>";
		}else{
			$col_val = "<span class='en'>no found</span><span class='ar'>لا يوجد</span>";
		}
	}

	else if($k  == "team_id"){
		$obj = $obj_db->get('teams',"*",array('id',"=",$row->$k));
		$obj = $obj->first();
		$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
		$col_val = "<a href='". $obj_lg->GETLANG() ."/teams-details/".$row->$k."' >" .$col_val ."</a>";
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
			$view_files = json_decode($row->files, true);
			$col_val = '';
			if(is_array($view_files) && count($view_files) > 0 ){
				$col_val .= "<div class='lesson-files' style='margin-top: 10px; padding: 15px; background: #f8f9fa; border-radius: 6px; border: 1px solid #dee2e6;'>";
				$col_val .= "<strong style='color: #495057; font-size: 14px;'><i class='fa fa-paperclip' style='margin-right: 8px; color: #6c757d;'></i>";
				$col_val .= "<span class='en'>Lesson Files (".count($view_files)."):</span><span class='ar'>ملفات الدرس (".count($view_files)."):</span></strong><br><br>";
				foreach($view_files as $file_path){
					$file_name = basename($file_path);
					// Use secure download system with base64 encoding
					$encoded_path = base64_encode($file_path);
					$direct_url = "../../" . ($obj_lg->GETLANG() == "en" ? "en" : "ar") . "/download-file/" . $encoded_path;
					$file_size = file_exists("../".$file_path) ? number_format(filesize("../".$file_path)/1024, 1) . " KB" : "File missing";
					$col_val .= "<div style='padding: 10px; margin: 5px 0; background: white; border-radius: 4px; border: 1px solid #e9ecef; display: flex; align-items: center; justify-content: space-between;'>";
					$col_val .= "<div style='display: flex; align-items: center;'>";
					$col_val .= "<i class='fa fa-file-o' style='margin-right: 10px; color: #6c757d; font-size: 16px;'></i>";
					$col_val .= "<a href='".$direct_url."' target='_blank' style='text-decoration: none; color: #007bff; font-weight: 500; font-size: 14px;'>". $file_name . "</a>";
					$col_val .= "</div>";
					$col_val .= "<span style='color: #6c757d; font-size: 12px; background: #e9ecef; padding: 2px 8px; border-radius: 3px;'>(" . $file_size . ")</span>";
					$col_val .= "</div>";
				}
				$col_val .= "</div>";
			}else{
				$col_val = "<div style='padding: 15px; background: #f8f9fa; border-radius: 6px; color: #6c757d; font-style: italic; text-align: center;'>";
				$col_val .= "<i class='fa fa-info-circle' style='margin-right: 8px; color: #17a2b8;'></i>";
				$col_val .= "<span class='en'>No files uploaded for this lesson</span><span class='ar'>لا توجد ملفات مرفقة بهذا الدرس</span>";
				$col_val .= "</div>";
			}
		}else{
			$col_val = "<div style='padding: 15px; background: #f8f9fa; border-radius: 6px; color: #6c757d; font-style: italic; text-align: center;'>";
			$col_val .= "<i class='fa fa-info-circle' style='margin-right: 8px; color: #17a2b8;'></i>";
			$col_val .= "<span class='en'>No files uploaded for this lesson</span><span class='ar'>لا توجد ملفات مرفقة بهذا الدرس</span>";
			$col_val .= "</div>";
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
