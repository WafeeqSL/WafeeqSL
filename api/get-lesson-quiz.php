<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

require_once '../init.php';

$obj_db = DB::getInstance();
$print_data = array();
$print_message = "success";

if (isset($_POST["token"])) {
    $requested_token = $_POST["token"];
    if ($requested_token == "REEMSHWKY") {
        
        $lesson_id = isset($_POST["lesson_id"]) ? strip_tags($_POST["lesson_id"]) : "";
        $user_id = isset($_POST["user_id"]) ? strip_tags($_POST["user_id"]) : "0";
        $lang = isset($_POST["lang"]) ? strip_tags($_POST["lang"]) : "en";
        
        if ($lesson_id != "") {
            // Get quiz questions for this lesson (only active ones)
            $res_ = $obj_db->query("SELECT * FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson_id));
            
            if ($res_ && $res_->count() > 0) {
                $questions = array();
                
                foreach ($res_->results() as $row_) {
                    $question = array();
                    $question['id'] = $row_->id;
                    
                    // Title: Language-specific
                    $question['title'] = ($lang == "en") ? $row_->title_en : $row_->title_ar;
                    
                    // Video: Language-specific with fallback
                    $question['video'] = ($lang == "en") ? 
                        ($row_->video ?: $row_->video_ar) : 
                        ($row_->video_ar ?: $row_->video);
                    
                    // Image: Language-specific with fallback
                    $question['image'] = ($lang == "en") ? 
                        ($row_->image ?: $row_->image_ar) : 
                        ($row_->image_ar ?: $row_->image);
                    
                    // Get answer choices
                    $res_answer = $obj_db->get('questions_choose', "*", array('question_id', "=", $row_->id));
                    $answers = array();
                    
                    if ($res_answer && $res_answer->count() > 0) {
                        foreach ($res_answer->results() as $answer_) {
                            $ans = array();
                            $ans['id'] = $answer_->id;
                            
                            // Text: Language-specific
                            $ans['text'] = ($lang == "en") ? $answer_->name_en : $answer_->name_ar;
                            
                            // Video: Language-specific with fallback
                            $ans['video'] = ($lang == "en") ? 
                                ($answer_->video ?: $answer_->video_ar) : 
                                ($answer_->video_ar ?: $answer_->video);
                            
                            // Image: Language-specific with fallback
                            $ans['image'] = ($lang == "en") ? 
                                ($answer_->image ?: $answer_->image_ar) : 
                                ($answer_->image_ar ?: $answer_->image);
                            
                            $ans['is_correct'] = $answer_->is_correct;
                            $answers[] = $ans;
                        }
                    }
                    
                    $question['answers'] = $answers;
                    $questions[] = $question;
                }
                
                $print_data = $questions;
            } else {
                $print_message = "NO_QUESTIONS";
                $print_data = array();
            }
        } else {
            $print_message = "ERR00000004"; // Missing parameters
        }
    } else {
        $print_message = "ERR00000003"; // Token not match
    }
} else {
    $print_message = "ERR00000002"; // Token error
}

$array_print = array(
    "data" => $print_data,
    "message" => $print_message
);

echo json_encode($array_print, JSON_UNESCAPED_UNICODE);
?>