<?php

// PAPALITAN PAG MAY LOGIN NA
session_start();
include 'studentConnection.php';
$studentID = $_SESSION['userID']; // Replace with session

$result = $conn->query("
    SELECT s.survey_id, s.title, s.submission_time
    FROM survey_given sg JOIN survey s ON sg.survey_id = s.survey_id
    WHERE NOT EXISTS (
        SELECT 1
        FROM question q
        LEFT JOIN student_answer sa ON q.question_id = sa.question_id AND sa.student_id = '$studentID'
        WHERE q.survey_id = s.survey_id
        GROUP BY q.survey_id
        HAVING COUNT(*) = (
            SELECT COUNT(*) FROM question WHERE survey_id = s.survey_id
        ) AND SUM(CASE WHEN sa.answer IS NOT NULL AND sa.answer != '' THEN 1 ELSE 0 END) = COUNT(*)
    ) AND sg.student_id = $studentID
");
?>

<!-- ETO YUNG NILALAGAY SA MAIN PAGKA PININDOT SA NAV BAR YUNG SURVEYS -->
 <!-- KINUKUHA ANG MGA SUVERYS NA AVAILABLE SA ACCOUNT  -->
<div id="availableSurveys">
    <?php while ($row = $result->fetch_assoc()):
        $surveyID = $row['survey_id'];
        $title = $row['title'];
        $deadline = $row['submission_time'];

        // Count total questions
        $qCountResult = $conn->query("SELECT COUNT(*) AS total FROM question WHERE survey_id = '$surveyID'");
        $qCount = $qCountResult->fetch_assoc()['total'];

        // Count answered questions
        $aCountResult = $conn->query("
            SELECT COUNT(*) AS answered
            FROM student_answer sa
            JOIN question q ON sa.question_id = q.question_id
            WHERE q.survey_id = '$surveyID' AND sa.student_id = '$studentID' AND sa.answer != ''
        ");
        $aCount = $aCountResult->fetch_assoc()['answered'];
    ?>

    <!-- GINAGAWANG BUTTONS ANG MGA SURVEYS -->
        <div class="surveys" data-url="surveyForm.php?id=<?php echo $surveyID; ?>">


            <button class="surveyButtons">
                <label><?php echo htmlspecialchars($title); ?></label><br>
                <progress value="<?php echo $aCount; ?>" max="<?php echo $qCount; ?>"></progress><br>
                <label class="deadline">DEADLINE: <?php echo htmlspecialchars($deadline); ?></label>
            </button>


            
        </div>
    <?php endwhile; ?>
</div>



