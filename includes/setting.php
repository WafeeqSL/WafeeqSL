<?php
define ("URL_HOST_Client" 	, "https://wafeeq.com/dashboard/home");
define ("URL_HOST_Dashboard", "https://wafeeq.com/dashboard/");
define("URL_HOST_WEB"		, "https://wafeeq.com/");
define ("URL_HOST_Team"   	, "https://wafeeq.com/dashboard-team/home");
define ("URL_LOADNTEAMNOT" 	, "https://wafeeq.com/ajax/get-notification-team.php");
define ("DIR_VIEW" 			, "views");
define ("DIR_LANGUAGE" 		, "language");
define ("DEFAULT_LANGUAGE" 	, "en");
define ("IMAGE_LOGO" 	, "https://wafeeq.com/img/Wafeeq.png");

define ("DB_HOST" 	, "localhost");
define ("DB_USER" 	, "wafe_wafeeq");
define ("DB_PASS" 	, "Qatar@2027");
define ("DB_NAMEDB" , "wafe_wafeeq");
define ("DIR_PATH" , "/home/wafeeq.com/public_html/");

$GLOBALS['Setting']= array(

		'ConnectionDB'=>array(
			'HOST'	=> 'localhost',
			'USER'	=> 'wafe_wafeeq',
			'PASS'	=> 'Qatar@2027',
			'DB'	=> 'wafe_wafeeq'
		),

		'System'=>array(
			'Token'				=> 'REEMSHWKY',
			'DEBUG' 			=> true ,
			'WebUpload'			=> "https://wafeeq.com/uploads/",
		),

    'list_language'	=> array(
		"en"	=> array("English" , "Arabic" , "Sign Language"),
		"ar"	=> array( "اللغه الانجليزية" , "اللغة العربية" , "لغة الاشاره"),
	),

	'list_level'	=> array(
		"en"	=> array("Beginner"	, "Intermediate" , "Professional"),
		"ar"	=> array("مبتدئ" , "متوسط" , "محترف"),
	),
	
		"social"=>array(
			'fb'=>"",
			"twt"=>"",
			"insta"=>"",
			"linkedin"=>"",
			"google"=>"",
			"googlemap"=>"",
			"youtube"=>"",
		),

	);
class Setting{

	public static function get($path = null){

		if($path){

			$config= $GLOBALS['Setting'];
			$path= explode('/',$path);
			foreach ($path as $bit){
				if(isset($config[$bit])){
					$config=$config[$bit];
				}else {
					return false;
				}
			}
			return $config;
		}
}

public static function RandomNumeric($length){
	$nums = "123456789";
	$clen   = strlen( $nums )-1;   $id  = '';
	for ($i = 0; $i < $length; $i++) {    $id .= $nums[mt_rand(0,$clen)];   }
	return ($id);
}

	public static function GetIPAddress(){
		if(!empty($_SERVER['HTTP_CLIENT_IP'])){
			$ip = $_SERVER['HTTP_CLIENT_IP'];
		}elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
			$ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		}else{
			$ip = $_SERVER['REMOTE_ADDR'];
		}
		return $ip;
	}
	
	public static function getKeySetting($arr , $key_val){
		foreach ($arr as $row_s){
			if( strtolower( $row_s->key )  ==  strtolower( $key_val ) ){
				return $row_s->content;
			}
		}
		return "";
	}
}

