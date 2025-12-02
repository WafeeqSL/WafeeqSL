<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 60);
$html_courses = "";
$class_notfound = "hide"; $class_found = "show";
$course_not_login = "show"; $course_login = "hide";
$course_desc = ''; $course_team = '';
$course_name = ''; $course_condition = '';
$course_includes = ''; $course_time = '';
$course_price = ''; $course_datecreated = '';
$team_name = ''; $team_image = '';
$team_datecreated = ''; $team_about = '';
$team_job = ''; $category_name = '';
$category_link = ''; $category_name = '';
$team_job = ''; $category_name = '';
$course_image = ""; $num_subscribe_student = 0;
$video_intro = '';
$video_embed = ''; $minutes = 0;
$html_lessons = ''; $row_transaction = "";
$course_level = ""; $course_language = "";
$comment_course = "";
$course_rating = "";
$class_not_paid = "display:none;";
$class_start = "display:block;";
$html_zoom_style = "display:none;";
$message_not_subscribe = "";
$html_zoom = "";
function checkFound($arr , $lesson_id , $user_id){
foreach($arr as $row){
if($lesson_id == $row->lesson_id && $user_id == $row->user_id) return true;
}
return false;
}
$category_link = "";
$team_count_course = 0;
$params = explode("/" , $_GET["url"]);
$request_id = $params[count($params) - 1];
$purchased_by_user = false;
$user_id = 0;
if(isset($_SESSION['userdata_web'])){
    $row = $_SESSION['userdata_web'];
    $user_id = $row->id;
    $course_not_login = "hide";
    $course_login = "show";
    $arr_transaction = $obj_db->get('transaction',"*",array('user_id',"=",$user_id ));
    $arr_transaction = $arr_transaction->results();
    $row_transaction = returnObjectByCloumn($arr_transaction ,$request_id , "course_id");
    if(isset($row_transaction)){
        if($row_transaction->status == "not-paid"){
            $class_not_paid = "display:block;";
            $class_start = "display:none;";
        }else if($row_transaction->status == "paid" || $row_transaction->status == "is-paid" || $row_transaction->status == "1"){
            $purchased_by_user = true;
            $message_not_subscribe = "";
            // User has already purchased this course - redirect to course dashboard
            header("Location: /".$obj_lg->GETLANG()."/course-dashboard/".$request_id);
            exit();
        }
    }
}
$arr_courses = array();
if(!isset($_SESSION['wafeeq_list'])){
    $arr_courses = $_SESSION['wafeeq_list']["arr_courses"];
}else{
    $arr_courses = $obj_db->get('courses',"*",array('id',">","0"));
    $arr_courses = $arr_courses->results();
}
$res_courses = returnvalue($arr_courses, $request_id);
if(isset($res_courses) ){
    // Check if course is active
    if($res_courses->is_active != "1") {
        header("Location: /".$obj_lg->GETLANG()."/courses");
        exit();
    }
    $row_ = $res_courses;
    $obj_subscribe_student = $obj_db->get('user_course',"*",array('course_id',"=",$row_->id));
    $num_subscribe_student = $obj_subscribe_student->count();
    if( $num_subscribe_student != "0" &&
        $num_subscribe_student == $row_->max_num_student &&
        $row_transaction == ""){
        $course_login = "hide";
        $message_not_subscribe = "<br /><p class='notfound'><span class='en'>Sorry, you cannot register for the training course now, because the course has reached its full capacity.</span><span class='ar'>عفوا ٬ لا يمكنك الاشتراك بالدوره التدريبيه الان ٫ لان الدوره اكتملك بيها عدد الطلاب</span></p>";
    }
$video_intro = $row_->video_intro;
if (strpos($video_intro, 'uploads/') === 0) {
    // Local video
    $video_embed = $video_intro;
} else {
    // Cloudflare Stream video
    $video_embed = "https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/" . $video_intro . "/manifest/video.m3u8";
}
   
    $image = ($obj_lg->GETLANG() == "en") ? json_decode( $row_->images_en ) : json_decode( $row_->images );
    $course_image = ( count($image) >0 ) ? $image[0] : "";
    $course_team = ($obj_lg->GETLANG() == "en") ? $row_->name_en : $row_->name_ar;
    $course_name = ($obj_lg->GETLANG() == "en") ? $row_->name_en : $row_->name_ar;
    $course_desc = ($obj_lg->GETLANG() == "en") ? $row_->desc_en : $row_->desc_ar;
    $course_desc = ($course_desc == "") ? "<p>".$obj_lg->get('course-details-37')."</p>" : $course_desc;
    $course_condition = ($obj_lg->GETLANG() == "en") ? $row_->condition_en : $row_->condition_ar;
    $course_includes = ($obj_lg->GETLANG() == "en") ? $row_->includes_en : $row_->includes_ar;
    $course_price = $row_->price;
    $course_datecreated = $row_->datecreated;
    $course_language = "<span class='en'>Not Determine</span><span class='ar'>لم تحدد</span>";
    if($row_->language != ""){
        $course_language = ($obj_lg->GETLANG() == "en") ? $Setting["list_language"]["en"][$row_->language] : $Setting["list_language"]["ar"][$row_->language];
    }
    $course_level = "<span class='en'>Not Determine</span><span class='ar'>لم تحدد</span>";
    if($row_->level != ""){
        $course_level = ($obj_lg->GETLANG() == "en") ? $Setting["list_level"]["en"][$row_->level] : $Setting["list_level"]["ar"][$row_->level];
    }
   
    $row_team = $obj_db->get('teams',"*",array('id',"=",$row_->team_id ));
    if($row_team->count() > 0){
        $row_team = $row_team->first();
        $team_name = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
        $profile_link= '<a href="'.$lang.'/team-details/'.$row_->team_id.'" class="item"><h3>'. __short($team_name, 100) .'</h3></a>';
        $team_image = $row_team->image;
        $team_datecreated = $row_team->datecreated;
        $team_about = ($obj_lg->GETLANG() == "en") ? $row_team->brief_en : $row_team->brief_ar;
        $team_job = ($obj_lg->GETLANG() == "en") ? $row_team->job_en : $row_team->job_ar;
        $res_course_team = $obj_db->get('courses',"*",array('team_id',"=",$row_->team_id));
        $team_count_course = $res_course_team->count();
    }
   
   
    $res_category = $obj_db->get('categories',"*",array('id',"=",$row_->category_id ));
    if($res_category->count() > 0){
        $row_category = $res_category->first();
        $category_name = ($obj_lg->GETLANG() == "en") ? $row_category->name_en : $row_category->name_ar;
        $category_link = $obj_lg->GETLANG().'/courses/'.$row_category->name_en;
    }
   
    $result_course = $obj_db->get('lesson_viwed',"*",array('id',">",0));
$lessons_list = $result_course->results();
  
    $html_zoom = '';
    $res_zoom = $obj_db->get('course_zoom',"*",array('course_id',"=",$row_->id ));
    if($res_zoom->count() > 0 ){
        foreach($res_zoom->results() as $row_zoom)
        {
            $obj_zoom = $obj_db->get('zoom',"*",array('id',"=",$row_zoom->zoom_id));
            if($obj_zoom->count() >0 ){
                $obj_zoom= $obj_zoom->first();
                $zoom_name = ($obj_lg->GETLANG() == "en") ? $obj_zoom->name_en : $obj_zoom->name_ar;
                $html_zoom .= '<li class="item">';
                $html_zoom .= '<div class="info">';
                $html_zoom .= '<div class="content">';
                $html_zoom .= '<h4>'. $zoom_name .'</h4>';
                $html_zoom .= "</div>";
                $html_zoom .= '<div class="viwed-lesson">';
                if($user_id != "0" && $purchased_by_user){
                    $html_zoom .= '<a href="'.$lang.'/zoom-course/'. $obj_zoom->id .'"><div class="en">View</div><div class="ar">عرض</div></a>';
                }else{
                    $html_zoom .= '<a href="#" onclick="scrollToDiv(); return false;"><div class="en">View</div><div class="ar">عرض</div></a>';
                }
                $html_zoom .= '</div>';
                $html_zoom .= '</div>';
                $html_zoom .= '</li>';
            }
        }
    }
    if($html_zoom != "") {
        $html_zoom_style = "display:block;";
    }
    $res_lessons = $obj_db->get('lessons',"*",array('course_id',"=",$row_->id ));
    $lesson_count = $res_lessons->count();
    $course_time = ($obj_lg->GETLANG() == "en") ? $row_->duration. " / " . $lesson_count . " lessons" : $row_->duration . "/ " . $lesson_count . " درس ";
    $minutes = $course_time;
    $completed_lessons = true;
    if($res_lessons->count() > 0 ){
        $i=0;
        foreach($res_lessons->results() as $row_lessons)
        {
           
            if($video_intro == "") $video_intro = $row_lessons->video;
            $lesson_name = ($obj_lg->GETLANG() == "en") ? $row_lessons->name_en : $row_lessons->name_ar;
            $url_video = ($row_lessons->is_paid == "0") ? $row_lessons->video : "0";
            $url_video = 'https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/'.$url_video.'/manifest/video.m3u8';
            if(($user_id != "0" && $purchased_by_user) || $i == 0){
                $html_lessons .='<li class="item" ';
                $html_lessons .=' data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-lesson-name="'. $lesson_name .'" data-bs-video="'. $url_video .'" data-bs-paid="'.$row_lessons->is_paid.'" data-bs-lesson-id="'.$row_lessons->id.'" ';
                $html_lessons .= ' datax-lesson-name="'. $lesson_name .'" >';
                $html_lessons .= '<div class="info">';
                $html_lessons .= '<div class="content">';
                $html_lessons .='<h4>'. $lesson_name .'</h4>';
                $html_lessons .='<p>'. $row_lessons->duration .'</p>';
               
                // Check if lesson has quiz questions
                // Using raw query to avoid issues if column doesn't exist
                $lesson_quiz_sql = "SELECT COUNT(*) as total FROM questions WHERE lesson_id = ".$row_lessons->id." AND is_active = 1";
                $lesson_quiz_result = $obj_db->query($lesson_quiz_sql);
                if($lesson_quiz_result && $lesson_quiz_result->count() > 0){
                    $quiz_count = $lesson_quiz_result->first()->total;
                    if($quiz_count > 0){
                        // Check if user has purchased the course and is logged in
                        $quiz_locked = false;
                        $quiz_lock_reason = "";
                        if($user_id == "0") {
                            $quiz_locked = true;
                            $quiz_lock_reason = "login-required";
                        } else if(!$purchased_by_user) {
                            $quiz_locked = true;
                            $quiz_lock_reason = "purchase-required";
                        }
                        if($quiz_locked) {
                            // Show locked quiz button
                            $html_lessons .='<div class="quiz-locked" style="margin-top: 5px;">';
                            $html_lessons .='<button class="btn btn-sm btn-secondary" disabled style="opacity: 0.6; cursor: not-allowed;">';
                            $html_lessons .='<span class="en">🔒 Quiz Locked ('.$quiz_count.' questions)</span>';
                            $html_lessons .='<span class="ar">🔒 الاختبار مقفل ('.$quiz_count.' أسئلة)</span>';
                            $html_lessons .='</button>';
                            if($quiz_lock_reason == "login-required") {
                                $html_lessons .='<div style="font-size: 11px; color: #666; margin-top: 3px;">';
                                $html_lessons .='<span class="en">Please login to access quiz</span>';
                                $html_lessons .='<span class="ar">يرجى تسجيل الدخول للوصول للاختبار</span>';
                                $html_lessons .='</div>';
                            } else if($quiz_lock_reason == "purchase-required") {
                                $html_lessons .='<div style="font-size: 11px; color: #666; margin-top: 3px;">';
                                $html_lessons .='<span class="en">Purchase course to unlock quiz</span>';
                                $html_lessons .='<span class="ar">اشترِ الدورة لفتح الاختبار</span>';
                                $html_lessons .='</div>';
                            }
                            $html_lessons .='</div>';
                        } else {
                            // Show normal quiz button (unlocked)
                            $html_lessons .='<a href="'.$lang.'/lesson-quiz/'.$row_lessons->id.'" class="btn btn-sm btn-success" style="margin-top: 5px;">';
                            $html_lessons .='<span class="en">📝 Take Quiz ('.$quiz_count.' questions)</span>';
                            $html_lessons .='<span class="ar">📝 خذ الاختبار ('.$quiz_count.' أسئلة)</span>';
                            $html_lessons .='</a>';
                        }
                    }
                }
                // Add lesson files if they exist
                if(!empty($row_lessons->files) && $row_lessons->files !== "null") {
                    $lesson_files = json_decode($row_lessons->files, true);
                    if(!empty($lesson_files) && is_array($lesson_files)) {
                        $html_lessons .= '<div class="lesson-files" style="margin-top: 10px;">';
                        $html_lessons .= '<h6 style="margin-bottom: 5px;"><span class="en">Attachments ('.count($lesson_files).'):</span><span class="ar">الملحقات ('.count($lesson_files).'):</span></h6>';
                        foreach($lesson_files as $file_path) {
                            $file_name = basename($file_path);
                            // Use direct file access like lessons-edit (which works perfectly)
                            $direct_url = $file_path;
                            $html_lessons .= '<div style="margin: 3px 0;">';
                            $html_lessons .= '<a href="'.$direct_url.'" target="_blank" style="text-decoration: none; font-size: 13px; color: #007bff;">';
                            $html_lessons .= '📎 ' . $file_name;
                            $html_lessons .= '</a>';
                            $html_lessons .= '</div>';
                        }
                        $html_lessons .= '</div>';
                    }
                }
                $html_lessons .= "</div>";
                $html_lessons .= '<div class="viwed-lesson" id="video-viwed-'. $row_lessons->id .'">';
                if( checkFound($lessons_list, $row_lessons->id , $user_id) ){
                    $html_lessons .= '<div class="viwed">';
                    $html_lessons .= '<img src="img/check-viwed.svg" />';
                    $html_lessons .= '<span class="en">Completed</span><span class="ar">تمت المشاهدة</span>';
                    $html_lessons .= "</div>";
                }else{
                    $completed_lessons = false;
                }
                $html_lessons .= "</div>";
                $html_lessons .= "</div>";
                $html_lessons .='</li>';
            }else{
                $completed_lessons = false;
                $html_lessons .='<li class="item not_active" ';
                $html_lessons .= '>';
                $html_lessons .='<h4>'. $lesson_name .'</h4>';
                $html_lessons .='<p>'. $row_lessons->duration .'</p>';
                $html_lessons .='</li>';
            }
            if(is_numeric($row_lessons->duration)){
                $minutes += strtotime($row_lessons->duration, 0) / 60;
            }
            $i++;
        }
        if(is_numeric($minutes)){
            $minutes = date('H:i', mktime(0,$minutes) );
        }
    }else{
        $completed_lessons = false;
        $html_lessons .= "<p class='notfound'>".$obj_lg->get("course-details-38")."</p>";
    }
}else{
    $class_notfound = "show";
    $class_found = "hide";
}
if($user_id == "0"){
    $video_intro = "";
}
$res_courses = $obj_db->get('courses',"*",array('id',">",0));
$count_course = $res_courses->count();
$count = 1;
foreach($res_courses->results() as $row_course)
{
    if($count < 4 && $row_course->id != $request_id){
    $name = ($obj_lg->GETLANG() == "en") ? $row_course->name_en : $row_course->name_ar;
$short = ($obj_lg->GETLANG() == "en") ? $row_course->short_en : $row_course->short_ar;
$image = ($obj_lg->GETLANG() == "en") ? json_decode( $row_course->images_en ) : json_decode( $row_course->images );
   
    $team_name_two = "";
$row_team_two = $obj_db->get('teams',"*",array('id',"=",$row_course->team_id ));
   
    if($row_team_two->count() > 0){
        $obj_team = $row_team_two->first();
        $team_name_two = ($obj_lg->GETLANG() == "en") ? $obj_team->name_en : $obj_team->name_ar;
        $res_course_team = $obj_db->get('courses',"*",array('team_id',"=",$obj_team->id));
        $team_count_course = $res_course_team->count();
    }
  
$res_lessons = $obj_db->get('lessons',"*",array('course_id',"=",$row_course->id ));
$count_lessons = $res_lessons->count();
$html_courses .= '<div class="col-md-4">';
    $html_courses .= '<a href="'.$lang.'/course-details/'.$row_course->id.'">';
    $html_courses .= '<div class="item">';
$html_courses .= '<div class="col-img"> <img src="'.$image[0].'" /> </div>';
$html_courses .= '<div class="col-data">';
$html_courses .= '<h3>'. __short( $name ,100 ).'</h3>';
$html_courses .= '<p>'. __short( $short , 120 ).'</p>';
    $html_courses .= '<h5 class="price"> ';
    if($row_course->price != "0")
    $html_courses .= $row_course->price. " $";
    else
        $html_courses .= $obj_lg->get("course-details-36");
    $html_courses .= '</h5>';
$html_courses .= '<div class="more">';
$html_courses .= '<span> <img src="img/user.svg" /> '. $team_name_two .' </span>';
$html_courses .= '<span> <img src="img/video.svg" /> '.$count_lessons.' '.$obj_lg->get("home-43").'</span>';
$html_courses .= '</div>';
$html_courses .= '</div>';
$url_link = (isset($_SESSION['userdata_web'])) ? $lang.'/course-details/'.$row_course->id : $lang."/login";
$html_courses .= '<div><a class="btn btn-out-thrid" href="'.$url_link.'">'.$obj_lg->get("home-44").'</a></div>';
$html_courses .= '</div>';
    $html_courses .= '</a>';
$html_courses .= '</div>';
    $count ++;
    }
}
$count_comment = 0;
$res_comments = $obj_db->get('course_rating',"*",array('course_id',"=",$request_id));
if($res_comments->count() > 0 ){
    foreach($res_comments->results() as $row_comment){
    $get_usr_comm = $obj_db->get('users',"*",array('id',"=",$row_comment->user_id ));
    if($get_usr_comm->count() > 0){
        if($get_usr_comm->count() > 0 && $row_comment->is_agree == "1"){
            $obj_user = $get_usr_comm->first();
           
            $comment_course .= '<div class="item-comment">';
            $comment_course .= '<div class="item">';
            $comment_course .= '<img src="'. $obj_user->image .'" class="img-user" style="" />';
            $comment_course .= '<div class="contain">';
            $comment_course .= '<div class="rating">';
            $comment_course .= __drawStar($row_comment->rating);
            $comment_course .= '</div>';
            $comment_course .= '<h3 style="color:#1e1e1e;">'. $obj_user->name .'</h3>';
            $comment_course .= '<p>' . $row_comment->comment . '</p>';
            $comment_course .= '</div>';
            $comment_course .= '</div>';
            $comment_course .= '</div>';
          
		    $course_rating .= '<div class="contain" style="
    display: flex;
    justify-content: center;
    width: 100%;
">';
            $course_rating  .= '<div class="rating">';
            $course_rating  .= __drawStarr($row_comment->rating);
            $course_rating  .= '</div>';
            $course_rating .= '</div>';

            $count_comment ++;
        }
    }
}
}
if($count_comment == 0){
    $comment_course .= '<p class="notfound">'.$obj_lg->get("course-details-15").'</p>';
}
if($purchased_by_user){
    $class_start = "display:none;";
    $class_not_paid = "display:none;";
}
if($completed_lessons){
    $get_certification = '<a class="btn btn-out-primary btn-more" onclick="saveCertification();" style="display: inline-block; padding: 10px 40px; margin-top: 14px; min-width:200px;">'.$obj_lg->get("course-details-22").'</a>';
}else{
    $get_certification = '';
}
view::replace("[class-not-paid]", $class_not_paid);
view::replace("[class-start]", $class_start);
view::replace("[course-num]", $count_course);
view::replace("[html_courses]", $html_courses);
view::replace("[course-image]", $course_image);
view::replace("[course-name]", $course_name );
view::replace("[course-desscription]", $course_desc );
view::replace("[course-condition]", $course_condition );
view::replace("[course-includes]", $course_includes ); view::replace("[course-price]" , $course_price);
view::replace("[course-datecreated]", $course_datecreated );
view::replace("[course-language]", $course_language ); view::replace("[course-level]", $course_level );
view::replace("[team-name]", $team_name );
view::replace("[team-image]", $team_image );
view::replace("[team-about]", $team_about );
view::replace("[team-datecreated]", $team_datecreated );
view::replace("[team-num-courses]", $team_count_course );
view::replace("[team-jobname]", $team_job );
view::replace("[course-time]", $course_time );
view::replace("[course-id]", $request_id );
view::replace("[user-id]" , $user_id);
view::replace("[category-name]" , $category_name);
view::replace("[category-link]" , $category_link);
view::replace("[html_lessons]", $html_lessons);
view::replace("[video_embed]", $video_embed);
view::replace("[class_notfound]", $class_notfound);
view::replace("[class_found]", $class_found);
view::replace("[comment-course]", $comment_course);
view::replace("[html_zoom]", $html_zoom);
view::replace("[html_zoom_style]", $html_zoom_style);
view::replace("[message_not_subscribe]", $message_not_subscribe);
view::replace("[comment-number]", $count_comment);
$course_certification_txt = ($obj_lg->GETLANG() == "ar") ? "يوجد" : "Available";
view::replace("[course-certification]", $course_certification_txt);
view::replace("[get_certification]", $get_certification);
view::replace("[profile-link]", $profile_link);
view::replace("[minutes]", $minutes);
view::replace("[course_not_login]", $course_not_login);
view::replace("[course_login]", $course_login);
view::replace("[name]", $name );
view::replace("[web-url]", URL_HOST_WEB );
view::replace("[pagename]", $pagename);
view::replace("[course_rating]", $course_rating);

view::display();
?>