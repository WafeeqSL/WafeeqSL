<?php
// Debug lesson 7 specifically to see what's happening
include_once 'includes/setting.php';
include_once 'includes/DB.php';

$obj_db = DB::getInstance();

echo "<h1>Lesson 7 Quiz Debug</h1>";
echo "<p>Generated at: " . date('Y-m-d H:i:s') . "</p>";
echo "<hr>";

$lesson_id = 7;

echo "<h2>Testing the EXACT same query as lesson-quiz.php:</h2>";

// This is the exact same query from lesson-quiz.php line 37
$res_ = $obj_db->query("SELECT * FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson_id));
$quizzes_count = $res_->count();

echo "<p><strong>Query:</strong> SELECT * FROM questions WHERE lesson_id = $lesson_id AND is_active = 1</p>";
echo "<p><strong>Count:</strong> $quizzes_count</p>";

if($quizzes_count > 0) {
    echo "<h3>Questions returned by lesson-quiz.php logic:</h3>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Title AR</th><th>Title EN</th><th>is_active</th><th>lesson_id</th></tr>";

    foreach($res_->results() as $row_) {
        echo "<tr>";
        echo "<td>{$row_->id}</td>";
        echo "<td>{$row_->title_ar}</td>";
        echo "<td>{$row_->title_en}</td>";
        echo "<td>{$row_->is_active}</td>";
        echo "<td>{$row_->lesson_id}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>No active questions found!</p>";
}

echo "<h2>All questions for lesson 7 (for comparison):</h2>";
$all_questions = $obj_db->get('questions', "*", array('lesson_id', "=", $lesson_id));
echo "<p><strong>Total questions:</strong> " . $all_questions->count() . "</p>";

if($all_questions->count() > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Title AR</th><th>Title EN</th><th>is_active</th><th>Status</th></tr>";

    foreach($all_questions->results() as $q) {
        $status = ($q->is_active == "1") ? "ACTIVE" : "INACTIVE";
        $style = ($q->is_active == "1") ? "background: #d4edda;" : "background: #f8d7da;";
        echo "<tr style='$style'>";
        echo "<td>{$q->id}</td>";
        echo "<td>{$q->title_ar}</td>";
        echo "<td>{$q->title_en}</td>";
        echo "<td>{$q->is_active}</td>";
        echo "<td><strong>$status</strong></td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<h2>Check Database Value Types:</h2>";
$check_query = $obj_db->query("SELECT id, title_ar, is_active, TYPEOF(is_active) as type FROM questions WHERE lesson_id = ?", array($lesson_id));
if($check_query && $check_query->count() > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Title</th><th>is_active Value</th><th>Data Type</th></tr>";
    foreach($check_query->results() as $row) {
        echo "<tr>";
        echo "<td>{$row->id}</td>";
        echo "<td>{$row->title_ar}</td>";
        echo "<td>'{$row->is_active}'</td>";
        echo "<td>" . (isset($row->type) ? $row->type : gettype($row->is_active)) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<h2>Test Different Filter Variations:</h2>";

// Test with string comparison
$test1 = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE lesson_id = ? AND is_active = '1'", array($lesson_id));
echo "<p>With string '1': " . ($test1 ? $test1->first()->total : 0) . " questions</p>";

// Test with integer comparison
$test2 = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE lesson_id = ? AND is_active = 1", array($lesson_id));
echo "<p>With integer 1: " . ($test2 ? $test2->first()->total : 0) . " questions</p>";

// Test with explicit casting
$test3 = $obj_db->query("SELECT COUNT(*) as total FROM questions WHERE lesson_id = ? AND CAST(is_active AS INTEGER) = 1", array($lesson_id));
echo "<p>With CAST to INTEGER: " . ($test3 ? $test3->first()->total : 0) . " questions</p>";

echo "<h2>Browser Testing:</h2>";
echo "<p><strong>Current lesson URL:</strong> <a href='/ar/lesson-quiz/7' target='_blank'>/ar/lesson-quiz/7</a></p>";
echo "<p>Open this in a new incognito window to test if caching is the issue.</p>";

echo "<script>";
echo "console.log('Lesson 7 Debug - Check this data against what appears in the actual quiz');";
echo "</script>";
?>