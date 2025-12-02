<?php
// Simple PDF test
require_once("init.php");
require_once __DIR__ . '/mpdf/vendor/autoload.php';

try {
    $mpdf = new \Mpdf\Mpdf([
        'format' => 'A4',
        'mode' => 'utf-8',
        'orientation' => 'L'
    ]);

    $html = '
    <h1>Test Certificate</h1>
    <p>This is a test PDF to verify mPDF is working correctly.</p>
    <p>User: Ahmed</p>
    <p>Course: Photoshop Basic Course</p>
    <p>Date: ' . date('Y-m-d') . '</p>
    <p>Certificate Code: itzwienjuja88g6ge1f763ic</p>
    ';

    $mpdf->WriteHTML($html);
    $mpdf->Output('test.pdf', 'I');
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>