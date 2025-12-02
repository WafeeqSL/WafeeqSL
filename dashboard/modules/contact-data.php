<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$address_en 	= "";	$phone_1 	= "";
$phone_2	= "";	$address_ar	= "";
$facebook	= "";	$whatsapp	= "";
$youtube	= "";	$email		= "";
$twitter	= "";
$request_id	= '';	$instagram	= "";
$msg_filter = "";
//$params 		= explode("/" , $_GET["url"]);
//$request_id 	= $params[count($params) - 1];

$html_cat 	 	= "";


if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$address_en     = strip_tags($_POST['address_en']);
		$address_ar   	= strip_tags($_POST['address_ar']);
		$phone_1     = strip_tags($_POST['phone_1']);
		$phone_2   	 = strip_tags($_POST['phone_2']);
		$email 	 	 = strip_tags($_POST['email']);

		$facebook  	 = strip_tags($_POST['facebook']);
		$whatsapp 	 = strip_tags($_POST['whatsapp']);
		$youtube 	 = strip_tags($_POST['youtube']);
		$instagram 	 = strip_tags($_POST['instagram']);
		$twitter 	 = strip_tags($_POST['twitter']);
		$linkedin 	 = strip_tags($_POST['linkedin']);
		$youtube 	 = strip_tags($_POST['youtube']);
		$snapchat 	 = strip_tags($_POST['snapchat']);
		$tiktok 	 = strip_tags($_POST['tiktok']);
		
		
		$result  = $obj_db->update('setting' ,  array("id" => "1" ) ,  ["content" => $email]);
		$result  = $obj_db->update('setting' ,  array("id" => "2" ) ,  ["content" => $phone_1]);
		$result  = $obj_db->update('setting' ,  array("id" => "3" )  , ["content" => $phone_2]);
		$result  = $obj_db->update('setting' ,  array("id" => "4" ) , ["content" => $address_en]);
		$result  = $obj_db->update('setting' ,  array("id" => "5" ) , ["content" => $address_ar]);
		
		$result  = $obj_db->update('setting' ,  array("id" => "6" ) ,  ["content" => $facebook]);
		$result  = $obj_db->update('setting' ,  array("id" => "7" ) ,  ["content" => $twitter]);
		$result  = $obj_db->update('setting' ,  array("id" => "8" ) ,  ["content" => $linkedin]);
		$result  = $obj_db->update('setting' ,  array("id" => "9" ) ,  ["content" => $instagram]);
		$result  = $obj_db->update('setting' ,  array("id" => "10" ) , ["content" => $youtube]);
		$result  = $obj_db->update('setting' ,  array("id" => "11" ) , ["content" => $snapchat]);
		$result  = $obj_db->update('setting' ,  array("id" => "12" ) , ["content" => $tiktok]);
		$result  = $obj_db->update('setting' ,  array("id" => "13" ) , ["content" => $whatsapp]);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('contact-data-18'). "</label>" : '<label class="alert alert-danger">' .  $obj_lg->get('contact-data-17') . "</label>";

	}
}


$result_setting = $obj_db->get('setting',"*",array('id',">","0"));
$arr_s			= $result_setting->results();
if(count( $arr_s ) > 0 ){
	foreach( $arr_s as $row){
		if($row->key == "email"){
			$email  	   = $row->content;
		}else if($row->key == "address_en"){
			$address_en     = $row->content;
		}else if($row->key == "phone_1"){
			$phone_1     = $row->content;
		}else if($row->key == "phone_2"){
			$phone_2     = $row->content;
		}else if($row->key == "address_en"){
			$address_en     = $row->content;
		}else if($row->key == "address_ar"){
			$address_ar     = $row->content;
		}else if($row->key == "facebook"){
			$facebook    = $row->content;
		}else if($row->key == "twitter"){
			$twitter     = $row->content;
		}else if($row->key == "whatsapp"){
			$whatsapp     = $row->content;
		}else if($row->key == "instagram"){
			$instagram    = $row->content;
		}else if($row->key == "youtube"){
			$youtube    = $row->content;
		}else if($row->key == "linkedin"){
			$linkedin    = $row->content;
		}else if($row->key == "snapchat"){
			$snapchat    = $row->content;
		}else if($row->key == "tiktok"){
			$tiktok    = $row->content;
		}
	}
}



view::replace("[request_id]",  		$request_id);
view::replace("[address_en]",     	$address_en);		view::replace("[address_ar]",     $address_ar);
view::replace("[phone_1]",     		$phone_1);			view::replace("[phone_2]",     		$phone_2);

view::replace("[facebook]",    $facebook);
view::replace("[snapchat]",    $snapchat);
view::replace("[linkedin]",    $linkedin);
view::replace("[instagram]",   $instagram);
view::replace("[twitter]",     $twitter);
view::replace("[whatsapp]",    $whatsapp);
view::replace("[email]",       $email);
view::replace("[youtube]",     	$youtube);
view::replace("[tiktok]",     	$tiktok);
//
view::replace("[msg]",          $msg);
view::replace("[pagename]",     $pagename);
view::replace("[msg_filter]",   $msg_filter);
view::display();
?>
