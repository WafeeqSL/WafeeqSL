<?php

class Notification{
	private static $actions = [
		"ADD",
		"EDIT",
		"DELETE"
	];
	private static $action_by_type = [	"team",	"user" ];
	private static $object_type = [	"courses",	"certification" , "lessons" ];
	public static function do_notification( $action , $action_id , $action_by , $object_id , $object_type){
		$db = DB::getInstance();
		
		$params = [
			"action"			=> $action,
			"action_by_id" 		=> $action_id,
			"action_by_type" 	=> $action_by,
			"object_id" 		=> $object_id,
			"object_type"		=> $object_type,
		];
		
		$result     = $db->insert('notification_admins', $params);
		return $result;
	}

	public static function notification_team_add_course(  $team_id , $course_id){
		return Notification::do_notification( "ADD" , $team_id , "team" , $course_id , "courses");
	}

	public static function notification_team_delete_course(  $team_id , $course_id){
		return Notification::do_notification( "DELETE" , $team_id , "team" , $course_id, "courses");
	}

	public static function notification_team_edit_course(  $team_id , $course_id){
		return Notification::do_notification( "EDIT" , $team_id , "team" , $course_id , "courses");
	}

	public static function notification_team_add_lesson(  $team_id , $lesson_id){
		return Notification::do_notification( "ADD" , $team_id , "team" , $lesson_id , "lessons");
	}

	public static function notification_team_edit_lesson(  $team_id , $lesson_id){
		return Notification::do_notification( "EDIT" , $team_id , "team" , $lesson_id , "lessons");
	}

	public static function notification_team_delete_lesson(  $team_id , $lesson_id){
		return Notification::do_notification( "DELETE" , $team_id , "team" , $lesson_id, "lessons");
	}

	

	public static function notification_team_add_certification(  $team_id , $certification_id){
		return Notification::do_notification( "ADD" , $team_id , "team" , $certification_id , "certification");
	}

	public static function notification_team_edit_certification(  $team_id , $certification_id){
		return Notification::do_notification( "EDIT" , $team_id , "team" , $certification_id , "certification");
	}

	public static function notification_team_delete_certification(  $team_id , $certification_id){
		return Notification::do_notification( "DELETE" , $team_id , "team" , $certification_id , "certification");
	}

	public static function notification_team_add_question(  $team_id , $question_id){
		return Notification::do_notification( "ADD" , $team_id , "team" , $question_id , "question");
	}

	public static function notification_team_edit_question(  $team_id , $question_id){
		return Notification::do_notification( "EDIT" , $team_id , "team" , $question_id , "question");
	}

	public static function notification_team_delete_question(  $team_id , $question_id){
		return Notification::do_notification( "DELETE" , $team_id , "team" , $question_id , "question");
	}
}

?>
