<?php
class Search{
	private $_count=0,
			$_db,
			$_error=false;
	public  $_columns      =array(),		// get the names of columns we can search it.
			$_searchresult =array() ,		// rows of result searchs
			$_keyword = "",
			$_tablename	= "";

	public function __construct(){
		$this->_db = DB::getInstance();
	}		
	public function get($tablename , $columns , $keywords){
			$this->_tablename = $tablename;
			$this->_columns   = $columns;
			$this->_keywords  = $keywords;

			return $this->action($tablename,$columns,$keywords);
	}
	public function action($tablename,$columns,$keywords){
		$content 	= $this->_db->get($tablename,"*",array('id',">",0));
		$results 	= $content->results();
		
		foreach ($results as $row) {
			for($i = 0; $i< count($columns) ; $i++){
				$namecolum = $columns[$i];
				$rowresult = $row->$namecolum;
				if(is_array($rowresult)){
					if(array_search($keywords, $rowresult) != ""){
						$this->_searchresult[] = $row;
					}
				}
				else{
					
					if(strstr(strtolower($rowresult), $keywords) !== false){
						$this->_searchresult[] = $row;
					}
				}

			}
		}
		return $this->_searchresult;
	}
	
	public function search_rows($results, $columns,$keywords){
		//$content 	= $this->_db->get($tablename,"*",array('id',">",0));
		//$results 	= $content->results();
		
		foreach ($results as $row) {
			for($i = 0; $i< count($columns) ; $i++){
				$namecolum = $columns[$i];
				$rowresult = $row->$namecolum;
				if(is_array($rowresult)){
					if(array_search($keywords, $rowresult) != ""){
						$this->_searchresult[] = $row;
					}
				}
				else{
					
					if(strstr(strtolower($rowresult), $keywords) !== false){
						$this->_searchresult[] = $row;
					}
				}

			}
		}
		return $this->_searchresult;
	}
	
}
?>