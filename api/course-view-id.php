<?php
require_once '../init.php';


$db 			= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";
if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){

			$results_arr	 = [];
			$course_id	 	 = isset( $_POST["course_id"] ) ? strip_tags( $_POST["course_id"] ) : "0";
			$resultdata  	 = $db->get('courses', 	"*" , 	array('id',"=",$course_id));
			
			if($resultdata->count() > 0){
				$line = $resultdata->first();
					$obj_team		= [];
					$row_team    	= $db->get('teams',"*",array('id',	"=",	$line->team_id ));
					if($row_team->count() > 0){
						$obj_team   = $row_team->first();
					}
					
					$obj_category		= [];
					$row_category    	= $db->get('categories',"*",array('id',	"=",	$line->category_id ));
					if($row_category->count() > 0){
						$obj_category   = $row_category->first();
					}
					

					$arr_rating			= [];
					$re_rating    		= $db->get('course_rating',"*",array('course_id', "=", $line->id ));
					$count_rating  		= $re_rating->count();
					if($count_rating > 0){
						$arr_rating     = $re_rating->results();
					}

					$arr_lessons		= [];
					$re_lessons    		= $db->get('lessons',"*",array('course_id', "=", $line->id ));
					$count_lessons  		= $re_lessons->count();
					if($count_lessons > 0){
						$arr_lessons     = $re_lessons->results();
					}

					$rowdata 		= array(
						'id' 		  		=> $line->id,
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
						"obj_category"		=> $obj_category,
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
						"arr_lessons"		=> $arr_lessons,
						"count_rating"		=> $count_rating,
						'datecreated'		=> $line->datecreated,
						'dateupdated'		=> $line->dateupdated,
					);
					
					$results_arr	= $rowdata;
			}
		
			
			$print_data  = $results_arr;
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
