<?php
header('Content-Type: text/html; charset=utf-8');
/*ITE template v0.3 CopyRights 2015 , for mor info Contact us: info@itegy.com */
class DB{
	private static $_instance =null;
	private $_pdo,
			$_query,
			$_error=false,
			$_results,
			$_count=0,
			$_last_insert_id=0;
	private function __construct(){
		try{
			$this->_pdo = new PDO(
				'mysql:host=' . DB_HOST . ';charset=utf8mb4;dbname=' . DB_NAMEDB,
				DB_USER,
				DB_PASS,
				array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'")
			);
			$this->_pdo->exec("SET NAMES 'utf8mb4'");
			$this->_pdo->exec("SET CHARACTER SET utf8mb4");
			$this->_pdo->exec("SET character_set_connection = utf8mb4");			
			//$this->_pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			//$this->_pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
		}catch(Exception $e){
			print_r(PDO::getAvailableDrivers());
			echo $e->getMessage();
			if(Setting::get('SYS/DEBUG') == true){
				print_r(PDO::getAvailableDrivers());
				echo $e->getMessage();
				die();
			}else{
				die("Some issues happened when connected to database");
			}
		}
	}
	public static function getInstance(){
		if(!isset(self::$_instance)){
			self::$_instance = new DB();
		}
		return self::$_instance;
	}
	public function query($sql, $params = array()){
		$this->_error = false;
		if($this->_query = $this->_pdo->prepare($sql)){
			
			$x =1;
			if(count($params)){
				foreach($params as $key=>$param){
					$this->_query->bindValue($x,$param);
					$x++;
				}
			}
			
			
				if($this->_query->execute()){
					$this->_results = $this->_query->fetchAll(PDO::FETCH_OBJ);
					$this->_count 	= $this->_query->rowCount();
				}else{
					$this->_error = true ;
				}
			
		}
		return $this;
	}

	public function action ($action, $table, $where = array()){
		if(count($where) === 3){
			$operators = array('=','<','>','<=','>=');

			$field    = $where[0];
			$operator = $where[1];
			$value    = $where[2];

			if (in_array($operator, $operators)){
				$sql="{$action} FROM {$table} WHERE {$field} {$operator} ? ORDER BY id ASC";

				if(!$this->query($sql, array($value))->error()){
					return $this;
				}
			}
		}
		return false;
	}
	

	public function get($table,$from, $where){
		return $this->action("SELECT $from" ,$table, $where);
	}
	public function delete($table, $where){
		return $this->action('DELETE', $table, $where);
	}
	public function insert($table, $fields=array()){
		if(count($fields)){
			$keys 	= array_keys($fields);
			$values = null;
			$x =1;
			/*
			foreach($fields as $field){
				$values.="?";
				if($x < count($fields)){
					$values.=',';
				}
				$x++;
			}
			*/
			$k_keys = "";
			foreach ($keys as $line){
				$k_keys .= '`'.$line.'`';
				$k_keys .= ',';
			}
			$k_keys = rtrim($k_keys, ",");
			
			//$values = rtrim($values, ",");
			foreach ($fields as $key => $value){

				//$value = str_replace('"','\'',$value);

				// Handle NULL values properly
				if ($value === null) {
					$values .= "NULL";
				} else {
					$values .= "'".$value."'";
				}
				$values .= ',';
			}
			$values = rtrim($values, ",");
			
			//$sql ="INSERT INTO {$table} ('".implode('','',$keys)."') VALUES ({$values}) ";
			$sql ="INSERT INTO `{$table}` (".$k_keys.") VALUES ({$values}); ";
	
			
			$conn = new mysqli(DB_HOST, DB_USER, DB_PASS , DB_NAMEDB);
			$conn->set_charset("utf8mb4");
			if ($conn) {
				if ($conn->query($sql) === TRUE) {
					//echo "New record created successfully";
					$this->_last_insert_id = $conn->insert_id;
					//return true;
				} else {
					//echo "Error: " . $sql . "<br>" . $conn->error;
					return false;
				}
				
				$conn->close();
				return true;
			}else{
				die("Connection failed: " . mysqli_connect_error());
				return false;
			}
			/*
			if(!$this->query($sql,$fields)->error()){
				return true;
			}
			*/
		}
		return false;
	}
	public function update($table , $ids=array() , $fields=array()){
		if(count($fields)){
			$set = '';
			$x =1;
			foreach($fields as $name =>$value){
				$set.="{$name} = ?";
				if($x < count($fields)){
					$set.=',';
				}
				$x++;
			}

			$col_name = "";
			$id 	  = "";
			foreach($ids as $name => $value){
				$column_name = $name;
				$id = $value;
			}

			$sql ="UPDATE {$table} SET {$set} WHERE {$column_name} = '". $id ."'";

			if(!$this->query($sql,$fields)->error()){
				return true;
			}
		}
		return false;
	}
	public function results(){
		return $this->_results;
	}
	public function first(){
		return $this->_results[0];
	}
	public function last(){
		return $this->_results[ $this->_count - 1 ];
	}
	public function error(){
		return $this->_error;
	}
	public function count(){
		return $this->_count;
	}
	public function lastInsertId(){
		return $this->_last_insert_id;
	}
}
?>
