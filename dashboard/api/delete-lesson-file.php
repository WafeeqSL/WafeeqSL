<?php
require_once("../../includes/setting.php");
spl_autoload_register(function($class) {
    require_once ( '../../includes/' . $class . '.php' );
});

$obj_db = DB::getInstance();

$print_data = "";
$print_message = "error";

// Check if request is valid
if(isset($_POST["token"]) && $_POST["token"] == "REEMSHWKY"){
    $lesson_id = isset($_POST["lesson_id"]) ? strip_tags($_POST["lesson_id"]) : "";
    $file_path = isset($_POST["file_path"]) ? strip_tags($_POST["file_path"]) : "";

    if($lesson_id && $file_path) {
        // Get current lesson files from database
        $lesson = $obj_db->get('lessons', "*", array('id', "=", $lesson_id));
        if($lesson->count() > 0) {
            $lesson_data = $lesson->first();
            $current_files = json_decode($lesson_data->files, true);

            if(is_array($current_files)) {
                // Remove the file from array
                $updated_files = array_filter($current_files, function($file) use ($file_path) {
                    return $file !== $file_path;
                });

                // Update database with new file list
                $new_files_json = count($updated_files) > 0 ? json_encode(array_values($updated_files)) : "";
                $result = $obj_db->update('lessons', array("id" => $lesson_id), array("files" => $new_files_json));

                if($result) {
                    // Delete physical file
                    $physical_path = "../../" . $file_path;
                    if(file_exists($physical_path)) {
                        if(unlink($physical_path)) {
                            $print_message = "success";
                            $print_data = "File deleted successfully";
                        } else {
                            $print_message = "warning";
                            $print_data = "Database updated but could not delete physical file";
                        }
                    } else {
                        $print_message = "success";
                        $print_data = "File removed from database (physical file was already missing)";
                    }
                } else {
                    $print_message = "error";
                    $print_data = "Failed to update database";
                }
            } else {
                $print_message = "error";
                $print_data = "Invalid file list format";
            }
        } else {
            $print_message = "error";
            $print_data = "Lesson not found";
        }
    } else {
        $print_message = "error";
        $print_data = "Missing required parameters";
    }
} else {
    $print_message = "error";
    $print_data = "Invalid token";
}

$array_print = [
    "data" => $print_data,
    "message" => $print_message,
];

echo json_encode($array_print, JSON_UNESCAPED_UNICODE);
?>