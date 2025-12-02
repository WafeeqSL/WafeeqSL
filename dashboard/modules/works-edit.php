<?php
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replace("[lang]", 	$obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg , 40);
$msg 			= "";
$name_en 		= "";	$name_ar 	= "";
$is_parent		= "";	$is_car		= "";
$old_image  	= "";
$img_err		= "";
$html_is_active = "";
$html_is_car	= "";

$params 		= explode("/" , $_GET["url"]);
$request_id 	= $params[count($params) - 1];
$html_typescat  = "";
$display_subcat = "display:none;";
if(isset($_POST['save'])){
  if($_POST['save'] && $_POST['saverequest'] == "save" ){
		//$msg 		 = $obj_lg->get('request-16');
      	$request_id 	= strip_tags($_POST['id']);
		$name_en     	= strip_tags($_POST['name_en']);
		$name_ar     	= strip_tags($_POST['name_ar']);
		$date     		= strip_tags($_POST['date']);
		$status     	= strip_tags($_POST['status']);
		
		$desc_ar		= strip_tags($_POST['desc_ar']);
		$desc_en		= strip_tags($_POST['desc_en']);

		$is_active	 	= isset( $_POST['is_active']) ? $_POST["is_active"] : "1";
		
		$old_imgwork    = $_POST["old_imgwork"];
		$arr_imgwork 	 = [];
		if(!empty($_FILES['image']['tmp_name'] )){
			$uploaddir = '../uploads/works/';
			$i = 1;
			foreach($_FILES['image']['name'] as $key => $val ){
				$fileimage  = basename($_FILES['image']['name'][$key]);
				$uploadfile = $uploaddir . $fileimage;
				if (move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)) {
					$arr_imgwork[] = "uploads/works/".$fileimage;
					//$i ++;
				}
				else {
					$fileimage = "uploads/works/ic_pickimage.png";
				}
			}
		}

		$works_images = ( count($arr_imgwork) > 0) ? json_encode($arr_imgwork , true) : $old_imgwork;

		//print_r($arr_imgwork);

	    $params = [
        	"name_en"      		=> $name_en,
        	"name_ar"      		=> $name_ar,
			"images"			=> $works_images,
			"desc_ar"      		=> $desc_ar,
        	"desc_en"      		=> $desc_en,
			"date"				=> $date,
			"status"			=> $status,
			"is_active"	   		=> $is_active,
			"dateupdated"		=> date("Y-m-d h:i:s"),
	    ];

		$result  = $obj_db->update('works', array("id" => $request_id ) ,$params);
		$msg  	 = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('works-edit-10') . "</label>" : '<label class="alert alert-danger">' .$obj_lg->get('works-edit-11') . "</label>";

	}
}


$row    = $obj_db->get('works',"*",array('id',"=",$request_id));
if($row->count() > 0){
  $row          	= $row->first();
  $name_en      	= $row->name_en;
  $name_ar      	= $row->name_ar;
  $desc_ar      	= $row->desc_ar;
  $desc_en      	= $row->desc_en;
  $date    			= $row->date;
  $status      		= $row->status;
  $old_imgwork		= $row->images;
  $isactive			= $row->is_active;
}


$html_is_active  = "";
$unselected 	 = ( $isactive == "0") ? "selected='selected'" : "";
$html_is_active .= "<option value='1'>مفعل</option>";
$html_is_active .= "<option value='0' ".$unselected.">عدم مفعل</option>";


view::replace("[request_id]",      $request_id);
view::replace("[name_en]",         $name_en);
view::replace("[name_ar]",         $name_ar);
view::replace("[desc_ar]",         $desc_ar);
view::replace("[desc_en]",         $desc_en);
view::replace("[date]",      	   $date);
view::replace("[status]",      	   		$status);
view::replace("[old_imgwork]",       $old_imgwork);

view::replace("[html_is_active]", 	$html_is_active);
view::replace("[pagename]", 		$pagename."/".$request_id);
view::replace("[msg]",          	$msg);
view::replace("[img_err]",      	$img_err);


view::display();
?>
