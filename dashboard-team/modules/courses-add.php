<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to prevent header issues
ob_start();

$msg = "";
$name_en = "";
$name_ar = "";
$img_err = "";
$includes_ar = "";
$includes_en = "";
$condition_en = "";
$condition_ar = "";
$max_num_student = "";
$params = explode("/", $_GET["url"]);

$team_id = $obj_user->id;

if(isset($_POST['save'])){
    if($_POST['save'] && $_POST['saverequest'] == "save"){

        // Process all form fields
        $name_en = strip_tags($_POST['name_en']);
        $name_ar = strip_tags($_POST['name_ar']);
        $desc_en = strip_tags($_POST['desc_en']);
        $desc_ar = strip_tags($_POST['desc_ar']);
        $price = strip_tags($_POST['price']);
        $team_id = $obj_user->id;
        $category_id = strip_tags($_POST['categories']);
        $keywords = strip_tags($_POST['keywords']);
        $status = strip_tags($_POST['status']);
        $date_start = strip_tags($_POST['date_start']);
        $date_end = strip_tags($_POST['date_end']);
        $condition_en = isset($_POST['condition_en']) ? strip_tags($_POST['condition_en']) : "";
        $condition_ar = isset($_POST['condition_ar']) ? strip_tags($_POST['condition_ar']) : "";
        $includes_en = isset($_POST['includes_en']) ? strip_tags($_POST['includes_en']) : "";
        $includes_ar = isset($_POST['includes_ar']) ? strip_tags($_POST['includes_ar']) : "";
        $short_en = isset($_POST['short_en']) && !empty($_POST['short_en']) ? strip_tags($_POST['short_en']) : "";
        $short_ar = isset($_POST['short_ar']) && !empty($_POST['short_ar']) ? strip_tags($_POST['short_ar']) : "";
        $language_course = isset($_POST['language_course']) ? strip_tags($_POST['language_course']) : "0";
        $level_course = isset($_POST['level_course']) ? strip_tags($_POST['level_course']) : "0";
        $max_num_student = isset($_POST['max_num_student']) ? strip_tags($_POST['max_num_student']) : "0";
        $duration = isset($_POST['duration']) ? strip_tags($_POST['duration']) : "";
        $video = isset($_POST['url']) ? strip_tags($_POST['url']) : "";
        $status = (isset($_POST['status'])) ? strip_tags($_POST['status']) : "finished";

        // Handle image uploads for Arabic
        $arr_imgcourse = [];
        if(!empty($_FILES['image']['tmp_name'])){
            $uploaddir = '../uploads/courses/';
            foreach($_FILES['image']['name'] as $key => $val){
                if($_FILES['image']['tmp_name'][$key] != ''){
                    $fileimage = basename($_FILES['image']['name'][$key]);
                    $uploadfile = $uploaddir . $fileimage;
                    if(move_uploaded_file($_FILES['image']['tmp_name'][$key], $uploadfile)){
                        $arr_imgcourse[] = "uploads/courses/".$fileimage;
                    }
                }
            }
        }

        // Handle image uploads for English
        $arr_imgcourse_en = [];
        if(!empty($_FILES['images_en']['tmp_name'])){
            $uploaddir = '../uploads/courses/';
            foreach($_FILES['images_en']['name'] as $key => $val){
                if($_FILES['images_en']['tmp_name'][$key] != ''){
                    $fileimage = basename($_FILES['images_en']['name'][$key]);
                    $uploadfile = $uploaddir . $fileimage;
                    if(move_uploaded_file($_FILES['images_en']['tmp_name'][$key], $uploadfile)){
                        $arr_imgcourse_en[] = "uploads/courses/".$fileimage;
                    }
                }
            }
        }

        // Prepare database parameters with proper type handling
        $params = [
            "name_en" => $name_en,
            "name_ar" => $name_ar,
            "desc_en" => $desc_en,
            "desc_ar" => $desc_ar,
            "condition_en" => $condition_en,
            "condition_ar" => $condition_ar,
            "includes_en" => $includes_en,
            "includes_ar" => $includes_ar,
            "short_ar" => $short_ar,
            "short_en" => $short_en,
            "date_start" => $date_start,
            "date_end" => $date_end,
            "keywords" => $keywords,
            "max_num_student" => $max_num_student !== "" ? (int)$max_num_student : 0,
            "price" => $price,
            "duration" => $duration,
            "category_id" => $category_id,
            "team_id" => $team_id,
            "video_intro" => $video,
            "language" => $language_course !== "" ? (int)$language_course : 0,
            "level" => $level_course !== "" ? (int)$level_course : 0,
            "status" => $status,
            "images" => json_encode($arr_imgcourse),
            "images_en" => json_encode($arr_imgcourse_en),
        ];

        try {
            $result = $obj_db->insert('courses', $params);
            $msg = ($result == true) ? '<label class="alert alert-success">' . $obj_lg->get('courses-add-18') ."</label>" : '<label class="alert alert-danger">' . $obj_lg->get('courses-add-19') ."</label>";

            if($result == true) {
                // Determine the language dynamically
                $lang = $obj_lg->GETLANG();

                // Construct the redirect URL
                $redirect_url = "https://wafeeq.com/dashboard-team/{$lang}/courses";

                // Redirect to the constructed URL
                header("Location: $redirect_url");
                exit;
            }
        } catch (Exception $e) {
            $msg = '<label class="alert alert-danger">Database error: ' . $e->getMessage() . '</label>';
        }
    }
}

$html_categories 	 = "";
$res_teams = $obj_db->get('categories',"*",array('id',">",0));
foreach( $res_teams->results() as $line){
	if($line->is_active == "1"){
		$name	  =  ($obj_lg->GETLANG() == "en") ? $line->name_en : $line->name_ar;
  		$html_categories .= "<option value='".$line->id."' > $name </option>";
	}
}
$html_language = '';
$arr_language  = ($obj_lg->GETLANG() == "en") ? $Setting["list_language"]["en"] :  $Setting["list_language"]["ar"];
$j= 0;
foreach( $arr_language as $row){
	$name	  	 =  $row;
  	$html_language .= "<option value='".$j."' > $name </option>";
	$j++;
}

$html_level_course = '';
$arr_level  = ($obj_lg->GETLANG() == "en") ? $Setting["list_level"]["en"] :  $Setting["list_level"]["ar"];
$j= 0;
foreach( $arr_level as $row){
	$name	  	 =  $row;
  	$html_level_course .= "<option value='".$j."' > $name </option>";
	$j++;
}
// Initialize view system after all processing is complete
view::readfile($pagename);
view::replace("[language]", $obj_lg->GETLANG());
view::replacepage($pagename, $obj_lg, 50);

view::replace("[name_en]", $name_en);
view::replace("[name_ar]", $name_ar);
view::replace("[html_categories]", $html_categories);
view::replace("[includes_ar]", $includes_ar);
view::replace("[includes_en]", $includes_en);
view::replace("[condition_en]", $condition_en);
view::replace("[condition_ar]", $condition_ar);
view::replace("[html_language]", $html_language);
view::replace("[html_level_course]", $html_level_course);
view::replace("[max_num_student]", $max_num_student);
view::replace("[msg]", $msg);
view::replace("[img_err]", $img_err);
view::replace("[pagename]", $pagename);

// Clean output buffer before display
ob_end_clean();
view::display();

?>
