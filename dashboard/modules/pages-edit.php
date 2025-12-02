<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$title_en 	= "";	$title_ar 	= "";
$content_en = "";	$content_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$title_en     	= strip_tags($_POST['title_en']);
		$title_ar     	= strip_tags($_POST['title_ar']);
		$content_en     	= ($_POST['desc_en']);
		$content_ar     	= ($_POST['desc_ar']);		

	    $params = [
        	"title_en"      	=> $title_en,
        	"title_ar"      	=> $title_ar,
        	"content_en"    	=> $content_en,
			"content_ar"		=> $content_ar,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result     	= $obj_db->update('pages', array("id" => $request_id ) ,$params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-add-10') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		$msg_loading  	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('general-5').$obj_lg->get('courses-add-10').$obj_lg->get("general-6") ."</label>": '<label class="alert alert-danger">' . $obj_lg->get('courses-add-11') ."</label>";
		
		if($result == true){
			$title_ar = "";
			$title_en = "";
		}
	}
}

$row    = $obj_db->get('pages',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $title_en      	= $row->title_en;
  $title_ar      	= $row->title_ar;
  $content_en      	= $row->content_en;
  $content_ar      	= $row->content_ar;
  $datecreated      = $row->datecreated;
}


//
view::replace("[request_id]",     	$request_id);
view::replace("[title_en]",     	$title_en);
view::replace("[title_ar]",     	$title_ar);
view::replace("[content_en]",     	$content_en);
view::replace("[content_ar]",     		$content_ar);
view::replace("[msg]",         		$msg);
view::replace("[img_err]",     		$img_err);
view::replace("[pagename]",    		$pagename);
view::display();
?>
