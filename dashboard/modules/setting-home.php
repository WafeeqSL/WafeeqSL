<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 		= "";
$percentage_course 	= "";	$min_price 				= "";
$msg_filter 		= "";	$old_conversionrate		= "";
//$params 		= explode("/" , $_GET["url"]);
//$request_id 	= $params[count($params) - 1];

$html_cat 	 		= "";
$old_coming_soon	= "0";
$float_comming_soon = ($obj_lg->GETLANG() == "en") ? "right"  : "left";
/*
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
		$percentage_course     	= strip_tags($_POST['percentage_course']);
		$min_price   			= strip_tags($_POST['min_price']);
		$annual_subscription	= strip_tags($_POST['annual_subscription']);
		$conversionrate			= strip_tags($_POST['conversionrate']);
		$is_coming_soon	 		= ( isset( $_POST['is_coming_soon'] )) ? $_POST['is_coming_soon'] : "0";
		
		$result  = $obj_db->update('setting' ,  array("id" => "14" ) ,  ["content" => $percentage_course]);
		$result  = $obj_db->update('setting' ,  array("id" => "15" ) ,  ["content" => $min_price]);
		$result  = $obj_db->update('setting' ,  array("id" => "16" ) ,  ["content" => $annual_subscription]);
		$result  = $obj_db->update('setting' ,  array("id" => "17" ) ,  ["content" => $is_coming_soon]);
		$result  = $obj_db->update('setting' ,  array("id" => "18" ) ,  ["content" => $conversionrate]);
		
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('setting-money-7') . "</label>" : '<label class="alert alert-danger">' . $obj_lg->get('setting-money-8') . "</label>";

	}
}


$result_setting = $obj_db->get('setting',"*",array('id',">","0"));
$arr_s			= $result_setting->results();
if(count( $arr_s ) > 0 ){
	foreach( $arr_s as $row){
		if($row->key == "percentage_course"){
			$percentage_course  	   = $row->content;
		}else if($row->key == "min_price"){
			$min_price     = $row->content;
		}
		else if($row->key == "annual_subscription"){
			$annual_subscription     = $row->content;
		}
		else if($row->key == "coming_soon"){
			$old_coming_soon     = $row->content;
		}
		else if($row->key == "conversionrate"){
			$old_conversionrate     = $row->content;
		}
		//
	}
}



view::replace("[min_price]",     			$min_price);
view::replace("[percentage_course]",     	$percentage_course);
view::replace("[annual_subscription]",     	$annual_subscription);
view::replace("[old_coming_soon]",     		$old_coming_soon);
view::replace("[float_comming_soon]",     	$float_comming_soon);
view::replace("[old_conversionrate]",     	$old_conversionrate);
view::replace("[msg]",          			$msg);
view::replace("[msg_filter]",   			$msg_filter);
*/
view::replace("[pagename]",     			$pagename);

view::display();
?>
