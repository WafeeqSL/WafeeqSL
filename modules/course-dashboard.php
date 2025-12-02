<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 60);

// Helper function from course-details
function checkFound($arr, $lesson_id, $user_id){
    foreach($arr as $row){
        if($lesson_id == $row->lesson_id && $user_id == $row->user_id) return true;
    }
    return false;
}

// Initialize variables
$course_name = "";
$course_desc = "";
$course_image = "";
$course_progress = 0;
$total_lessons = 0;
$completed_lessons = 0;
$course_instructor = "";
$course_duration = "";
$html_lessons_sidebar = "";
$is_enrolled = false;
$enrollment_status = "";
$course_quiz_count = 0;

// Get course ID from URL
$params = explode("/", $_GET["url"]);
$course_id = $params[count($params) - 1];

// Get current user
$user_id = 0;
if(isset($_SESSION['userdata_web'])){
    $row_usr = $_SESSION['userdata_web'];
    $user_id = $row_usr->id;
}

// Get course details
$res_course = $obj_db->get('courses', "*", array('id', "=", $course_id));
if($res_course->count() == 0) {
    header("Location: /".$obj_lg->GETLANG()."/courses");
    exit();
}

$row_ = $res_course->first();

// Check if course is active
if($row_->is_active != "1") {
    header("Location: /".$obj_lg->GETLANG()."/courses");
    exit();
}

$course_name = ($obj_lg->GETLANG() == "en") ? $row_->name_en : $row_->name_ar;
$course_desc = ($obj_lg->GETLANG() == "en") ? $row_->desc_en : $row_->desc_ar;
$course_duration = $row_->duration;

// Get course image
$images = ($obj_lg->GETLANG() == "en") ? json_decode($row_->images_en) : json_decode($row_->images);
$course_image = "img/no-image.svg";
if($images && is_array($images) && count($images) > 0) {
    $course_image = $images[0];
}

// Get instructor details
$res_team = $obj_db->get('teams', "*", array('id', "=", $row_->team_id));
if($res_team->count() > 0) {
    $row_team = $res_team->first();
    $course_instructor = ($obj_lg->GETLANG() == "en") ? $row_team->name_en : $row_team->name_ar;
}

