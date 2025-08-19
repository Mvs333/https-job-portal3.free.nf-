<?php
session_start();
$timeout_duration = 900;

if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: ../login.php?session_expired=1");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'jobseeker') {
    header("Location: ../login.php");
    exit;
}

include("../config.php");
$jobseeker_id = $_SESSION['userid'];

$sql = "SELECT jobs.* FROM jobs
        INNER JOIN applications ON jobs.id = applications.job_id
        WHERE applications.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $jobseeker_id);
$stmt->execute();
$jobs = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Applied Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1573164574237-03fbc1fca20d') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .container-box {
            background: rgba(255, 255, 255, 0.96);
            padding: 30px;
            border-radius: 12px;
            max-width: 900px;
            margin: 50px auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        .job-card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fff;
        }
        .job-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container container-box">
    <h2 class="text-center mb-4 text-dark">My Applied Jobs</h2>

    <?php
    if ($jobs->num_rows > 0) {
        while ($job = $jobs->fetch_assoc()) {
            ?>
            <div class="job-card">
                <div class="job-title"><?= htmlspecialchars($job['title']); ?></div>
                <p class="text-muted mb-1">Location: <?= htmlspecialchars($job['location']); ?></p>
                <p class="text-muted mb-2">Salary: <?= htmlspecialchars($job['salary_range']); ?></p>
                <span class='badge bg-success'>✔ Already Applied</span>
            </div>
            <?php
        }
    } else {
        echo "<div class='alert alert-warning text-center'>You haven't applied to any jobs yet.</div>";
    }
    ?>
</div>

</body>
</html>
