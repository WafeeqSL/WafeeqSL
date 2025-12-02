<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];

if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
    $team_id     	= $obj_user->id;
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		
		$image      	= strip_tags($_POST['old_image']);

		
		if (! ($_FILES['image']['name'] == "")){
			$path  =  upload::UploadImagePath( $_FILES['image'] , "../uploads/certification/");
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
            "image"           => $image,
            "team_id"         => $team_id,
             "dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result     	  = $obj_db->update('team_certification', array("id" => $request_id ) ,$params);
		$msg  	    	  = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('certification-add-20') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('certification-add-21') ."</label>";
		
		
		if($result == true){
			Notification::notification_team_edit_certification($team_id,$request_id);
			$name_ar = "";
			$name_en = "";
		}
	}
}
$row    = $obj_db->get('team_certification',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $team_id      	= $row->team_id;
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $old_image      	= $row->image;
}

view::replace("[request_id]",       $request_id);
view::replace("[name_en]",     			    $name_en);
view::replace("[name_ar]",     			    $name_ar);
view::replace("[team_id]",     	  $team_id);
view::replace("[old_image]",      $old_image);
view::replace("[msg]",         			$msg);

view::replace("[img_err]",     			$img_err);
view::replace("[pagename]",    			$pagename);
view::display();
?>
