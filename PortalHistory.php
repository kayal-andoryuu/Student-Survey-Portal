<?php

session_start();
include 'studentConnection.php';
$studentID = $_SESSION['userID']; // Replace with session value when available

$result = $conn->query("SELECT s.title, s.survey_id FROM survey_given sg JOIN survey s ON sg.survey_id = s.survey_id 
                                JOIN account a ON sg.student_id = a.userID WHERE sg.student_id = $studentID");
?>

<div id="availableHistory">
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse: collapse;">
        <thead>
            <tr>

            <!-- ETU YUNG STRUCTIONG NUNG TABLE -->
                <th>Survey Name</th>
                <th>Answered</th>
                <th>Total Questions</th>
                <th>Progress</th>
            </tr>
        </thead>
        <tbody>

            <?php
            while ($row = $result->fetch_assoc()) {
                $surveyID = $row['survey_id'];
                $title = htmlspecialchars($row['title']);
                
               // BINIBILANG YUNG KUNG ILANG YUNG QUESTIONS
                $totalQ = $conn->query("SELECT COUNT(*) AS total FROM question WHERE survey_id = '$surveyID'")
                            ->fetch_assoc()['total'];
                // SINESELECT LAHAT NG MAY SAGOT NAA
                $answeredQ = $conn->query("SELECT COUNT(DISTINCT sa.question_id) AS answered
                    FROM student_answer sa
                    JOIN question q ON sa.question_id = q.question_id
                    WHERE q.survey_id = '$surveyID' AND sa.student_id = '$studentID' AND sa.answer != ''")
                    ->fetch_assoc()['answered'];

                // Prevent division by zero
                $progressPercent = ($totalQ > 0) ? round(($answeredQ / $totalQ) * 100) : 0;



                // NILALAGAY NA MISMO SA TABLE YUNG MGA VALUES NA NAKUHAAA
                // NANDITO NA DIN YUNG PROGRESS BAR
                echo "<tr class='surveyRow' data-id='$surveyID' style='cursor:pointer;'>
                        <td>$title</td>
                        <td>$answeredQ</td>
                        <td>$totalQ</td>
                        <td>
                        
                            <progress value='$answeredQ' max='$totalQ' style='width: 100%;'></progress>
                            <span> $progressPercent%</span>
                        </td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Make sure jQuery is loaded -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>


