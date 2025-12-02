<?php
//print_r($isset($_SESSION['userdata_admin']);
/*
$name = "";
if( !isset($_SESSION['userdata_admin']) ){
	$url_dashboard 	= URL_HOST_Dashboard;
	
	header("Location: ".$url_dashboard."en/login");
	//header("Location: "."http://$_SERVER[HTTP_HOST]/buybeeb/dashboard/login");
}*/

view::readfile("header");
view::replace("[language]",  $obj_lg->GETLANG());
view::replace("[lang]",  	 $obj_lg->GETLANG());
view::replacepage("header",  $obj_lg, 40);
view::replace("[url_web]", 	 URL_HOST_WEB );
$pageurl 			= "";
if(isset($_GET["url"])){
	$pageurl = str_replace("en/", "", $_GET["url"]);
	$pageurl = str_replace("ar/", "",$pageurl);
}

$div_notlogin = "display:none";
$div_login 	  = "display:none";
if(isset($_SESSION['userdata_web'])){
	$div_login 	  = "display:inline-block";
}else{
	$div_notlogin 	  = "display:inline-block";
}
$html_cat		= '';
$res_cat        = $obj_db->get('categories',"*",array('id',">",0));
foreach($res_cat->results() as $row_cat)
{
	$name 		= ($obj_lg->GETLANG() == "en") ? $row_cat->name_en : $row_cat->name_ar;
	$html_cat	.= '<li><a class="dropdown-item" href="'.$obj_lg->GETLANG().'/courses/'.$row_cat->name_en .'">'.$name.'</a></li>';
}

$auto = ($obj_lg->GETLANG() == "en") ? "ml-auto" : "mr-auto";


$lang        = $obj_lg->GETLANG();
$res_        = $obj_db->get('zoom',"*",array('id',">",0));
$row_metting = $res_->last();

$metting_name           = ($obj_lg->GETLANG() == "en") ? $row_metting->name_en : $row_metting->name_ar;
$metting_id             =  $row_metting->metting_id;
$metting_password       =  $row_metting->metting_password;
$metting_id             = preg_replace('/\s+/', '', $metting_id);

$url_meeting = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB . "en/zoom-details?" : URL_HOST_WEB."ar/zoom-details?";
$url_meeting_index = ($obj_lg->GETLANG() == "en") ? URL_HOST_WEB."en/zoom" : URL_HOST_WEB."ar/zoom";
view::replace("[metting_name]",         $metting_name 		);
view::replace("[metting_id]",           $metting_id 		);
view::replace("[metting_password]",     $metting_password 	);
view::replace("[auto]", 	    		$auto 				);
view::replace("[pagename]",     		$pagename			);
view::replace("[html_cat]",   			$html_cat			);
view::replace("[pageurl]",   			$pageurl			);
view::replace("[username]",  			$name				);
view::replace("[url_client]", 			URL_HOST_Client 	);
view::replace("[div_notlogin]", 		$div_notlogin 		);
view::replace("[div_login]", 			$div_login 			);
view::replace("[url-meeting]", 			$url_meeting 			);
view::replace("[url-meeting-index]", 			$url_meeting_index 			);


//
view::display();
?>
