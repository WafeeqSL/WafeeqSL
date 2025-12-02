<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
view::display();
?>
