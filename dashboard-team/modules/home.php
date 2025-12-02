<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$notify_img  = "../".$obj_user->image;
$notify_text  = "";
$name        = $obj_user->name_en;
$description = $obj_user->brief_en;
if($obj_lg->GETLANG() == "ar"){
  $name        = $obj_user->name_ar;
  $description = $obj_user->brief_ar;
}
$user_courses    = $obj_db->get('courses',"*",array('team_id',"=",$obj_user->id));
$num_waiting_courses = 0;
$num_finished_courses = 0;
$num_cancel_courses = 0;
$num_all_courses = $user_courses->count();
if($num_all_courses > 0){
  foreach($user_courses->results() as $course){
    if($course->status == 'waiting'){
      $num_waiting_courses += 1;
    }elseif($course->status == 'finished'){
      $num_finished_courses += 1;
    }elseif($course->status == 'cancel'){
      $num_cancel_courses += 1;
    }
  }
}
$num_course_complete  = 0;
$num_course_progress  = 0;
$num_request_finished = 0;
$num_request_billtwo  = 0;
$num_request_billone  = 0;
$num_all  = 0;
$num_message = 0;

view::replace("[notify_text]", $notify_text );
//view::replace("[notify_short]", " - ".$notify_short . " - " );
view::replace("[notify_img]",  $notify_img );
view::replace("[num_all_courses]", $num_all_courses );
view::replace("[num_cancel_courses]", $num_cancel_courses );
view::replace("[num_waiting_courses]", $num_waiting_courses );
view::replace("[num_finished_courses]", $num_finished_courses );
view::replace("[num_course_progress]", $num_course_progress );
view::replace("[num_message]",         $num_message );
view::replace("[num_request_finished]",$num_request_finished );
view::replace("[num_request_billtwo]", $num_request_billtwo );
view::replace("[num_request_billone]", $num_request_billone );
view::replace("[num_all]", $num_all );

view::replace("[lastlogin]",           $obj_user->lastlogin );
view::replace("[username-home]",  $name);
view::replace("[aboutme]",   $description);
view::replace("[pagename]",    			$pagename);
view::display();
?>
