
<?php
include 'studentConnection.php';

$surveyID = $_POST['survey_id'];
$studentID = $_POST['student_id'];
$actionType = $_POST['action_type'] ?? 'submit'; // default to submit

$dateNow = date('Y-m-d H:i:s'); // Use full timestamp




// CHECHEK KUNG MERONG GANOONG KLASENG SURVEY
$check = $conn->query("SELECT * FROM survey_given WHERE survey_id = '$surveyID' AND student_id = '$studentID'");
// kapag walang laman, insert 
if ($check->num_rows === 0) {
    $surveyGivenID = uniqid();
    $conn->query("INSERT INTO survey_given (survey_given_id, submission_date, survey_id, student_id, last_update)
                  VALUES ('$surveyGivenID', NULL, '$surveyID', '$studentID', '$dateNow')");
           
} else {
      //   kapag button ng submit pinindot, submission date mababagoes,    
    if ($actionType === 'submit') {
        $conn->query("UPDATE survey_given SET submission_date = '$dateNow' WHERE survey_id = '$surveyID' AND student_id = '$studentID'");
     // kapag yung x pinindot mag uupdate yung last update, para syang auto save
    } else {
        $conn->query("UPDATE survey_given SET last_update = '$dateNow' WHERE survey_id = '$surveyID' AND student_id = '$studentID'");
    }
}

// Save answers
//
foreach ($_POST as $key => $value) {
    if (in_array($key, ['survey_id', 'student_id', 'action_type'])) continue;

    if (preg_match('/^q_(.+)$/', $key, $matches)) {
        $questionID = $matches[1];

        // Remove old answers
        // 
        $conn->query("DELETE FROM student_answer WHERE question_id = '$questionID' AND student_id = '$studentID'");

        if (is_array($value)) {
            foreach ($value as $ans) {
                $answerText = $conn->real_escape_string(trim($ans));
                $answerID = uniqid();
                $conn->query("INSERT INTO student_answer (answer_id, answer, question_id, student_id)
                              VALUES ('$answerID', '$answerText', '$questionID', '$studentID')");
            }
        } else {
            $answerText = $conn->real_escape_string(trim($value));
            $answerID = uniqid();
            $conn->query("INSERT INTO student_answer (answer_id, answer, question_id, student_id)
                          VALUES ('$answerID', '$answerText', '$questionID', '$studentID')");
        }
    }
}

echo ($actionType === 'submit') ? "Survey submitted successfully!" : "Progress saved.";
?>