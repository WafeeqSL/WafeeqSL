<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 40);

$html_ = '';
$lang = $obj_lg->GETLANG();

// Get lesson ID from URL
$params = explode("/", $_GET["url"]);
$lesson_id = $params[count($params) - 1];

// Get lesson details
$re_lesson = $obj_db->get('lessons', "*", array('id', "=", $lesson_id));
if($re_lesson->count() == 0) {
    // Lesson not found - redirect to courses
    header("Location: /".$lang."/courses");
    exit();
}

// Check if user is logged in and has access to the quiz
$row_lesson = $re_lesson->first();
$course_id = $row_lesson->course_id;
$user_id = 0;
$purchased_by_user = false;

if(isset($_SESSION['userdata_web'])){
    $row_user = $_SESSION['userdata_web'];
    $user_id = $row_user->id;

    // Check if user has purchased this course
    $arr_transaction = $obj_db->get('transaction',"*",array('user_id',"=",$user_id));
    $arr_transaction = $arr_transaction->results();

    foreach($arr_transaction as $transaction) {
        if($transaction->course_id == $course_id &&
           ($transaction->status == "paid" || $transaction->status == "is-paid" || $transaction->status == "1")) {
            $purchased_by_user = true;
            break;
        }
    }
}

// If user is not logged in or hasn't purchased, redirect with error
if($user_id == 0) {
    // Not logged in - redirect to login
    header("Location: /".$lang."/login?redirect=lesson-quiz/".$lesson_id);
    exit();
} else if(!$purchased_by_user) {
    // Not purchased - redirect to course details
    header("Location: /".$lang."/course-details/".$course_id."?error=quiz-locked");
    exit();
}

$lesson_name = ($obj_lg->GETLANG() == "en") ? $row_lesson->name_en : $row_lesson->name_ar;

// Get course details
$re_course = $obj_db->get('courses', "*", array('id', "=", $course_id));
if($re_course->count() > 0) {
    $row_course = $re_course->first();
    $course_name = ($obj_lg->GETLANG() == "en") ? $row_course->name_en : $row_course->name_ar;
} else {
    $course_name = "";
}

