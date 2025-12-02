<?php
view::readfile("footer");
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage("footer", $obj_lg, 23);

view::replace("[f_username]",  $obj_user->name_en);
view::replace("[f_email]",     $obj_user->email);
view::replace("[pagename]",    $pagename);
view::display();
?>
