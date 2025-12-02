<?php
view::readfile("head");
view::replace("[language]", 	$obj_lg->GETLANG());
view::replace("[lang]", 	    $obj_lg->GETLANG());
view::replacepage("head",  	 	$obj_lg, 20);
view::replace("[url_client]", 	URL_HOST_Client );
view::display();
?>