// Get questions for this specific lesson
$quizzes_count = 0;
$res_ = $obj_db->query("SELECT * FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson_id));
$quizzes_count = $res_->count();

// DEBUG: Add temporary debug output
if($lesson_id == 7) {
    echo "<!-- DEBUG: Lesson 7 filtering -->";
    echo "<!-- Query: SELECT * FROM questions WHERE lesson_id = $lesson_id AND is_active = 1 -->";
    echo "<!-- Count: $quizzes_count -->";
    echo "<!-- [quizzes-num] will be replaced with: $quizzes_count -->";
    if($res_->count() > 0) {
        foreach($res_->results() as $debug_q) {
            echo "<!-- Question ID: {$debug_q->id}, Title: {$debug_q->title_ar}, is_active: {$debug_q->is_active} -->";
        }
    }
    echo "<!-- END DEBUG -->";
}

if($quizzes_count == 0) {
    // No questions for this lesson - show message
    $html_ = '<div class="no-questions-message">';
    $html_ .= '<h3>'.$obj_lg->get('lesson-quiz-no-questions').'</h3>';
    $html_ .= '<p>'.$obj_lg->get('lesson-quiz-no-questions-desc').'</p>';
    $html_ .= '<a href="/'.$lang.'/course-details/'.$course_id.'" class="btn btn-primary">'.$obj_lg->get('lesson-quiz-back-to-course').'</a>';
    $html_ .= '</div>';
} else {
    // Build quiz questions
    $counter = 1;
    foreach($res_->results() as $row_) {
        $title = ($obj_lg->GETLANG() == "en") ? $row_->title_en : $row_->title_ar;
        $id = "'question-$counter'";
        $video_id = "'my-video-$counter'";
        
        $html_ .= '<div class="item" id="question-'.$counter.'">';
        $html_ .= '<div class="col-md-12 flex-column justify-content-between cols-card">';
        $html_ .= '<h3 class="quizze-title">'.$title.'</h3>';
        
        // Video question
        if($row_->video != "") {
            $html_ .= '<center>';
            $html_ .= '<video id='.$video_id.' ';
            $html_ .= 'class="video-js" controls="false" muted preload="auto"';
            $html_ .= 'width="640" height="264" autoPlay={true}';
            $html_ .= 'data-setup="{}">';
            $html_ .= '<source src="'.$row_->video.'" type="video/mp4" />';
            $html_ .= '<p class="vjs-no-js">';
            $html_ .= 'To view this video please enable JavaScript, and consider upgrading to a web browser that';
            $html_ .= '<a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>';
            $html_ .= '</p>';
            $html_ .= '</video>';
            $html_ .= '<div class="contain-btn-q">';
            $html_ .= '<button onclick="showAnswer('.$id.');" class="btn btn-out-thrid">'.$obj_lg->get('quizzes-9').'</button>';
            $html_ .= '<button onclick="restartVid('.$video_id.');" class="btn btn-out-thrid">'.$obj_lg->get("quizzes-10").'</button>';
            $html_ .= '<button onclick="playVid('.$video_id.');" class="btn btn-out-thrid">'.$obj_lg->get("quizzes-11").'</button>';
            $html_ .= '</div>';
            $html_ .= '<script>';
            $html_ .= 'setTimeout(function(){initVid('.$video_id.');},500)';
            $html_ .= '</script>';
            $html_ .= '</center>';
        }
        
        // Image question
        elseif($row_->image != "") {
            $html_ .= '<center>';
            $html_ .= '<img src="/'.$row_->image.'" class="question-image" style="max-width: 100%; height: auto;" />';
            $html_ .= '</center>';
        }
        
        $html_ .= '<div class="answer-result"></div>';
        $html_ .= '<ul class="chooses-images answers">';
        
        // Get answer choices
        $res_answer = $obj_db->get('questions_choose', "*", array('question_id', "=", $row_->id));
        foreach($res_answer->results() as $answer_) {
            $ans_name = ($obj_lg->GETLANG() == "en") ? $answer_->name_en : $answer_->name_ar;

            // DEBUG: Log what we're processing
            error_log("QUIZ DEBUG - Choice ID {$answer_->id}: text='{$ans_name}', video='{$answer_->video}', image='{$answer_->image}'");

            if(!empty($answer_->video)) {
                // Video answer (priority #1)
                error_log("QUIZ DEBUG - Showing VIDEO for choice {$answer_->id}");
                $html_ .= '<li data-is-correct="'.$answer_->is_correct.'" onclick="checkAnswer('.$id.', '.$answer_->is_correct.', '.$row_->id.', '.$answer_->id.');">';
                $html_ .= '<span class="video-choice">';
                $html_ .= '<iframe src="https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/'.$answer_->video.'/iframe" ';
                $html_ .= 'style="border: none; width: 200px; height: 120px;" ';
                $html_ .= 'allow="accelerometer; gyroscope; encrypted-media; picture-in-picture;" ';
                $html_ .= 'allowfullscreen="true"></iframe>';
                $html_ .= '</span></li>';
                $html_ .= '<!-- DEBUG: VIDEO choice ID '.$answer_->id.' -->';
            } elseif(!empty($answer_->image)) {
                // Image answer (priority #2)
                error_log("QUIZ DEBUG - Showing IMAGE for choice {$answer_->id}");
                $html_ .= '<li data-is-correct="'.$answer_->is_correct.'" onclick="checkAnswer('.$id.', '.$answer_->is_correct.', '.$row_->id.', '.$answer_->id.');">';
                $html_ .= '<span><img src="/'.$answer_->image.'" /></span></li>';
                $html_ .= '<!-- DEBUG: IMAGE choice ID '.$answer_->id.' -->';
            } elseif($ans_name != "") {
                // Text answer (priority #3 - fallback)
                error_log("QUIZ DEBUG - Showing TEXT for choice {$answer_->id}");
                $html_ .= '<li data-is-correct="'.$answer_->is_correct.'" onclick="checkAnswer('.$id.', '.$answer_->is_correct.', '.$row_->id.', '.$answer_->id.');">';
                $html_ .= '<span><i class="text">'.$ans_name.'</i></span></li>';
                $html_ .= '<!-- DEBUG: TEXT choice ID '.$answer_->id.' -->';
            }
        }
        
        $html_ .= '</ul>';
        $html_ .= '</div>';
        $html_ .= '</div>';
        
        $counter++;
    }
}

// Get user data
$row_usr = $_SESSION['userdata_web'];

// Pass data to view
view::replace("[user-id]", $row_usr->id);
view::replace("[course-name]", $course_name);
view::replace("[course-id]", $course_id);
view::replace("[lesson-name]", $lesson_name);
view::replace("[lesson-id]", $lesson_id);
view::replace("[html_]", $html_);
view::replace("[quizzes-num]", $quizzes_count);
view::replace("[pagename]", $pagename);

// DEBUG: Add to HTML output to see what's happening
if($lesson_id == 7) {
    echo "<!-- TEMPLATE DEBUG: [quizzes-num] replaced with: $quizzes_count -->";
    echo "<!-- HTML content length: " . strlen($html_) . " characters -->";
}

// Force no-cache headers
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

view::display();
?>