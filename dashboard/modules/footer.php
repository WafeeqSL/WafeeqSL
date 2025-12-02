<?php
view::readfile("footer");
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage("footer",     $obj_lg, 23);

//page_name
view::replace("[page_name]",    $pagename);
view::display();
?>
