<?php
class Pagination{
	private $_data = array(),
			$_count=0,
			$_db,
			$_error=false;
	public $per_page,
			$Data,
			$pageNums=array(),
			$value_count,
			$courrent_page;
	public function __construct(){
		//$this->_db = DB::getInstance();
	}		
	private function getData($datalist){
		$this->_data = $datalist;
		$this->_count = count($datalist);
	}
	public function paginate($datalist,$per_page){
			$this->per_page = $per_page;
			$this->getData($datalist);
			$this->value_count = count($this->_data);
			$counts = ceil($this->value_count / $this->per_page);
		if( Input::get('page') != 0 && Input::get('page') <= $counts && is_numeric(Input::get('page'))){
	 		$this->courrent_page = Input::get('page');
	 	}else{
	 		$this->courrent_page = 1;
	 	}
	 	$param1 = ($this->courrent_page - 1) * $this->per_page;
	 	$this->_data = array_slice($this->_data, $param1,$this->per_page);
	 	for($x=1; $x<= $counts; $x++){
	 		$this->pageNums[]= $x;
	 	}
	}
	 public function featchData(){
 	return $this->_data ;
 }
 	 public function featchDatacount(){
 	return $this->_count ;
 }
 public function nums(){
 	$page ='';
 	$URL = '?';
	$URL = $_SERVER['REQUEST_URI'];	
	$pqurl = Input::get('page');
	$URL = str_replace("&page=$pqurl", '', $URL);
 	    $nextPage = $this->courrent_page +1;
		$PreviousPage = $this->courrent_page -1;
		//$for = Input::get('for');
		//$pageSelected= Input::get('page');
		if($PreviousPage >0){
		$page .=  " <li class='paginate_button previous' ><a href='$URL"."&page={$PreviousPage}'>السابق</a></li>";
			}
			$num = count($this->pageNums);
		if($this->courrent_page+7 >= $num ){
			 for ($i=0; $i < $num ; $i++) { 
			 	$pageNEWNums[] = $this->pageNums[$i];
			 } 
		}else{
			for($x=$this->courrent_page -1;$x<= $this->courrent_page +6; $x++){	 		
		 		 $pageNEWNums[] = $this->pageNums[$x];
		 	}	
		}
	 	foreach ($pageNEWNums as $pageNum) { 
				if($pageNum == $this->courrent_page){
				$page .=	"<li class='paginate_button active'><a href='#'>$pageNum </a></li>" ;
				
				}elseif($pageNum){
					$page .=  "<li class='paginate_button '><a href='$URL"."&page=$pageNum'>$pageNum</a></li>";
				}
			}
			if($nextPage < count($this->pageNums)+1){
			$page .= " <li class='paginate_button next'><a href='$URL"."&page=$nextPage'>التالى</a></li>";
		}
		return $page;
 }
}
?>