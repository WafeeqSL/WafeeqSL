<?php
// Simple test to output exactly what the quiz would show

// Simulate what happens in the quiz
$mock_answer = (object)[
    'id' => 1,
    'name_en' => 'Sample text answer',
    'name_ar' => 'إجابة نصية عينة',
    'image' => '',
    'video' => 'abc123video',  // Simulate video data
    'is_correct' => 1
];

echo "<h2>Testing Quiz Choice Logic</h2>";

$ans_name = $mock_answer->name_en;
$html_ = '<ul class="chooses-images answers">';

echo "<p><strong>Input data:</strong></p>";
echo "<ul>";
echo "<li>name_en: '" . $mock_answer->name_en . "'</li>";
echo "<li>video: '" . $mock_answer->video . "'</li>";
echo "<li>image: '" . $mock_answer->image . "'</li>";
echo "</ul>";

echo "<p><strong>Logic test:</strong></p>";

// Use the EXACT same logic as in our fixed files
if(!empty($mock_answer->video)) {
    echo "<p style='color: green;'>✅ Video condition matches - will show video</p>";

    // Video answer (priority #1)
    $html_ .= '<li data-is-correct="'.$mock_answer->is_correct.'" onclick="checkAnswer(\'test\', '.$mock_answer->is_correct.', 1, '.$mock_answer->id.');">';
    $html_ .= '<span class="video-choice">';
    $html_ .= '<iframe src="https://customer-jmbvcz4fd4ept1s6.cloudflarestream.com/'.$mock_answer->video.'/iframe" ';
    $html_ .= 'style="border: none; width: 200px; height: 120px;" ';
    $html_ .= 'allow="accelerometer; gyroscope; encrypted-media; picture-in-picture;" ';
    $html_ .= 'allowfullscreen="true"></iframe>';
    $html_ .= '</span></li>';
} elseif(!empty($mock_answer->image)) {
    echo "<p style='color: blue;'>🖼️ Image condition matches</p>";

    // Image answer (priority #2)
    $html_ .= '<li data-is-correct="'.$mock_answer->is_correct.'" onclick="checkAnswer(\'test\', '.$mock_answer->is_correct.', 1, '.$mock_answer->id.');">';
    $html_ .= '<span><img src="/'.$mock_answer->image.'" /></span></li>';
} elseif($ans_name != "") {
    echo "<p style='color: orange;'>📝 Text condition matches</p>";

    // Text answer (priority #3 - fallback)
    $html_ .= '<li data-is-correct="'.$mock_answer->is_correct.'" onclick="checkAnswer(\'test\', '.$mock_answer->is_correct.', 1, '.$mock_answer->id.');">';
    $html_ .= '<span><i class="text">'.$ans_name.'</i></span></li>';
}

$html_ .= '</ul>';

echo "<p><strong>Generated HTML:</strong></p>";
echo "<pre>" . htmlspecialchars($html_) . "</pre>";

echo "<p><strong>Rendered output:</strong></p>";
echo $html_;

echo "<hr>";
echo "<p><strong>Troubleshooting steps:</strong></p>";
echo "<ol>";
echo "<li>Check if video column exists in questions_choose table</li>";
echo "<li>Check if any question choices actually have video data</li>";
echo "<li>Check if you're looking at the right quiz page (lesson-quiz vs quizzes)</li>";
echo "<li>Clear any browser cache</li>";
echo "<li>Check browser console for JavaScript errors</li>";
echo "</ol>";
?>