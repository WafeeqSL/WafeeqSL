<?php
// Debug script to show what quiz data is being generated
session_start();
include_once 'includes/setting.php';
include_once 'includes/DB.php';
include_once 'includes/language.php';

try {
    $obj_db = DB::getInstance();
    $obj_lg = new language();

    echo "<h2>Quiz Debug Output</h2>";

    // Simulate the same logic as lesson-quiz.php
    echo "<h3>Testing lesson-quiz logic:</h3>";

    // Get a sample question with choices
    $res_ = $obj_db->query("SELECT * FROM questions WHERE is_active = 1 LIMIT 1");

    if($res_ && $res_->count() > 0) {
        $row_ = $res_->first();
        echo "<p><strong>Question:</strong> " . $row_->title_en . "</p>";

        // Get answer choices
        $res_answer = $obj_db->get('questions_choose', "*", array('question_id', "=", $row_->id));

        echo "<h4>Question Choices:</h4>";

        if($res_answer && $res_answer->count() > 0) {
            foreach($res_answer->results() as $answer_) {
                $ans_name = $answer_->name_en;

                echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 5px;'>";
                echo "<p><strong>Choice ID:</strong> " . $answer_->id . "</p>";
                echo "<p><strong>Text EN:</strong> '" . $answer_->name_en . "'</p>";
                echo "<p><strong>Text AR:</strong> '" . $answer_->name_ar . "'</p>";
                echo "<p><strong>Image:</strong> '" . $answer_->image . "'</p>";

                // Check if video column exists
                if(property_exists($answer_, 'video')) {
                    echo "<p><strong>Video:</strong> '" . $answer_->video . "'</p>";
                } else {
                    echo "<p style='color: red;'><strong>Video column does not exist!</strong></p>";
                }

                echo "<p><strong>Is Correct:</strong> " . $answer_->is_correct . "</p>";

                // Test the logic we implemented
                echo "<h5>Display Logic Result:</h5>";

                if(property_exists($answer_, 'video') && !empty($answer_->video)) {
                    echo "<p style='color: green;'>✅ Will show as VIDEO</p>";
                    echo "<p>Iframe: https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/{$answer_->video}/iframe</p>";
                } elseif(!empty($answer_->image)) {
                    echo "<p style='color: blue;'>🖼️ Will show as IMAGE</p>";
                } elseif($ans_name != "") {
                    echo "<p style='color: orange;'>📝 Will show as TEXT: " . $ans_name . "</p>";
                } else {
                    echo "<p style='color: red;'>❌ Will NOT display (no content)</p>";
                }
                echo "</div>";
            }
        } else {
            echo "<p>No choices found for this question.</p>";
        }
    } else {
        echo "<p>No questions found in database.</p>";
    }

    echo "<h3>Database Schema Check:</h3>";
    $result = $obj_db->query("DESCRIBE questions_choose");
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Default</th></tr>";
    if($result && $result->count() > 0) {
        foreach($result->results() as $row) {
            echo "<tr><td>{$row->Field}</td><td>{$row->Type}</td><td>{$row->Default}</td></tr>";
        }
    }
    echo "</table>";

} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>