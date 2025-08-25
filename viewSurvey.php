<?php
// viewSurvey.php
session_start();
include 'studentConnection.php';

$surveyID = $_GET['id'] ?? null;
$studentID = $_SESSION['userID']; // Replace with session or auth user in production

if (!$surveyID) {
    echo "<p class='error-message'>Survey ID is missing.</p>";
    exit;
}

$surveyResult = $conn->query("SELECT title FROM survey WHERE survey_id = '$surveyID'");
if (!$surveyResult || $surveyResult->num_rows === 0) {
    echo "<p class='error-message'>Survey not found.</p>";
    exit;
}
$survey = $surveyResult->fetch_assoc();

$questionsResult = $conn->query("SELECT * FROM question WHERE survey_id = '$surveyID'");

// Collect all answers per question as arrays for checkbox support
$answers = [];
$ansQuery = $conn->query("SELECT * FROM student_answer WHERE student_id = '$studentID'");
while ($a = $ansQuery->fetch_assoc()) {
    $qid = $a['question_id'];
    $answers[$qid][] = $a['answer']; // Store as array of answers per question
}
?>


<!-- ----------------------------------------------------------------------------- -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($survey['title']); ?> - Your Answers</title>
    <link rel="stylesheet" href="portal.css" />
</head>
<body>
<!-- LAGAYAN NG MISMONG SURVEY, NILALAGAY SA MAIN, KAPAREHAS NG SURVEY FORM, PERO DISABLED LANG -->
<div id="surveyContainer">
    <h2 class="survey-title"><?php echo htmlspecialchars($survey['title']); ?> - Your Answers</h2>
    
    <div class="response-container">
        <?php while ($question = $questionsResult->fetch_assoc()): ?>
            <div class="question-block">
                <p class="question-text"><?php echo htmlspecialchars($question['question_text']); ?></p>
                <?php
                $qid = $question['question_id'];
                $savedAnswers = $answers[$qid] ?? [];

                $options = $conn->query("SELECT * FROM question_option WHERE question_id = '$qid'");

                if ($options->num_rows > 0):
                    while ($opt = $options->fetch_assoc()):
                        $checked = in_array($opt['option_text'], $savedAnswers) ? 'checked' : '';
                        ?>
                        <label class="option-label view-mode">
                            <input type="checkbox" disabled <?php echo $checked; ?>>
                            <span><?php echo htmlspecialchars($opt['option_text']); ?></span>
                        </label>
                        <?php
                    endwhile;
                else:
                    $displayText = !empty($savedAnswers) ? htmlspecialchars($savedAnswers[0]) : 'No answer';
                    echo "<input type='text' class='text-input view-input' value='$displayText' disabled>";
                endif;
                ?>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>
