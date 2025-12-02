<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);
$question_id 	= $params[count($params) - 1];

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$question_id    = strip_tags($_POST['questions']);
		$is_correct	 	= ( isset( $_POST['is_correct'] )) ? $_POST['is_correct'] : "0";
		$image      	= "";
		if ($_FILES['image']['name'] == "") {
			$img_err 					= "Select File To upload!";
			$image           = "";
		} else {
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
        	"name_en"       => $name_en,
        	"name_ar"       => $name_ar,
			"image"		    => $image,
			"question_id"	=> $question_id,
			"is_correct"	=> $is_correct,
	    ];

		$result     	= $obj_db->insert('questions_choose', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('questions-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('questions-add-11') ."</label>";
		
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
}

$html_questions 	 = "";
$res_questions 	 = $obj_db->get('questions',"*",array('id',">","0"));
foreach( $res_questions->results() as $line){
	if($line->is_active == "1"){
		$name	  		=  ($obj_lg->GETLANG() == "en") ? $line->title_en : $line->title_ar;
		$selected 		= ($question_id == $line->id) ? "selected='selected'" : "";
  		$html_questions  .= "<option value='".$line->id."' ".$selected."> $name </option>";
	}
}


view::replace("[html_questions]",     	$html_questions);
view::replace("[name_en]",     			$name_en);
view::replace("[name_ar]",     			$name_ar);

view::replace("[question_id]",         			$question_id);
view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[pagename]",    			$pagename."/".$question_id);
view::display();
?>
