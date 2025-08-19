<?php
session_start();
$timeout_duration = 900; // 15 minutes = 900 seconds

// Session timeout handling
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header("Location: ../login.php?session_expired=1");
    exit();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Check if user is logged in and is a job seeker
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'jobseeker') {
    header("Location: ../login.php");
    exit;
}

include("../config.php");

$jobseeker_id = $_SESSION['userid'];
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// Fetch jobs
if (!empty($search)) {
    $jobs = $conn->query("SELECT * FROM jobs WHERE title LIKE '%$search%' OR location LIKE '%$search%'");
} else {
    $jobs = $conn->query("SELECT * FROM jobs");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1542744173-8e7e53415bb0') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .job-container {
            background: rgba(255, 255, 255, 0.95);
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
        .search-box {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .search-box input {
            width: 350px;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<div class="container job-container">
    <h2 class="text-center text-dark mb-4">Available Jobs</h2>

    <!-- Search Form -->
    <form method="GET" class="search-box">
        <input type="text" name="search" class="form-control" placeholder="Search by job title or location" value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Jobs List -->
    <?php
    if ($jobs && $jobs->num_rows > 0) {
        while ($job = $jobs->fetch_assoc()) {
            $job_id = $job['id'];
            ?>
            <div class="job-card">
                <div class="job-title"><?= htmlspecialchars($job['title']); ?></div>
                <p class="text-muted mb-1">Location: <?= htmlspecialchars($job['location']); ?></p>
                <p class="text-muted mb-2">Salary: <?= htmlspecialchars($job['salary_range']); ?></p>
                
                <?php
                // Secure check if already applied
                $stmt = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND user_id = ?");
                $stmt->bind_param("ii", $job_id, $jobseeker_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    echo "<span class='badge bg-success'>✔ Applied</span>";
                } else {
                    echo "<a href='apply.php?job_id=$job_id' class='btn btn-primary btn-sm'>Apply Now</a>";
                }

                $stmt->close();
                ?>
            </div>
            <?php
        }
    } else {
        echo "<div class='alert alert-warning text-center'>No jobs found.</div>";
    }
    ?>
</div>

</body>
</html>
