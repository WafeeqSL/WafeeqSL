<?php
require_once '../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			$categories_values	= isset( $_POST["categories_values"] ) ? $_POST["categories_values"] : "";
			$teams_values		= isset( $_POST["teams_values"] ) ? $_POST["teams_values"] : "";
			$price				= isset( $_POST["price_value"] )  ? $_POST["price_value"] : "";
			$search_name		= isset( $_POST["search_name"] )  ? $_POST["search_name"] : "";

			$re_teams 		 = $db->get('teams', "*" , array('id',">","0"));
			$arr_teams       = $re_teams->results();

			$re_categories   = $db->get('categories', "*" , array('id',">","0"));
			$arr_categories  = $re_categories->results();

			$results_arr	 = [];
			$resultdata  	 = $db->query("SELECT * FROM courses WHERE id > 0 AND is_active = 1");
			
			if($resultdata->count() > 0){
				foreach($resultdata->results() as $line){
					$obj_team 		= returnvalue($arr_teams , 		$line->team_id);
					$obj_category   = returnvalue($arr_categories , $line->category_id);

					$res_lessons    = $db->get('lessons',"*",array('course_id',"=",$line->id ));
					$count_lessons  = $res_lessons->count();

					$rowdata 	= array(
						'id' 		  		=> $line->id,
						'count_lessons' 	=> $count_lessons,
						'name_en'      		=> $line->name_en,
						'name_ar'			=> $line->name_ar,
						"short_en"			=> $line->short_en,
						"short_ar"			=> $line->short_ar,
						'desc_en'			=> $line->desc_en,
						'desc_ar'			=> $line->desc_ar,
						'price'				=> $line->price,
						'team_id'			=> $line->team_id,
						'obj_team'			=> $obj_team,
						'category_id'		=> $line->category_id,
						'obj_category'		=> $obj_category,
						'is_active'			=> $line->is_active,
						'keywords'			=> $line->keywords,
						'date_start'		=> $line->date_start,
						'date_end'			=> $line->date_end,
						'status'			=> $line->status,
						'images'     		=> json_decode ( $line->images , true ),
						'images_en'     	=> json_decode ( $line->images_en , true ),
						'video_intro'     	=> $line->video_intro,
						'condition_en'     	=> $line->condition_en,
						'condition_ar'     	=> $line->condition_ar,
						'includes_en'     	=> $line->includes_en,
						'includes_ar'     	=> $line->includes_ar,
						'count_lessons'		=> $count_lessons,
						'datecreated'		=> $line->datecreated,
						'dateupdated'		=> $line->dateupdated,
					);
					if($categories_values != "")
					{
						$arr_categories_values = explode("," , $categories_values);
						if(!in_array( $line->category_id ,$arr_categories_values)  )
						{
							$rowdata = "";
						}
					}

					if($teams_values != "")
					{
						$arr_team_values = explode("," , $teams_values);
						if( !in_array( $line->team_id ,$arr_team_values)  )
						{
							$rowdata = "";
						}
					}
					
					if( $price != "" && $price != "all"){
						if($price == "free"){
							if( ! ( $line->price == "0" || $line->price == "")){
								$rowdata = "";
							}
							
						}
						else if( ($price == "paid" )){
							if( ! ($line->price != "0" ) ) {
								$rowdata = "";
							}
						}
					}

					if(isset($name) && $name != ""){
						if( strpos($rowdata['name_en'], $name) !== false ){
							
						}else{
							$rowdata = null;
						}
					}

					if(isset($name) && $name != ""){
						if( strpos($rowdata['name_ar'], $name) !== false ){
							
						}else{
							$rowdata = null;
						}
					}

					if($rowdata != ""){
						$results_arr[]	= $rowdata;
					}
				}
			}
		
			
			$print_data  = array_reverse( $results_arr );
		}else{
			$print_message = "ERR00000003";        // token not match
		}
}else{
	$print_message = "ERR00000002";           // token error
}
//}
//else{
//$print_message =  "ERR00000001";// no data
//}

$array_print	= [
		"data"		=> $print_data,
		"message"	=> $print_message,
];
//echo "<pre />";
//print_r($array_print);
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
