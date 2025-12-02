<?php
Class view{
	private static $content_file= "";

	public static function readfile($filename){
		self::$content_file = file_get_contents( DIR_VIEW."/".$filename.".view" );
	}
	public static function replace($w_search,$w_replace) {
		$w_search = $w_search ?? '';
		$w_replace = $w_replace ?? '';
		self::$content_file  = str_replace($w_search,$w_replace,self::$content_file);
	}

	public static function replaceall($name_search ,$lg , $length){
		for($i=1; $i<=$length ; $i++){
			self::$content_file  = str_replace("(".$name_search."-".$i.")", $lg->get($name_search."-".$i), self::$content_file);
		}
	}

	public static function replacepage($name_search ,$lg , $length){
		for($i=1; $i<=$length ; $i++){
			self::$content_file  = str_replace("[".$name_search."-".$i."]", $lg->get($name_search."-".$i), self::$content_file);
		}
	}

	public static function display(){
		echo self::$content_file;
	}

}
?>
