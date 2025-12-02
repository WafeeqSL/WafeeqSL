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
	"is_active"		=> "<span class='en'>Is Active</span><span class='ar'>حاله التفعيل</span>",
	"name_en"		=> "<span class='en'>Name ( english )</span><span class='ar'>الاسم بالانجليزية</span>",
	"name_ar"		=> "<span class='en'>Name ( arabic )</span><span class='ar'>الاسم بالعربية</span>",

	"brief_en"		=> "<span class='en'>Brief ( english )</span><span class='ar'>وصف مبسط ( بالانجليزية )</span>",
	"brief_ar"		=> "<span class='en'>Brief ( arabic )</span><span class='ar'>وصف مبسط ( بالعربية )</span>",
	"job_en"		=> "<span class='en'>Job ( english )</span><span class='ar'>الوظيفة ( بالانجليزية )</span>",
	"job_ar"		=> "<span class='en'>Job ( arabic )</span><span class='ar'>الوظيفة ( بالعربية )</span>",
	"certification"	=> "<span class='en'>Certification</span><span class='ar'>الشهادات</span>",
	"skills"	    => "<span class='en'>Skills</span><span class='ar'>المهارات</span>",
	"image"			=> "<span class='en'>Profile</span><span class='ar'>الصوره</span>",
	"mobile"		=> "<span class='en'>Mobile</span><span class='ar'>الموبيل</span>",
	"address"		=> "<span class='en'>Address</span><span class='ar'>العنوان</span>",
	"email"			=> "<span class='en'>Email</span><span class='ar'>البريد الالكتروني</span>",
	"password"		=> "<span class='en'>Password</span><span class='ar'>كلمه المرور</span>",
	
	"facebook"		=> "<span class='en'>Facebook</span><span class='ar'>الفيس بوك</span>",
	"twitter"		=> "<span class='en'>Twitter</span><span class='ar'>تويتر</span>",
	"instagram"		=> "<span class='en'>Instagram</span><span class='ar'>انستغرام</span>",
	"whatsapp"		=> "<span class='en'>Whatsapp</span><span class='ar'>واتس اب</span>",
	"youtube"		=> "<span class='en'>youtube</span><span class='ar'>يتويوب</span>",
	"lang"			=> "<span class='en'>Language</span><span class='ar'>اللغة</span>",
	"lastlogin"		=> "<span class='en'>Last Login</span><span class='ar'>اخر تاريخ التسجيل</span>",
	
	"datecreated"	=> "<span class='en'>Date Created</span><span class='ar'>تاريخ الانشاء</span>",
	"dateupdated"	=> "<span class='en'>Date Updated</span><span class='ar'>تاريخ التعديل</span>",
];
$html_old_images 	= "";
$row    = $obj_db->get('teams',"*",array('id',"=",$request_id));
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
	$col_val 	= ($col_val != "") ? $col_val : "لا يوجد";
	$html_more_details .= '<span>'. $col_val .'</span>';
	$html_more_details .= '</div>';
  }
}

function DrawCourses($count , $line , $obj_lg){
    $html_data    = "";
	$name_ceritifcation = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';

	$image        =  "img/no-image.svg";

  $arr_images = ($obj_lg->GETLANG() == "en") ? json_decode( $line->images_en ) : json_decode( $line->images );  
  if( $arr_images != "" ){
    if(is_array($arr_images) && count($arr_images) > 0)
        $image = "../".$arr_images[0];
    else{
        $image        =  "img/no-image.svg";
    }
  }

	$html_data 	 .='<td data-label="Status"><img class="img-col" src="'. $image .'" /></td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-11").'">'.  $name_ceritifcation .'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-12").'">'.  $line->datecreated.'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-13").'">';
	$html_data   .= '<a class="btn-more" href="'.$obj_lg->GETLANG().'/courses-details/'.$line->id.'"><i class="bx bx-fullscreen"></i></a>';
	$html_data 	 .= '<a class="btn-edit" href="'.$obj_lg->GETLANG().'/courses-edit/'.$line->id.'"><i class="bx bx-edit-alt"></i> </a>';
	$html_data 	 .='</td>';
    $html_data 	 .='</tr>';
    return $html_data;
}

