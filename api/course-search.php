<?php
require_once '../init.php';


$db 					= DB::getInstance();
$print_data 	= "";
$print_message 	= "success";

if(isset($_POST["token"])){
		$requested_token 	= $_POST["token"];
		if($requested_token == "REEMSHWKY"){
			
			$search_term	 	= isset( $_POST["search_term"] ) ? strip_tags( $_POST["search_term"] ) : "";
			$lang	 			= isset( $_POST["lang"] ) ? strip_tags( $_POST["lang"] ) : "en";
			
			$result = $db->query("SELECT * FROM courses WHERE id > 0 AND is_active = 1");
			if($result->count() > 0 ){
				$html_data = '';
				$arr_data = array_reverse( $result->results() );        
				foreach($arr_data as $line)
				{
					$name  = ($lang == "en") ? $line->name_en : $line->name_ar;
  					$desc  = ($lang == "en") ? $line->desc_en : $line->desc_ar;
					$image =  "img/no-image.svg";

					$arr_images = json_decode( $line->images );
					if( $arr_images != "" ){
						if(is_array($arr_images) && count($arr_images) > 0)
							$image =   $arr_images[0];
						else{
							$image =  "img/no-image.svg";
						}
					}

					$html_data 	 .= '<a href="'.$lang.'/course-details/'.$line->id.'" class="search-result">';
					$html_data 	 .= '<div class="item-image"><img src="' . $image . '" alt="' . $name . '"></div>';
					$html_data 	 .= '<div class="item-details">';
					$html_data 	 .= '<h3>' . $name . '</h3>';
					$html_data 	 .= '<p class="item-summary">' . __short($desc , 100) . '</p>';
					//$html_data 	 .= '<span class="product-price">' . $product_price . '</span>';
					$html_data 	 .= '</div>';
					$html_data 	 .= '</a>';
				}
			}
			$print_data 	= $html_data;
			$print_message 	= "success" ;

		}else{
			$print_message = "ERR00000003";        // token not match
		}
	}else{
		$print_message = "ERR00000002";           // token error
	}

$array_print	= [
		"data"		=> $print_data,
		"message"	=> $print_message,
];
echo json_encode($array_print,JSON_UNESCAPED_UNICODE );
