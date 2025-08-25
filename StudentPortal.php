<?php
// Include your database connection file
session_start();
include 'studentConnection.php';

$currentUserId = $_SESSION['userID'];

// Prepare and execute query safely
$sql = "SELECT a.fname, a.lname, s.sectionName as section FROM account a JOIN sections s ON s.sectionID = a.sectionID WHERE userID = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $currentUserId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Fetch user data
$user = mysqli_fetch_assoc($result);

// Close statement
mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Student Portal</title>
    <link rel="stylesheet" href="portal.css" />
    <script src="https://code.jquery.com/jquery-3.7.1.js"
        integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
    <script src="portal.js"></script>
</head>

<body>
    <!-- title banner -->
    <h1>Acuvera Modern Colleges</h1>

      <!-- navigation bar -->

    <div id="navbar">

       <!-- logo container -->
        <h2 style="display: flex; align-items: center;">
            <img src="images/494575706_3171188646371904_2369715538801551550_n.png" alt="Logo"
                style="height: 30px; margin-right: 10px;" />
            A.M.C 
        </h2>


                  <!-- profile container -->
        <div id="profile">
            <?php if ($user): ?>
                <p><strong>Name:</strong> <?= htmlspecialchars($user['fname'] . ' ' . $user['lname']) ?></p>
                <p><strong>Section:</strong> <?= htmlspecialchars($user['section'] ?? 'N/A') ?></p>
            <?php else: ?>
                <p>User not found.</p>
            <?php endif; ?>
        </div>

          <!-- div ng links ng navigation -->
        <div id="links">
            <div class="navbar-links">
                <div id="dashboard"><span>Surveys</span></div>
                <div id="accounts"><span>History</span></div>
                <div id="logout"><span>Log out</span></div>
            </div>
        </div>
    </div>

    <div id="main">
        <!-- etooooo dito lalagay yung main -->
    </div>
</body>

</html>
