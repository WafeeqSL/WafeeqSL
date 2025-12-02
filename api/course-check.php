<?php
require_once '../init.php';
$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "error";
$is_free = false;
$found = false;
$user_exist = false;
$thelog = "check token";
if(isset($_POST["newtoken"]) && $_POST["newtoken"] =="REEMSHWKY"){
    if(isset($_POST["course_id"]) && (int)$_POST["course_id"] != 0){
        $course_id = (int)$_POST["course_id"];
    }
    if(isset($_POST["user_id"]) && (int)$_POST["user_id"] != 0){
        $user_id = (int)$_POST["user_id"];
    }
    $thelog = "course_id and user_id ok";
    if(isset($user_id) && isset($course_id)){
        $row_course = $db->get('courses',"*",array('id',"=",$course_id));
        if($row_course->count() > 0){
            $thelog = "found course";
            $obj_course  = $row_course->first();
            if((int)$obj_course->price == 0){
                $is_free = true;
                $thelog = "course is free";
            }
        }
        $row_user = $db->get('users',"*",array('id',"=",$user_id));
        if($row_user->count() > 0){
            $user_exist = true;
            $thelog = "user_exist is free";
        }
    }
    if($user_exist  && $is_free){
        $thelog = "start check if course in user list";
        $result_course      = $db->get('user_course',"*",array('user_id',"=",$user_id));
        $course_list		= $result_course->results();
        foreach($course_list as $row){
            if( $row->course_id == $course_id){
                $found = true;
                $print_message = "success";
                $thelog = "already in user account";
            }
        }
    }
    if($user_exist  && $is_free && !$found){
        $thelog = "all condition is ready";
        $params = [
            "course_id" 	=> $course_id,
            "user_id"		=> $user_id,
        ];
        $result1 		= $db->insert('user_course',$params);
        $params = [
            "course_id" 	=> $course_id,
            "user_id"		=> $user_id,
            "amount"		=> 0,
            "status"		=> "paid",
            "cardType"		=> "",
            "visaId"		=> "",
            "cardNumber"	=> "",
        ];
        $result2 		  = $db->insert('transaction',$params);
        if($result1 == true && $result2 == true){
            $print_message = "success";
        }
    }
}
$array_print	= [
		"message"	=> $print_message,
        "log" => $thelog
];
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
