<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 				= "";		$status			= "0";
$user_id 			= "";		$amount 		= "";
$cardNumber			= "";		$course_id		= "0";
$visaId				= "";		$cardType		= "0";
$html_courses 	 	= "";		$old_is_active	= "";
$html_users 		= "";		$html_is_active = "";

$params 			= explode("/" , $_GET["url"]);
$request_id 		= $params[count($params) - 1];



if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$request_id  	= strip_tags($_POST['id']);
		$course_id     	= strip_tags($_POST['courses']);
		$user_id     	= strip_tags($_POST['users']);
		$amount     	= strip_tags($_POST['amount']);
		$status     	= strip_tags($_POST['status']);
		$visaId     	= strip_tags($_POST['visaId']);
		$cardType     	= strip_tags($_POST['cardType']);
		$cardNumber     	= strip_tags($_POST['cardNumber']);

	    $params = [
        	"course_id"      	=> $course_id,
        	"user_id"     	 	=> $user_id,
			"amount"	   	=> $amount,
			"status"	   	=> $status,
			"visaId"	   	=> $visaId,
			"cardType"	   	=> $cardType,
			"cardNumber"	   	=> $cardNumber,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result     = $obj_db->update('transaction' , array("id" => $request_id ) , $params);
		$msg  	    = ($result == true) ? '<label class="alert alert-success">' .  $obj_lg->get('course-zoom-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('course-zoom-11') ."</label>";
	
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
}



$row    = $obj_db->get('transaction',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $course_id      	= $row->course_id;
  $user_id      	= $row->user_id;
  $amount      		= $row->amount;
  $status      		= $row->status;
  $visaId      		= $row->visaId;
  $cardType      	= $row->cardType;
  $cardNumber      	= $row->cardNumber;
}

$html_courses 	 = "";
$res_ = $obj_db->get('courses',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$course_name   	= ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
		$selected 	 	= ($course_id == $line->id) ? "selected='selected'" : "";
  		$html_courses .= "<option value='".$line->id."' ".$selected."> $course_name </option>";
	}
}
$html_users 	 = "";
$res_ = $obj_db->get('users',"*",array('id',">",0));
foreach( $res_->results() as $line){
	if($line->is_active == "1"){
		$course_name   = $line->name . " " .$line->lastname;
		$selected 	   = ($user_id == $line->id) ? "selected='selected'" : "";
  		$html_users    .= "<option value='".$line->id."' ".$selected."> $course_name </option>";
	}
}


$html_status  	 = "";
$unselected 	 = ( $status == "0") ? "selected='selected'" : "";
$html_status 	.= "<option value='0' ".$unselected.">Not Paid</option>";

$unselected 	 = ( $status == "1") ? "selected='selected'" : "";
$html_status 	.= "<option value='1' ".$unselected.">Paid</option>";


view::replace("[request_id]",     		$request_id);
view::replace("[amount]",     			$amount);
view::replace("[status]",    			$status);
view::replace("[msg]",         			$msg);
view::replace("[visaId]",     			$visaId);
view::replace("[html_users]",    		$html_users);
view::replace("[html_courses]",    		$html_courses);
view::replace("[html_status]",    		$html_status);

view::replace("[cardType]",      		$cardType);
view::replace("[cardNumber]",      		$cardNumber);
view::replace("[pagename]",    			$pagename);
view::display();
?>
