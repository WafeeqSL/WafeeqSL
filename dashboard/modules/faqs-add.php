<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$question_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$question_en     	= strip_tags($_POST['question_en']);
		$question_ar     	= strip_tags($_POST['question_ar']);
		$answer_en     	= strip_tags($_POST['answer_en']);
		$answer_ar     	= strip_tags($_POST['answer_ar']);
		$image      	= "";

		

	    $params = [
        	"question_en"       => $question_en,
        	"question_ar"       => $question_ar,
        	"answer_en"      	=> $answer_en,
			"answer_ar"		=> $answer_ar,
	    ];

		$result     	= $obj_db->insert('faqs', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('faqs-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('faqs-add-11') ."</label>";
		$msg_loading  	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('general-5').$obj_lg->get('faqs-add-10').$obj_lg->get("general-6") ."</label>": '<label class="alert alert-danger">' . $obj_lg->get('faqs-add-11') ."</label>";
		
		if($result == true){
			$name_ar = "";
			$question_en = "";
		}
	}
}

view::replace("[question_en]",      $question_en);
view::replace("[name_ar]",     		$name_ar);
view::replace("[msg]",         		$msg);
view::replace("[img_err]",     		$img_err);
view::replace("[pagename]",    		$pagename);
view::display();
?>
