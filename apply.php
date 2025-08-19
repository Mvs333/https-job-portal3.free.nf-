<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'jobseeker') {
    header("Location: ../login.php");
    exit;
}

include("../config.php");

$message = '';

if (isset($_GET['job_id'])) {
    $job_id = intval($_GET['job_id']);
    $user_id = $_SESSION['userid'];

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Handle resume upload
        $resume = null;
        if (!empty($_FILES['resume']['name'])) {
            $targetDir = "../uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0777, true);
            }
            $fileName = time() . "_" . basename($_FILES['resume']['name']);
            $targetFile = $targetDir . $fileName;

            // Validate file type (PDF only)
            $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            if ($fileType === 'pdf') {
                if (move_uploaded_file($_FILES['resume']['tmp_name'], $targetFile)) {
                    $resume = $fileName;
                } else {
                    $message = "<div class='alert alert-danger'>Failed to upload resume. Please try again.</div>";
                }
            } else {
                $message = "<div class='alert alert-danger'>Only PDF files are allowed.</div>";
            }
        }

        if (empty($message)) {
            $sql = "INSERT INTO applications (user_id, job_id, applied_on, resume) 
                    VALUES (?, ?, NOW(), ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iis", $user_id, $job_id, $resume);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success text-center'>Application submitted successfully! Redirecting...</div>
                            <script>
                                setTimeout(function() {
                                    window.location.href = 'your-applications.php';
                                }, 3000);
                            </script>";
            } else {
                $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
            }
        }
    }
} else {
    $message = "<div class='alert alert-danger'>Invalid Job ID.</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Job</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1542744173-8e7e53415bb0') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .apply-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            max-width: 450px;
            margin: 80px auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="apply-container">
        <h3 class="text-center mb-4 text-dark">Apply for Job</h3>

        <?php if ($message) echo $message; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Upload Resume (PDF only):</label>
                <input type="file" name="resume" class="form-control" accept=".pdf" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Submit Application</button>
        </form>

        <div class="text-center mt-3">
            <a href="view-jobs.php" class="text-decoration-none">← Back to Jobs</a>
        </div>
    </div>
</div>

</body>
</html>
