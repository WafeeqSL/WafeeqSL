<?php
// Test certificate PDF with actual data
require_once("init.php");
require_once __DIR__ . '/mpdf/vendor/autoload.php';
require_once __DIR__ . '/php-qrcode/vendor/autoload.php';

use chillerlan\QRCode\{QRCode, QROptions};

// Check session
if(!isset($_SESSION['userdata_web'])){
    die("Not logged in");
}

$db = DB::getInstance();
$user_info = $_SESSION['userdata_web'];
$certificate_code = "itzwienjuja88g6ge1f763ic";
$lang_user = 'ar';

echo "<h2>Certificate PDF Debug</h2>";

// Get certificate
$cert_query = $db->get('user_certification',"*",array('certification_code',"=",$certificate_code));
if(!$cert_query || $cert_query->count() == 0) {
    die("Certificate not found");
}

$cert = $cert_query->first();
echo "<p>Certificate found: ID " . $cert->id . "</p>";

// Get course
$course_query = $db->get('courses',"*",array('id',"=",$cert->course_id));
if($course_query && $course_query->count() > 0) {
    $course = $course_query->first();
    $course_name = $lang_user == 'ar' ? $course->name_ar : $course->name_en;
    echo "<p>Course found: " . $course_name . "</p>";
} else {
    $course_name = "Course #" . $cert->course_id;
    echo "<p>Course not found, using default name</p>";
}

// User name
$user_name = $user_info->name;
if(isset($user_info->lastname) && !empty($user_info->lastname)) {
    $user_name .= ' ' . $user_info->lastname;
}
echo "<p>User: " . $user_name . "</p>";

// Date
$course_date = date('d/m/Y', strtotime($cert->datecreated));
echo "<p>Date: " . $course_date . "</p>";

// Try to generate PDF
echo "<hr>";
echo "<h3>Attempting PDF generation...</h3>";

try {
    // Simple QR options
    $options = new QROptions([
        'version'      => 3,
        'outputType'   => QRCode::OUTPUT_IMAGE_PNG,
        'scale'        => 5,
    ]);
    
    $data = 'https://wafeeq.com/'.$lang_user.'/v/'.$certificate_code;
    $qrcode = new QRCode($options);
    $qrSrc = $qrcode->render($data);
    echo "<p>QR Code generated successfully</p>";
    
    // Create PDF
    $mpdf = new \Mpdf\Mpdf([
        'format' => 'A4',
        'mode' => 'utf-8',
        'orientation' => 'L'
    ]);
    echo "<p>mPDF initialized successfully</p>";
    
    // Check if background image exists
    $bg_image_path = 'img/certification/images/wafeeq_certification_'.$lang_user.'.png';
    if(file_exists($bg_image_path)) {
        echo "<p>Background image found: " . $bg_image_path . "</p>";
    } else {
        echo "<p style='color:red;'>Background image NOT found: " . $bg_image_path . "</p>";
    }
    
    // Simple HTML without background first
    $html = '
    <h1 style="text-align:center; color:#662d91;">شهادة إتمام الدورة</h1>
    <h2 style="text-align:center;">نشهد بأن</h2>
    <h2 style="text-align:center; color:#662d91;">' . htmlspecialchars($user_name) . '</h2>
    <p style="text-align:center;">قد أتم بنجاح دورة</p>
    <h3 style="text-align:center; color:#f57c00;">' . htmlspecialchars($course_name) . '</h3>
    <p style="text-align:center;">التاريخ: ' . htmlspecialchars($course_date) . '</p>
    <p style="text-align:center;"><img src="' . $qrSrc . '" width="100" height="100" /></p>
    ';
    
    $mpdf->WriteHTML($html);
    echo "<p>HTML written to PDF</p>";
    
    // Output PDF
    $mpdf->Output('certificate.pdf', 'I');
    
} catch (Exception $e) {
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>