class Users{
	public static function getUser($rowuser){
		$db = DB::getInstance();
		
		$wafeeq_name = "";			$wafeeq_phone	= "";
		$wafeeq_whatsapp = "";		$city_id ="";
		$area_id	  = "";			$service_24 = "";
		$category_id  = "";			$country_id = "";
		$wafeeq_status = "";
		$res  	 = $db->get('wafeeq',"*",array('user_id',"=",$rowuser->id));
		if($res->count() > 0 ){
			$row_al	 		   = $res->first();
			$wafeeq_name	   =$row_al->name;
			$wafeeq_phone     =$row_al->phone;
			$wafeeq_whatsapp  =$row_al->whatsapp;
			$city_id		   =$row_al->city_id;
			$area_id		   =$row_al->area_id;
			$service_24        =$row_al->service_24;
			$category_id       =$row_al->category_id;
			$country_id        =$row_al->country_id;
			$wafeeq_status	   =$row_al->status;
		}
		
		//ads
		$arr_slider    = [];
		$res_slider    = $db->get('slider',"*",array('user_id',"=",$rowuser->id));
		$num_slider    = $res_slider->count();
		if($num_slider > 0){
			$arr_slider	  = $res_slider->results();
		}
		
		$objUser = [
			"id"				=> $rowuser->id,
			"name"		   		=> $rowuser->name,
			"age"				=> $rowuser->age,
			"email"	   	   		=> $rowuser->email,
			"password"      	=> $rowuser->password,
			"phone"				=> $rowuser->mobile,
			"mobile"			=> $rowuser->mobile,
			"address" 			=> $rowuser->address,
			"gender"			=> $rowuser->gender,
			"codeactivation" 	=> $rowuser->codeactivation,
			"ip"      			=> $rowuser->ip,
			"profileimg"    	=> $rowuser->image,
			"image"    			=> $rowuser->image,
			"accesstoken"		=> $rowuser->accesstoken,
			"platform"      	=> $rowuser->platform,
			"devicename"		=> $rowuser->devicename,	
			"isverify"			=> $rowuser->isverify,
			"isactive" 			=> $rowuser->isactive,
			"lang" 				=> $rowuser->lang,
			"loginwith"			=> $rowuser->loginwith,
			"notifytoken"		=> $rowuser->notifytoken,
			"ischat"			=> $rowuser->ischat,			
			"isonline"			=> $rowuser->isonline,
			"lastlogin"			=> $rowuser->lastlogin,
			"twitter_userid"	=> $rowuser->twitter_userid,
			"gmail_userid"		=> $rowuser->gmail_userid,
			"apple_userid"		=> $rowuser->apple_userid,
			"datecreated" 		=> $rowuser->datecreated,
			"dateupdated" 		=> $rowuser->dateupdated,
			"type"				=> $rowuser->type,
			"facebook"			=> $rowuser->facebook,
			"instagram"			=> $rowuser->instagram,
			"twitter"			=> $rowuser->twitter,
			"whatapp"			=> $rowuser->whatapp,
			"wafeeq_name"      => $wafeeq_name,
			"wafeeq_phone"     => $wafeeq_phone,
			"wafeeq_whatsapp"	=> $wafeeq_whatsapp,
			"city_id"      		=> $city_id,
			"area_id"      		=> $area_id,
			"service_24"      	=> $service_24,
			"category_id"      	=> $category_id,
			"country_id"        => $country_id,
			"wafeeq_status"	=> $wafeeq_status,
			"num_slider"		=> $num_slider,
			"arr_slider"		=> $arr_slider,
		];
		
		return $objUser;
		
	}
}

function returnvalue($arr , $id_val){
	foreach($arr as $line){
		if($line->id == $id_val){
			return  $line;
		}
	}
	return null;
}

function __short($txt , $len = 200){
	$new_txt = $txt;
	if( strlen ( $txt ) > $len){
		$ind = strpos( $txt , " " , $len);
        if($ind == "") $ind = strlen ( $txt );
		$new_txt = substr( $txt ,0 , $ind ) . " ... ";
	}
	return $new_txt;
}
function returnObjectByCloumn($arr , $id_val , $column_name = "id"){
	foreach($arr as $line){
		if($line->$column_name == $id_val){
			return  $line;
		}
	}
	return null;
}
function random($length, $chars = '')
{
	if (!$chars) {
		$chars = implode(range('a','f'));
		$chars .= implode(range('0','9'));
	}
	$shuffled = str_shuffle($chars);
	return substr($shuffled, 0, $length);
}

function __returnAverageRate($db , $team_id){
	$max = 0;
	$n	 = 0;
	$res_course      = $db->get('courses',"*",array('team_id',"=",$team_id));
	foreach($res_course->results() as $row_course){
		$res_comments      = $db->get('course_rating',"*",array('course_id',"=",$row_course->id));
		$n += $res_comments->count();
		if($res_comments->count() > 0 ){
		foreach($res_comments->results() as $row_comment){
			$max = $max+$row_comment->rating;
		}
		}
	}

	$num_avg = $max / $n;
	$draw_star = '';
	for($j=0; $j < $num_avg ; $j ++){
		$draw_star .= '<img src="img/star.svg"/>';
	}

	for($j=$num_avg; $j < 5 ; $j ++){
		$draw_star .= '<img src="img/star-o.svg"/>';
	}

	return $draw_star;
}

function __drawStar($num_avg ){
	$draw_star = '';
	for($j=0; $j < $num_avg ; $j ++){
		$draw_star .= '<img src="img/star.svg"/>';
	}

	for($j=$num_avg; $j < 5 ; $j ++){
		$draw_star .= '<img src="img/star-o.svg"/>';
	}

	return $draw_star;
}

function __drawStarr($num_avg ){
	$draw_star = '';
	for($j=0; $j < $num_avg ; $j ++){
		$draw_star .= '<img src="img/star.svg" style="width:24px"/>';
	}

	for($j=$num_avg; $j < 5 ; $j ++){
		$draw_star .= '<img src="img/star-o.svg" style="width:24px"/>';
	}

	return $draw_star;
}
?>
