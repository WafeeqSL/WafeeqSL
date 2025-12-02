<?php
// Start output buffering to prevent header issues
ob_start();

$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 	= $obj_lg->get('request-16');
    	$team_id     	= $obj_user->id;
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$image      	= "";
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
          	"image"         => $image,
          	"team_id"       => $team_id
	    ];

		$result     	  = $obj_db->insert('team_certification', $params);
		$msg  	    	  = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('certification-add-20') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('certification-add-21') ."</label>";
		
		if($result == true){
			$arr_results = $obj_db->get('team_certification',"*",array('team_id',"=",$team_id));
			$row_last 	 = $arr_results->last();

			try {
				notification::notification_team_add_certification($team_id,$row_last->id);
			} catch (Exception $e) {
				// Notification failed but creation succeeded
			}

			// Clean output buffer before redirect
			ob_end_clean();

			// Redirect after successful creation to prevent blank page
			$lang = $obj_lg->GETLANG();
			$redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/certification?created=1";
			header("Location: $redirect_url");
			exit;
		}
	}
}

// Check for successful creation message
if(isset($_GET['created']) && $_GET['created'] == '1') {
    $msg = '<label class="alert alert-success">' . $obj_lg->get('certification-add-20') ."</label>";
}

// Initialize view system after all processing is complete
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);

view::replace("[name_en]",     		    $name_en);
view::replace("[name_ar]",     			$name_ar);
view::replace("[msg]",         			$msg);
view::replace("[img_err]",     			$img_err);
view::replace("[pagename]",    			$pagename);

// Clean output buffer before display
ob_end_clean();
view::display();
?>