// Check enrollment status
$res_enrollment = $obj_db->query("SELECT * FROM user_course WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
if($res_enrollment && $res_enrollment->count() > 0) {
    $is_enrolled = true;
    $enrollment = $res_enrollment->first();
    $enrollment_status = $enrollment->status;
}

// Check if user has purchased the course
$purchased_by_user = false;
if($user_id != "0"){
    $res_transaction = $obj_db->get('transaction', "*", array('user_id', "=", $user_id));
    if($res_transaction->count() > 0){
        foreach($res_transaction->results() as $trans){
            if($trans->course_id == $course_id && ($trans->status == "paid" || $trans->status == "is-paid" || $trans->status == "1")){
                $purchased_by_user = true;
                break;
            }
        }
    }
}

// Get all lesson viewed records
$result_course = $obj_db->get('lesson_viwed', "*", array('id', ">", 0));
$lessons_list = $result_course->results();

// Track if all lessons are completed
$all_lessons_completed = true;

// Get lessons for this course
$res_lessons = $obj_db->get('lessons', "*", array('course_id', "=", $row_->id));
if($res_lessons->count() > 0) {
    $total_lessons = $res_lessons->count();
    $i = 0;
    $lesson_number = 1;
    
    foreach($res_lessons->results() as $row_lessons) {
        // Get lesson name
        $lesson_name = ($obj_lg->GETLANG() == "en") ? $row_lessons->name_en : $row_lessons->name_ar;
        
        // Format video URL
        $url_video = ($row_lessons->is_paid == "0") ? $row_lessons->video : "0";
        $url_video = 'https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/'.$url_video.'/manifest/video.m3u8';
        
        // Check if lesson is completed (only if actually viewed)
        $is_completed = checkFound($lessons_list, $row_lessons->id, $user_id);
        if($is_completed) {
            $completed_lessons++;
        } else {
            // If it's not completed, not all lessons are done
            $all_lessons_completed = false;
        }
        
        // Check if lesson is locked (first lesson free, rest need purchase)
        $is_locked = false;
        if($user_id == "0") {
            // Guest users can only access first lesson
            if($i > 0) {
                $is_locked = true;
            }
        } else if(!$purchased_by_user && $i > 0) {
            // Logged in users who haven't purchased can only access first lesson
            $is_locked = true;
        }
        // If user has purchased, no lessons are locked
        
        // Check if lesson has quiz
        $quiz_count = 0;
        $lesson_quiz = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE lesson_id = ? AND is_active = 1", array($row_lessons->id));
        if($lesson_quiz && $lesson_quiz->count() > 0){
            $quiz_count = $lesson_quiz->first()->total;
        }
        
        // Build sidebar item
        $item_class = 'list-group-item';
        if($is_completed) $item_class .= ' list-group-item-success';
        if($is_locked) $item_class .= ' disabled';
        
        $html_lessons_sidebar .= '<div class="'.$item_class.'" id="lesson-'.$row_lessons->id.'">';
        $html_lessons_sidebar .= '<div class="d-flex justify-content-between align-items-center">';
        
        // Left side - lesson info
        $html_lessons_sidebar .= '<div class="flex-grow-1">';
        $html_lessons_sidebar .= '<h6 class="mb-1">';
        $html_lessons_sidebar .= '<span class="badge badge-primary mr-2">'.$lesson_number.'</span>';
        $html_lessons_sidebar .= '<span class="lesson-title">'.$lesson_name.'</span>';
        $html_lessons_sidebar .= '</h6>';
        
        $html_lessons_sidebar .= '<small class="text-muted">';
        $html_lessons_sidebar .= '<i class="fa fa-clock-o"></i> '.$row_lessons->duration;
        
        if($quiz_count > 0 && !$is_locked) {
            $html_lessons_sidebar .= ' | <a href="#" class="text-info take-quiz" data-lesson-id="'.$row_lessons->id.'" data-lesson-name="'.htmlspecialchars($lesson_name, ENT_QUOTES).'">';
            $html_lessons_sidebar .= '📝 <span class="en">Quiz ('.$quiz_count.')</span><span class="ar">اختبار ('.$quiz_count.')</span>';
            $html_lessons_sidebar .= '</a>';
        }

        // Add lesson files/attachments
        if($row_lessons->files && $row_lessons->files != "" && !$is_locked) {
            $lesson_files = json_decode($row_lessons->files, true);
            if(is_array($lesson_files) && count($lesson_files) > 0){
                $html_lessons_sidebar .= '<br><div class="lesson-attachments" style="margin-top: 8px; padding: 8px; background: #f8f9fa; border-radius: 4px; border-left: 3px solid #007bff;">';
                $html_lessons_sidebar .= '<div style="margin-bottom: 5px;"><i class="fa fa-paperclip" style="color: #007bff; margin-right: 5px;"></i>';
                $html_lessons_sidebar .= '<strong><span class="en">Attachments ('.count($lesson_files).')</span>';
                $html_lessons_sidebar .= '<span class="ar">الملحقات ('.count($lesson_files).')</span></strong></div>';

                foreach($lesson_files as $file_path){
                    $file_name = basename($file_path);
                    // Use secure download system with base64 encoding
                    $encoded_path = base64_encode($file_path);
                    $direct_url = ($obj_lg->GETLANG() == "en" ? "en" : "ar") . "/download-file/" . $encoded_path;
                    $html_lessons_sidebar .= '<div style="margin: 3px 0; padding: 4px 6px; background: white; border-radius: 3px; border: 1px solid #e9ecef;">';
                    $html_lessons_sidebar .= '<i class="fa fa-file-o" style="color: #6c757d; margin-right: 6px; font-size: 12px;"></i>';
                    $html_lessons_sidebar .= '<a href="'.$direct_url.'" target="_blank" style="text-decoration: none; color: #007bff; font-size: 13px; font-weight: 500;" title="'.htmlspecialchars($file_name, ENT_QUOTES).'">'.$file_name.'</a>';
                    $html_lessons_sidebar .= '</div>';
                }
                $html_lessons_sidebar .= '</div>';
            }
        }

        $html_lessons_sidebar .= '</small>';
        $html_lessons_sidebar .= '</div>';
        
        // Right side - status/action
        $html_lessons_sidebar .= '<div>';
        if($is_locked) {
            $html_lessons_sidebar .= '<span class="badge badge-secondary">🔒</span>';
        } else {
            // Show play button for all unlocked lessons (completed or not)
            $btn_class = $is_completed ? 'btn-success' : 'btn-primary';
            $btn_icon = $is_completed ? '<i class="fa fa-check-circle"></i>' : '<i class="fa fa-play"></i>';
            
            $html_lessons_sidebar .= '<button class="btn btn-sm '.$btn_class.' watch-lesson" ';
            $html_lessons_sidebar .= 'data-lesson-id="'.$row_lessons->id.'" ';
            $html_lessons_sidebar .= 'data-video="'.htmlspecialchars($url_video, ENT_QUOTES).'" ';
            $html_lessons_sidebar .= 'data-lesson-name="'.htmlspecialchars($lesson_name, ENT_QUOTES).'">';
            $html_lessons_sidebar .= $btn_icon;
            $html_lessons_sidebar .= '</button>';
        }
        $html_lessons_sidebar .= '</div>';
        
        $html_lessons_sidebar .= '</div>';
        $html_lessons_sidebar .= '</div>';
        
        $lesson_number++;
        $i++;
    }
}

// Calculate progress
if($total_lessons > 0) {
    $course_progress = round(($completed_lessons / $total_lessons) * 100);
}

// Get course-level quizzes
$res_course_quiz = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE course_id = ? AND (lesson_id IS NULL OR lesson_id = 0) AND is_active = 1", array($course_id));
if($res_course_quiz && $res_course_quiz->count() > 0) {
    $course_quiz_count = $res_course_quiz->first()->total;
}

// Prepare certificate section HTML
$get_certification = '';
// Check if user completed all lessons (for certificate eligibility)
$actual_completion_check = ($completed_lessons == $total_lessons && $total_lessons > 0);
if($purchased_by_user && $actual_completion_check && $user_id != "0") {
    $btn_text = ($obj_lg->GETLANG() == "en") ? "Get Certificate" : "الحصول على الشهادة";
    $get_certification = '<button class="btn btn-success btn-lg" onclick="saveCertification();" style="width: 100%; margin-top: 20px; padding: 15px 20px; font-size: 18px; font-weight: bold; color: white; background-color: #28a745; border: none; border-radius: 8px; cursor: pointer; white-space: normal; word-wrap: break-word;">'.$btn_text.'</button>';
}

// Pass variables to view
view::replace("[course_id]", $course_id);
view::replace("[course_name]", $course_name);
view::replace("[course_desc]", $course_desc);
view::replace("[course_image]", $course_image);
view::replace("[course_instructor]", $course_instructor);
view::replace("[course_duration]", $course_duration);
view::replace("[course_progress]", $course_progress);
view::replace("[total_lessons]", $total_lessons);
view::replace("[completed_lessons]", $completed_lessons);
view::replace("[html_lessons_sidebar]", $html_lessons_sidebar);
view::replace("[is_enrolled]", $is_enrolled ? "true" : "false");
view::replace("[has_purchased]", $purchased_by_user ? "true" : "false");
view::replace("[course_quiz_count]", $course_quiz_count);
view::replace("[user_id]", $user_id);
view::replace("[all_lessons_completed]", $actual_completion_check ? "true" : "false");
view::replace("[get_certification]", $get_certification);
view::replace("[pagename]", $pagename);
view::display();
?>