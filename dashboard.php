<?php
session_start();
include '../db.php'; // Make sure db.php connects to your database

// Check if user is logged in
if (!isset($_SESSION['jobseeker_id'])) {
    header("Location: login.php");
    exit();
}

$jobseeker_id = $_SESSION['jobseeker_id'];

$sql = "SELECT jobs.title, jobs.location, applications.applied_on 
        FROM applications 
        JOIN jobs ON applications.job_id = jobs.id 
        WHERE applications.jobseeker_id = $jobseeker_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Applications</title>
</head>
<body>
    <h2 style="color: green;">My Job Applications</h2>

    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
            echo "<div style='color: blue;'>";
            echo "<strong>" . htmlspecialchars($row['title']) . "</strong><br>";
            echo "Location: " . htmlspecialchars($row['location']) . "<br>";
            echo "Applied on: " . htmlspecialchars($row['applied_on']) . "<br>";
            echo "</div></div>";
        }
    } else {
        echo "<p style='color: red;'>You have not applied for any jobs yet.</p>";
    }

    $conn->close();
    ?>
</body>
</html>
