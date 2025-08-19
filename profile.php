<?php
session_start();
if (!isset($_SESSION['userid']) || $_SESSION['role'] !== 'jobseeker') {
    header("Location: ../login.php");
    exit;
}

include("../config.php");

$userid = $_SESSION['userid'];
$message = "";

// Fetch current details
$user = $conn->query("SELECT * FROM users WHERE id=$userid")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    
    // Handle resume upload
    $resume = $user['resume'];
    if (!empty($_FILES['resume']['name'])) {
        $resume_name = time() . "_" . basename($_FILES['resume']['name']);
        $target = "../uploads/" . $resume_name;

        // Validate file type
        $fileType = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        if ($fileType === 'pdf') {
            if (move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
                $resume = $resume_name;
            } else {
                $message = "<div class='alert alert-danger'>Failed to upload resume.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Only PDF files are allowed.</div>";
        }
    }

    // Update user details
    if (empty($message)) {
        $update = "UPDATE users SET username='$username', email='$email', resume='$resume' WHERE id=$userid";
        if ($conn->query($update)) {
            $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
            $_SESSION['username'] = $username; // Update session name
            $user['username'] = $username;
            $user['email'] = $email;
            $user['resume'] = $resume;
        } else {
            $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1542744173-8e7e53415bb0') no-repeat center center fixed;
            background-size: cover;
            font-family: Arial, sans-serif;
        }
        .profile-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 12px;
            max-width: 500px;
            margin: 80px auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="profile-container">
        <h3 class="text-center text-dark mb-4">My Profile</h3>

        <?php if ($message) echo $message; ?>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Resume (PDF only):</label>
                <?php if (!empty($user['resume'])): ?>
                    <p>Current Resume: <a href="../uploads/<?php echo htmlspecialchars($user['resume']); ?>" target="_blank">View</a></p>
                <?php endif; ?>
                <input type="file" name="resume" class="form-control" accept=".pdf">
            </div>

            <button type="submit" class="btn btn-primary w-100">Update Profile</button>
        </form>

        <div class="text-center mt-3">
            <a href="jobseeker-dashboard.php" class="text-decoration-none">← Back to Dashboard</a>
        </div>
    </div>
</div>

</body>
</html>