$html_course 	 = "";
$re_teams = $obj_db->get('courses',"*",array('team_id',"=",$request_id));
if($re_teams->count() > 0){
    $arr_service = array_reverse( $re_teams->results() );
    $count = 1;
    foreach( $arr_service as $line){
      $html_course   .= DrawCourses($count , $line , $obj_lg);
      $count ++;
    }
}else{
	$html_course 	  ='<tr>';
	$html_course 	 .='<td colspan="5" class="notfound">';
	$html_course   	 .= "( 0 ) عدد الكروسات التي يمتلكها ";
	$html_course 	 .='</td>';
	$html_course 	 .='</tr>';
}

function DrawCertification($count , $line , $obj_lg){
    $html_data    = "";
	$name_ceritifcation = ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';

	$image        = ($line->image != "") ? '../'.$line->image : "img/no-image.svg";
	$html_data 	 .='<td data-label="Status"><img class="img-col" src="'. $image .'" /></td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-11").'">'.  $name_ceritifcation .'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-12").'">'.  $line->datecreated.'</td>';
    
    $html_data 	 .='</tr>';
    return $html_data;
}

$html_certification 	 = "";
$re_teams = $obj_db->get('team_certification',"*",array('team_id',"=",$request_id));
if($re_teams->count() > 0){
    $arr_service = array_reverse( $re_teams->results() );
    $count = 1;
    foreach( $arr_service as $line){
      $html_certification   .= DrawCertification($count , $line , $obj_lg);
      $count ++;
    }
}else{
	$html_certification 	  ='<tr>';
	$html_certification 	 .='<td colspan="4" class="notfound">';
	$html_certification   	 .= "( 0 ) عدد الشهادات التي حاصل عليها ";
	$html_certification 	 .='</td>';
	$html_certification 	 .='</tr>';
}


function DrawQuestion($count , $line ,$arr_questions , $arr_chooses , $obj_lg){
	$obj_question = returnvalue($arr_questions , $line->question_id);
	$obj_choose   = returnvalue($arr_chooses , $line->answer_choose_id);
    $html_data    = "";
	$name 	= ($obj_lg->GETLANG() == "en") ? $obj_question->title_en : $obj_question->title_ar;
	$chosee = ($obj_lg->GETLANG() == "en") ? $obj_choose->choose_en : $obj_choose->choose_ar;
    $html_data 	 .='<tr>';
    $html_data 	 .='<td data-label="#">'.$count.'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-11").'">'.  $name .'</td>';
	$html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-12").'">'.  $chosee .'</td>';
    $html_data 	 .='<td data-label="'.$obj_lg->get("teams-details-13").'">'.  $line->datecreated.'</td>';
    $html_data 	 .='</tr>';
    return $html_data;
}

$html_answer_question 	 = "";
$re_question 	    = $obj_db->get('teams_questions',"*",array('id',">","0"));
$arr_question 		= $re_question->results();

$re_choose 	    	= $obj_db->get('teams_questions_chooses',"*",array('id',">","0"));
$arr_choose 		= $re_choose->results();

$re_teams 			= $obj_db->get('teams_answer_questions',"*",array('team_id',"=",$request_id));
if($re_teams->count() > 0){
    $arr_service = array_reverse( $re_teams->results() );
    $count = 1;
    foreach( $arr_service as $line){
      $html_answer_question   .= DrawQuestion($count , $line , $arr_question , $arr_choose , $obj_lg);
      $count ++;
    }
}else{
	$html_answer_question 	  ='<tr>';
	$html_answer_question 	 .='<td colspan="4" class="notfound">';
	$html_answer_question    .= "( 0 ) عدد الاسئله التي تم الاجابه عليها عند التسجيل ";
	$html_answer_question 	 .='</td>';
	$html_answer_question 	 .='</tr>';
}

view::replace("[html_more_details]",    $html_more_details);
view::replace("[html_certification]",   $html_certification);
view::replace("[html_courses]",  		  $html_course);
view::replace("[html_answer_question]",   $html_answer_question);

view::replace("[name]",      			$name);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);



view::display();
?>
