<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$question_en 		= "";	$question_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";
$html_is_active = "";
$html_is_car	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id 	= strip_tags($_POST['id']);
		$question_en    = strip_tags($_POST['question_en']);
		$question_ar    = strip_tags($_POST['question_ar']);
		$answer_en     	= strip_tags($_POST['answer_en']);
		$answer_ar     	= strip_tags($_POST['answer_ar']);
		
		$answer_ar		= strip_tags($_POST['answer_ar']);
		$answer_en		= strip_tags($_POST['answer_en']);

		$is_active	 	= isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
	

	    $params = [
        	"question_en"       => $question_en,
        	"question_ar"       => $question_ar,
        	"answer_en"      	=> $answer_en,
			"answer_ar"			=> $answer_ar,
			"is_active"	   		=> $is_active,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('faqs', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('faqs-edit-10') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('faqs-edit-11') . "</label>";

	}
}


$row    = $obj_db->get('faqs',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $question_en      	= $row->question_en;
  $question_ar      	= $row->question_ar;
  $answer_ar      	= $row->answer_ar;
  $answer_en      	= $row->answer_en;
  $isactive			= $row->is_active;
}


$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";


view::replace("[request_id]",      $request_id);
view::replace("[question_en]",         $question_en);
view::replace("[question_ar]",         $question_ar);
view::replace("[answer_ar]",         $answer_ar);
view::replace("[answer_en]",         $answer_en);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
