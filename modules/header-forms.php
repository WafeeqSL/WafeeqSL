<?php
	view::readfile("header-forms");
	view::replace("[language]", 	$obj_lg->GETLANG());
	view::replace("[lang]",         $obj_lg->GETLANG());
	view::replacepage("header-forms",    	$obj_lg, 20);

	$lg = $obj_lg->GETLANG();
	$display_en		= "display:none;";
	$display_ar		= "display:none;";
	$pageurl = "";
	if(isset($_GET["url"])){
		$pageurl = str_replace("en/", "", $_GET["url"]);
		$pageurl = str_replace("ar/", "",$pageurl);
	}
	if( $obj_lg->GETLANG() == "en"){
		$display_en		= "display:none;";
		$display_ar		= "display:inline-block;";
	}else{
		$display_en		= "display:inline-block;";
		$display_ar		= "display:none;";
	}

	$title 			 = $obj_lg->get($pagename.'-title');
	$description	 = $obj_lg->get($pagename.'-desc');
	$keywords 		 = $obj_lg->get($pagename.'-keywords');


	view::replace("[pageurl]",     $pageurl);
	view::replace("[display_en]",  $display_en);
	view::replace("[display_ar]",  $display_ar);
	view::replace("[url_host]",    		URL_HOST_WEB );
	view::replace("[title]",    	 	$title );
	view::replace("[description]", 		$description );
	view::replace("[keywords]", 	 	$keywords );

	view::display();

?>
