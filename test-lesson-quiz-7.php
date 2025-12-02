<?php
// Direct test for lesson quiz 7 with video support
session_start();
include_once 'includes/setting.php';
include_once 'includes/DB.php';
include_once 'includes/language.php';
include_once 'includes/view.php';

$obj_db = DB::getInstance();
$obj_lg = new language();

// Simulate the exact environment of lesson-quiz.php
$pagename = "lesson-quiz";
$_GET["url"] = "ar/lesson-quiz/7"; // Simulate the URL

// Include the fixed lesson quiz logic
include 'modules/lesson-quiz-fixed.php';
?>