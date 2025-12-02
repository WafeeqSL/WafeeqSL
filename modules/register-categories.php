<?php
view::readfile($pagename);
view::replace("[language]",     $obj_lg->GETLANG());
view::replace("[lang]",         $obj_lg->GETLANG());
view::replacepage($pagename,    $obj_lg , 40);
$msg    = "";

$_html_categories		= '';
$res_cat        = $obj_db->get('categories',"*",array('id',">",0));
foreach($res_cat->results() as $row_cat)
{
	$name 		= ($obj_lg->GETLANG() == "en") ? $row_cat->name_en : $row_cat->name_ar;

    $_html_categories	.= '<label class="contain_check contain_check_small">' . $name;
    $_html_categories	.= '<input type="checkbox" name="categories[]" value="'.$row_cat->id.'" />';
    $_html_categories	.= '<span class="checkmark"></span>';
    $_html_categories	.= '</label>';
	
}

if(isset($_POST['save'])){	
	if($_POST['save'] && $_POST['register'] == "save" ){
    $categories		        = (isset($_POST['categories'])) ? $_POST['categories'] : "";

    if( $categories == "")  $msg =  "<p class='err_p' style='color:#cb1d4d;'>" . $obj_lg->get('register-categories-3') ."</p>";
    else{
    
        $user_id    = 0;
        if(isset($_SESSION['userdata_web'])){
            $row        = $_SESSION['userdata_web'];
            $user_id    = $row->id;
        }

        $params = [
            "categories"     => json_encode($categories , true),
            "dateupdated"    => date("Y-m-d h:i:s"),
        ];

        $result = $obj_db->update('users' , array("id" => $user_id ) , $params); ;
        if($result == true){
            $msg = "<p class='err_p' style='color:#00b330; text-align:center;'>" . $obj_lg->get('register-data-9') ."</p>";
            header("Location: ".URL_HOST_WEB.$obj_lg->GETLANG()."/home");
            exit();
        }
    }
}
}

view::replace("[msg]", 	            $msg);
view::replace("[html_categories]", 	$_html_categories);
view::replace("[pagename]",         $pagename);
view::display();
?>
