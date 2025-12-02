<?php
view::readfile("head");
view::replace("[language]", 	$obj_lg->GETLANG());

view::replacepage("head",  	 	$obj_lg, 20);
view::replace("[url_web]", 	    URL_HOST_WEB );
view::replace("[url_client]", 	URL_HOST_WEB );
view::replace("[lang]", 	    $obj_lg->GETLANG() );

$page_title = $obj_lg->get($pagename."-title");
$page_desc  = $obj_lg->get($pagename."-description");
if(!isset($pagename)){
	$pagename = '';
}
view::replace("[page-title]",           $page_title );
view::replace("[page-description]",     $page_desc );
view::display();
?>
