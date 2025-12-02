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
	"id"				=> "<span class='en'>ID</span><span class='ar'>الرقم التعريفي</span>",
	"is_active"			=> "<span class='en'>Is Active</span><span class='ar'>حاله التفعيل</span>",
	"name_en"			=> "<span class='en'>Name ( english )</span><span class='ar'>الاسم بالانجليزية</span>",
	"name_ar"			=> "<span class='en'>Name ( arabic )</span><span class='ar'>الاسم بالعربية</span>",
	"metting_id"		=> "<span class='en'>Metting ID</span><span class='ar'>رقم المقابله</span>",
	"metting_password"	=> "<span class='en'>Metting Password</span><span class='ar'>كلمه المرور للمقابله</span>",
	"datecreated"		=> "<span class='en'>Date Created</span><span class='ar'>تاريخ الانشاء</span>",
	"dateupdated"		=> "<span class='en'>Date Updated</span><span class='ar'>تاريخ التعديل</span>",
];
$html_old_images 	= "";
$row    = $obj_db->get('zoom',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name =  ($obj_lg->GETLANG() == "en") ? $row->name_en : $row->name_ar;
  foreach($arr_cols as $k => $v ){

	$col_val = $row->$k;
	if($k  == "course_id"){
		$obj = $obj_db->get('courses',"*",array('id',"=",$row->$k));
		if($obj->count() > 0){
			$obj 	 = $obj->first();
			$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
		}else{
			$col_val = "<span class='en'>no found</span><span class='ar'>لا يوجد</span>";
		}
	}

	else if($k  == "team_id"){
		$obj = $obj_db->get('teams',"*",array('id',"=",$row->$k));
		$obj = $obj->first();
		$col_val = ($obj_lg->GETLANG() == "en") ? $obj->name_en : $obj->name_ar;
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
				  $col_val 	.= "<img class='img-output' src='".$img."' />";
			  }
			}
		}
	}

	else if($k  == "image"){
		if($row->$k != ""){
			$col_val = "<img class='img-output' src='../".$row->$k."' />";
		}else{
			$col_val = "<img class='img-output' src='img/no-image.svg' />";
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
	$html_more_details .= '<b>'. $obj_lg->get($v) .'</b>';
	$col_val = ($col_val != "") ? $col_val : "لا يوجد";
	$html_more_details .= '<span>'. $col_val .'</span>';
	$html_more_details .= '</div>';
  } 
}


view::replace("[request_id]",       $request_id);
view::replace("[html_more_details]",$html_more_details);

view::replace("[name]",      		$name);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);



view::display();
?>
