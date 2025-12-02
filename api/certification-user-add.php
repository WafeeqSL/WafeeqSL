<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
function checkFound($arr , $course_id , $user_id ){
	foreach($arr as $row){
		if( $course_id   == $row->course_id 	&& $user_id 	== $row->user_id ) 
		return $row->id;
	}
	return "";
}
function create_certification_code($db){
	$chars = '123456789abcdefghijklmnopqrstuvwxyz';
	$maxAttempts = 10;
	    for ($attempt = 0; $attempt < $maxAttempts; $attempt++) {
			$code = '';
			for ($i = 0; $i < 24; $i++) {
         	   $code .= $chars[random_int(0, 34)];
			}
			$code_query = $db->get('user_certification',"*",array('certification_code',"=",$code));
			if($code_query->count() == 0){
				return $code;
			}
		}
		return false;
}
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
			$course_id	 	 	= isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "";
			$user_id		 	= isset( $_POST["user_id"] )   ? strip_tags( $_POST["user_id"] ) : "";
			
			// Check if user has purchased the course
			$purchase_check = $db->query("
				SELECT t.id
				FROM transaction t
				WHERE t.user_id = ? AND t.course_id = ?
				AND (t.status = 'paid' OR t.status = 'is-paid' OR t.status = '1')
			", array($user_id, $course_id));

			if($purchase_check->count() == 0) {
				$print_message = "ERR00000001"; // User hasn't purchased the course
				$array_print = ["data" => "", "message" => $print_message];
				echo json_encode($array_print, JSON_UNESCAPED_UNICODE);
				exit();
			}

			// Check if user has completed ALL lessons in the course
			$total_lessons_query = $db->query("SELECT COUNT(*) as total FROM lessons WHERE course_id = ?", array($course_id));
			$total_lessons = $total_lessons_query->first()->total;

			$completed_lessons_query = $db->query("
				SELECT COUNT(DISTINCT lv.lesson_id) as completed
				FROM lesson_viwed lv
				INNER JOIN lessons l ON l.id = lv.lesson_id
				WHERE lv.user_id = ? AND l.course_id = ?
			", array($user_id, $course_id));
			$completed_lessons = $completed_lessons_query->first()->completed;

			if($total_lessons == 0 || $completed_lessons != $total_lessons) {
				$print_message = "ERR00000010"; // Course not completed - need to finish all lessons
				$array_print = ["data" => "", "message" => $print_message];
				echo json_encode($array_print, JSON_UNESCAPED_UNICODE);
				exit();
			}

			// Auto-update enrollment status if exists
			$enrollment_check = $db->query("SELECT * FROM user_course WHERE user_id = ? AND course_id = ?", array($user_id, $course_id));
			if($enrollment_check->count() > 0) {
				$enrollment = $enrollment_check->first();
				if($enrollment->status != "finished" && $enrollment->status != "finish") {
					$db->query("UPDATE user_course SET status = 'finished', dateupdated = ? WHERE user_id = ? AND course_id = ?",
						array(date('Y-m-d H:i:s'), $user_id, $course_id));
				}
			} else {
				// Create enrollment record for tracking
				$enroll_params = [
					"course_id" => $course_id,
					"user_id" => $user_id,
					"status" => "finished",
					"datecreated" => date("Y-m-d H:i:s"),
					"dateupdated" => date("Y-m-d H:i:s")
				];
				$db->insert('user_course', $enroll_params);
			}
			
			$res_question       = $db->get('user_certification',"*",array('id',">",0));
			$answer_question_list		= $res_question->results();
			$params = [
				"course_id" 	=> $course_id,
				"user_id"		=> $user_id,
			];

			$found_id = checkFound($answer_question_list, $course_id , $user_id );
			if( $found_id  == ""){
				$certification_code = create_certification_code($db);
				if($certification_code){
					$params["certification_code"] = $certification_code;
					$result 		= $db->insert('user_certification',$params);
					$print_message 	= ($result == true) ? "success" : "ERR00000008";
					$print_data = $certification_code;
				}else{
					$print_message = "ERR00000003";		
				}
			}else{
				// Return existing certificate code instead of error
				$existing_cert = $db->get('user_certification',"*",array('id',"=",$found_id));
				if($existing_cert->count() > 0){
					$row = $existing_cert->first();
					$print_data = $row->certification_code;
					$print_message = "success";
				}else{
					$print_message = "ERR00000002";
				}
			}
			

		}else{
			$print_message = "ERR00000003";        // token not match
		}
	}else{
		$print_message = "ERR00000002";           // token error
	}

$array_print	= [
		"data"		=> $print_data,
		"message"	=> $print_message,
];
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
