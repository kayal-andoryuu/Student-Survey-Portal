
<?php
// surveyForm.php

// pangget kung anong survey, and sa student id based sa login info
session_start();
include 'studentConnection.php';

$surveyID = $_GET['id'] ?? null;
$studentID = $_SESSION['userID']; // Use session ID in production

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
?>


<!-- ------------------------------------------------------------------------ -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Survey: <?php echo htmlspecialchars($survey['title']); ?></title>
    <link rel="stylesheet" href="portal.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<!-- 
eto yung div ng survey, pinaka backbone nya,  -->
<div id="surveyContainer">
    <h2 class="survey-title">
        <?php echo htmlspecialchars($survey['title']); ?>
        <button id="closeSurvey" title="Close Survey">&times;</button>
    </h2>


   <!-- pinaka form ng survey -->
    <form id="studentSurveyForm" class="survey-form">
        <input type="hidden" name="survey_id" value="<?php echo $surveyID; ?>">
        <input type="hidden" name="student_id" value="<?php echo $studentID; ?>">
        <input type="hidden" name="action_type" id="actionType" value="submit">



        <?php while ($question = $questionsResult->fetch_assoc()): ?>
            <!-- mga text field na survey -->
            <div class="question-block">
                <!-- pinaka text ng questions -->
                <p class="question-text"><?php echo htmlspecialchars($question['question_text']); ?></p>
                <?php
                // kinukuha ng options ng specific question
                $qid = $question['question_id'];
                $optionsResult = $conn->query("SELECT * FROM question_option WHERE question_id = '$qid'");
                $ansResult = $conn->query("SELECT GROUP_CONCAT(answer) as answer FROM student_answer WHERE question_id = '$qid' AND student_id = '$studentID'");
                $saved = $ansResult && $ansResult->num_rows > 0 ? $ansResult->fetch_assoc()['answer'] : '';
                $savedArray = explode(',', $saved);
                ?>
                    <!-- pag construc ng radio at checkbox type questions -->
                <?php if ($optionsResult->num_rows > 0): ?>
                    <?php $isMultiple = $question['question_type'] === 'checkbox'; ?>
                    <div class="options-container">
                    <?php while ($opt = $optionsResult->fetch_assoc()): ?>
                        <label class="option-label">
                            <input type="<?php echo $isMultiple ? 'checkbox' : 'radio'; ?>"
                                   name="q_<?php echo $qid; ?><?php echo $isMultiple ? '[]' : ''; ?>"
                                   value="<?php echo htmlspecialchars($opt['option_text']); ?>"
                                   <?php echo in_array($opt['option_text'], $savedArray) ? 'checked' : ''; ?>>
                            <span><?php echo htmlspecialchars($opt['option_text']); ?></span>
                        </label>
                    <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <input type="text" name="q_<?php echo $qid; ?>" value="<?php echo htmlspecialchars($saved); ?>" class="text-input" required>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>

        <button type="submit" id="submitSurvey" class="submit-button">Submit</button>
    </form>
</div>

<script>


// fucntion para matingan kung nasagutan lahat, di necessarily kumpleto but merong sagot
function validateSurveyForm() {
    let allAnswered = true;

    $('.question-block').each(function () {
        const inputs = $(this).find('input');
        const type = inputs.first().attr('type');
        let answered = false;

        if (type === 'text') {
            answered = inputs.first().val().trim() !== '';
        } else if (type === 'radio') {
            answered = inputs.is(':checked');
        } else if (type === 'checkbox') {
            answered = inputs.filter(':checked').length > 0;
        }

        if (!answered) {
            allAnswered = false;
            return false; // Break loop
        }
    });

    return allAnswered;
}


// pang check kung may sagot, pag ppinindot yung submit, submit hindi gagana hanggat di complete
$('#studentSurveyForm').on('submit', function (e) {
    e.preventDefault();
    $('#actionType').val('submit');

    if (!validateSurveyForm()) {
        alert('Please answer all questions before submitting.');
        return;
    }


    $.post('submit_answers.php', $(this).serialize(), function (response) {
        alert(response);
        $('#main').html('<p>Thank you for submitting the survey!</p>');
    });
});


// pang close auto save, pag pinindot x
$('#closeSurvey').on('click', function () {
    $('#actionType').val('exit');
    $.post('submit_answers.php', $('#studentSurveyForm').serialize(), function () {
        $('#main').html('<p>You exited the survey. Progress saved.</p>');
    });
});
</script>

</body>
</html>