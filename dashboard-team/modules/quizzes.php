<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$html_          = '';
$lang           = $obj_lg->GETLANG();

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

$re_course              = $obj_db->get('courses',"*",array('id',"=",$request_id ));
if($re_course->count() > 0 ){
    $row_course         = $re_course->first();
    $course_id          = $row_course->id;
    $course_name        = ($obj_lg->GETLANG() == "en") ? $row_course->name_en : $row_course->name_ar;
}

$quizzes_count      = 0;
$res_               = $obj_db->query("SELECT * FROM questions WHERE course_id = ? AND is_active = 1", array($request_id));
$quizzes_count      = $res_->count();
$counter = 1;
foreach($res_->results() as $row_)
{
    $title         = ($obj_lg->GETLANG() == "en") ? $row_->title_en : $row_->title_ar;
$id         = "'question-$counter'";
$video_id   = "'my-video-$counter'";
$html_ .='<div class="item" id="question-'.$counter.'">';
$html_ .='<div class="col-md-12 flex-column justify-content-between cols-card">';
$html_ .='<h3 class="quizze-title">'.$title.'</h3>';
if($row_->video != ""){
    $html_ .='<center>';
    $html_ .='<video    id='.$video_id.' ';
    $html_ .='class="video-js"   controls="false"   muted   preload ="auto"';
    $html_ .='width= "640"  height  = "264" autoPlay={true} //poster  ="img/loading.gif"';
    $html_ .='data-setup="{}">';
    $html_ .='<source src="'.$row_->video.'" type="video/mp4" />';
    $html_ .='<p class="vjs-no-js">';
    $html_ .='To view this video please enable JavaScript, and consider upgrading to a web browser that';
    $html_ .='<a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>';
    $html_ .='</p>';
    $html_ .='</video>';
    $html_ .='<div class="contain-btn-q">';
    $html_ .='<button onclick="showAnswer('.$id.');" class="btn btn-out-thrid">'.$obj_lg->get('quizzes-9').'</button>';
    $html_ .='<button onclick="restartVid('.$video_id.');" class="btn btn-out-thrid">'.$obj_lg->get("quizzes-10").'</button>';
    $html_ .='<button onclick="playVid('.$video_id.');" class="btn btn-out-thrid">'.$obj_lg->get("quizzes-11").'</button>';
    $html_ .='</div>';
    $html_ .='<script>';
    //$html_ .= 'initVid('.$video_id.')';
    $html_ .= 'setTimeout(function(){initVid('.$video_id.');},500)';
    $html_ .= '</script>  ';
    $html_ .= '</center>';
}

$html_ .= '<div class="answer-result"></div>';
$html_ .= '<ul  class="chooses-images answers">';
//get choose answers in our system

$res_answer               = $obj_db->get('questions_choose',"*",array('question_id',"=",$row_->id));
foreach($res_answer->results() as $answer_){
    $ans_name = ($obj_lg->GETLANG() == "en") ? $answer_->name_en : $answer_->name_ar;

    if(!empty($answer_->video)) {
        // Video answer (priority #1)
        $html_ .= '<li data-is-correct="'. $answer_->is_correct .'" onclick="checkAnswer('.$id.' , '. $answer_->is_correct .', '.$row_->id.' , '.$answer_->id.');">';
        $html_ .= '<span class="video-choice">';
        $html_ .= '<iframe src="https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/'.$answer_->video.'/iframe" ';
        $html_ .= 'style="border: none; width: 200px; height: 120px;" ';
        $html_ .= 'allow="accelerometer; gyroscope; encrypted-media; picture-in-picture;" ';
        $html_ .= 'allowfullscreen="true"></iframe>';
        $html_ .= '</span></li>';
    }
    elseif(!empty($answer_->image)) {
        // Image answer (priority #2)
        $html_ .= '<li data-is-correct="'. $answer_->is_correct .'" onclick="checkAnswer('.$id.' , '. $answer_->is_correct .', '.$row_->id.' , '.$answer_->id.');"> <span> <img src="'.$answer_->image.'" /> </span></li>';
    }
    elseif($ans_name != ""){
        // Text answer (priority #3 - fallback)
        $html_ .= '<li data-is-correct="'. $answer_->is_correct .'" onclick="checkAnswer('.$id.' , '. $answer_->is_correct .', '.$row_->id.' , '.$answer_->id.');"> <span> <i class="text"> '. $ans_name .' </i> </span></li>';
    }

}

$html_ .= '</ul>';
$html_ .= '</div>';
$html_ .= '</div>';

$counter    ++;
}

$row_usr            = $_SESSION['userdata_web'];

view::replace("[user-id]",          $row_usr->id  );
view::replace("[course-name]",      $course_name );
view::replace("[course-id]",        $course_id );
view::replace("[html_]",            $html_ );
view::replace("[name]",             $name );
view::replace("[quizzes-num]",       $quizzes_count );
view::replace("[pagename]",         $pagename);
view::display();
?>
