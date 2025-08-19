<?php
session_start();
$timeout_duration = 900; // 15 minutes = 900 seconds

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

$sql = "SELECT j.title, j.location, a.applied_on
        FROM applications a
        JOIN jobs j ON a.job_id = j.id
        WHERE a.jobseeker_id = $jobseeker_id
        ORDER BY a.applied_on DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jobseeker Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1542744173-8e7e53415bb0') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
            color: black; /* Default font color set to black */
        }
        .dashboard-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            max-width: 800px;
            margin: 60px auto;
        }
        h2, h3, .card-title, .card-text {
            color: black; /* Override Bootstrap text-primary */
        }
        .nav-link {
            color: black !important; /* Navigation text in black */
            font-weight: bold;
        }
        .nav-link:hover {
            background-color: #e0e0e0 !important;
        }
    </style>
</head>
<body>

<div class="container dashboard-container">
    <h2 class="text-center mb-4">Welcome, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span> (Jobseeker)</h2>

    <!-- Navigation Menu -->
    <nav class="nav nav-pills justify-content-center mb-4">
        <a class="nav-link me-2" href="view-jobs.php">View Jobs</a>
        <a class="nav-link me-2" href="profile.php">My Profile</a>
       
        <a class="nav-link me-2" href="../change-password.php">Change Password</a>
        <a class="nav-link me-2" href="../contact.php">Contact Us</a>
        <a class="nav-link" href="../logout.php">Logout</a>
    </nav>

    

    
</div>

</body>
</html>
