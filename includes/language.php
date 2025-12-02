<?php
Class language{
	public  static  $default = 'en';
	private  $filename;
	private  $data = array();

	public function __construct() {
		if(isset($_GET["url"])){
			$params_url = explode("/" , $_GET["url"]);
			if( !isset($params_url)) {
				$this->filename = DEFAULT_LANGUAGE;
			}else if( ! in_array( $params_url[0] , ["en","ar"])){
				$this->filename = DEFAULT_LANGUAGE;
			}else{
				$this->filename = $params_url[0];
				self::$default = $params_url[0];
			}
		}else{
			$this->filename = DEFAULT_LANGUAGE;
		}

		//$this->filename = $filename;

		$file = DIR_LANGUAGE  . '/' . $this->filename . '.php';
		if (file_exists($file)) {
			require_once($file);
			$this->data = $lang;	// This is array of language
			//return $this->data;
		}
		else {
			trigger_error('Error: Could not load language ' . $filename . '!');
			//  exit();
		}
	}

	public function echo($key){
		echo (isset($this->data[$key]) ? $this->data[$key] : $key);
	}
	public function get($key) {
		return (isset($this->data[$key]) ? $this->data[$key] : $key);
	}

	public static function GETLANG(){
		return self::$default;
	}

	public static function getText($arr , $key , $lg){
		$single_arr = $arr->$lg;
		return $single_arr[$key];
	}
/*
	public function load() {
		$file = DIR_LANGUAGE  . '/' . $this->filename . '.php';


		if (file_exists($file)) {
			$_ = array();

			require_once($file);

			//$this->data = $lang;	// This is array of language

			return $this->data;
		}
		else {
			echo "not found language";
			trigger_error('Error: Could not load language ' . $filename . '!');
			//  exit();
		}

	}
*/

}
?>
