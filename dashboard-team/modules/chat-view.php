<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg                 = "";
$params 						 = explode("/" , $_GET["url"]);
$request_id 		     = $params[count($params) - 1];
$team_id             = $obj_user->id;
view::replace("[request_id]", $request_id);
view::replace("[team_id]", $team_id);
view::replace("[msg]", $msg);
view::replace("[URL_CHATCHECK]"    , URL_CHATCHECK);
view::replace("[URL_CHATADD]"      , URL_CHATADD);
view::replace("[URL_CHATMSG]"      , URL_CHATMSG);
view::replace("[URL_CHATADDUSER]"  , URL_CHATADDUSER);
view::display();
?>
