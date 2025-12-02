<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";	$old_is_correct	 = "0";
$html_is_active = "";
$html_is_car	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en    	= strip_tags($_POST['name_en']);
		$name_ar    	= strip_tags($_POST['name_ar']);
		$question_id 	= strip_tags($_POST['questions']);
		$is_correct	 	= ( isset( $_POST['is_correct'] )) ? $_POST['is_correct'] : "0";
		$image       	= strip_tags($_POST['old_image']);
		
		if (! ($_FILES['image']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/questions/chooses/");
			if($path == "error002"){
				$img_err = "The image you try to upload is too large try another one. err002";
				$path = "";
			}
			elseif($path == "error001"){
				$img_err = "The image you try to upload is not valid,try another one. err001";
				$path = "";
			}else{
			  $image = str_replace("../","",$path) ;
			}
		}
	    $params = [
        	"name_en"      		=> $name_en,
        	"name_ar"      		=> $name_ar,
			"image"		   		=> $image,
			"question_id"		=> $question_id,
			"is_correct"	   		=> $is_correct,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('questions_choose', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('questions-edit-10') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('questions-edit-11') . "</label>";

	}
}


$row    = $obj_db->get('questions_choose',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $question_id	 	= $row->question_id;
  $old_image    	= $row->image;
  $is_correct		= $row->is_correct;
  $old_is_correct	= $row->is_correct;
}

$html_questions 	 = "";
$res_questions 	 = $obj_db->get('questions',"*",array('id',">","0"));
foreach( $res_questions->results() as $line){
	if($line->is_active == "1"){
		$name	  		  =  ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
		$selected 		  = ($question_id == $line->id) ? "selected='selected'" : "";
		$html_questions  .= "<option value='".$line->id."' ".$selected."> $name </option>";
	}
}

$html_is_active  = "";
$unselected 	 = ( $is_correct == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";


view::replace("[request_id]",   	$request_id);
view::replace("[name_en]",      	$name_en);
view::replace("[name_ar]",      	$name_ar);
view::replace("[old_image]",    	$old_image);
view::replace("[old_is_correct]",   $is_correct);

view::replace("[html_questions]",		$html_questions);
view::replace("[html_is_active]", 	$html_is_active);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
