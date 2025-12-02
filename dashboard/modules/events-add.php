<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$name_en 	= "";	$name_ar 	= "";
$img_err	= "";

$params 		= explode("/" , $_GET["url"]);


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$desc_en     	= strip_tags($_POST['desc_en']);
		$desc_ar     	= strip_tags($_POST['desc_ar']);
		$date			= strip_tags($_POST['date']);
		$status			= strip_tags($_POST['status']);
		$address_ar		= strip_tags($_POST['address_ar']);
		$address_en		= strip_tags($_POST['address_en']);
		$image      	= "";

		
		$arr_imgevent = [];
		if(!empty($_FILES['image']['tmp_name'] )){
			$uploaddir = '../uploads/events/';
			$i = 1;
			foreach($_FILES['image']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['image']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
					$arr_imgevent[] = "uploads/events/".$fileimage;
				}
			}
		}

		$arr_videos = [];
		if(!empty($_FILES['video']['tmp_name'] )){
			$uploaddir = '../uploads/events/videos/';
			$i = 1;
			foreach($_FILES['video']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['video']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['video']['tmp_name'][$key], $uploadfile)) {
					$arr_videos[] = "uploads/events/videos/".$fileimage;
				}
			}
		}
		
		//$image = json_encode($arr_imgevent , true);
		$events_images = ( count($arr_imgevent) > 0) ? json_encode($arr_imgevent , true) : "";

	    $params = [
        	"name_en"       => $name_en,
        	"name_ar"       => $name_ar,
        	"desc_en"      	=> $desc_en,
			"desc_ar"		=> $desc_ar,
        	"date"      	=> $date,
			"status"		=> $status,
			"address_en"	=> $address_en,
			"address_ar"	=> $address_ar,
			"images"		=> $events_images,
			"videos"		=> json_encode($arr_videos   , true),
	    ];

		$result     	= $obj_db->insert('events', $params);
		$msg  	    	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('events-add-25') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('events-add-26') ."</label>";
		$msg_loading  	= ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('general-5').$obj_lg->get('events-add-10').$obj_lg->get("general-6") ."</label>": '<label class="alert alert-danger">' . $obj_lg->get('events-add-11') ."</label>";
		
		if($result == true){
			$name_ar = "";
			$name_en = "";
		}
	}
}

view::replace("[name_en]",     $name_en);
view::replace("[name_ar]",     $name_ar);
view::replace("[msg]",         $msg);
view::replace("[img_err]",     $img_err);
view::replace("[pagename]",    $pagename);
view::display();
?>
