<?php
session_start();
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "mariadb", "mariaDB123@VH", "citygeneral");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userId = $_SESSION['id'];
$sql = "SELECT * FROM users WHERE id = $userId";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
$conn->close();

$firstName = $user['First Name'] ?? $user['username'];
$lastName = $user['Family Name'] ?? '';
$fullName = trim($firstName . ' ' . $lastName);

// --- Page Specific Logic ---
$message = '';
$messageType = 'info';

if (isset($_POST["submit"])) {
    $fileName = $_FILES["uploadedFile"]["name"];
    $fileTmpName = $_FILES["uploadedFile"]["tmp_name"];
    $fileError = $_FILES["uploadedFile"]["error"];
    $uploadDirectory = "uploads/";
    
    if (!is_dir($uploadDirectory)) {
        mkdir($uploadDirectory, 0777, true);
    }

    $uploadPath = $uploadDirectory . basename($fileName);

    if ($fileError === 0) {
        if (move_uploaded_file($fileTmpName, $uploadPath)) {
            $message = "The file " . htmlspecialchars($fileName) . " has been uploaded successfully.";
            $messageType = 'success';
        } else {
            $message = "There was an error moving the uploaded file.";
            $messageType = 'error';
        }
    } else {
        $message = "Error uploading file. Code: " . $fileError;
        $messageType = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Medication - City General Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --bg-color: #f4f7f6;
            --card-bg: #ffffff;
            --text-color: #333;
            --sidebar-width: 250px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-color); color: var(--text-color); display: flex; min-height: 100vh; }

        .sidebar { width: var(--sidebar-width); background-color: var(--primary-color); color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar-header { padding: 20px; text-align: center; font-size: 1.2rem; font-weight: bold; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { list-style: none; padding: 20px 0; }
        .sidebar-menu li a { padding: 15px 25px; display: block; color: #bdc3c7; text-decoration: none; transition: 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { color: white; background-color: rgba(255,255,255,0.1); }
        .sidebar-menu li a i { margin-right: 10px; width: 20px; }

        .main-content { margin-left: var(--sidebar-width); flex: 1; display: flex; flex-direction: column; }
        header { background-color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 100; }
        .logo { font-size: 1.5rem; font-weight: bold; color: var(--primary-color); display: flex; align-items: center; }
        .logo i { margin-right: 10px; color: var(--secondary-color); }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .logout-btn { background-color: var(--accent-color); color: white; padding: 8px 15px; border-radius: 5px; text-decoration: none; font-size: 0.9rem; }

        .container { padding: 40px; max-width: 800px; margin: 0 auto; width: 100%; }
        .page-card { background: white; padding: 40px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; }
        h2 { margin-bottom: 15px; color: var(--primary-color); }
        .subtitle { color: #7f8c8d; margin-bottom: 30px; }

        .upload-box { border: 2px dashed #ddd; padding: 40px; border-radius: 12px; margin-bottom: 25px; transition: 0.3s; background-color: #fafafa; }
        .upload-box:hover { border-color: var(--secondary-color); }
        .upload-icon { font-size: 3rem; color: #ddd; margin-bottom: 15px; }

        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; margin-bottom: 20px; }
        .btn { padding: 12px 30px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.3s; width: 100%; font-size: 1rem; }
        .btn-primary { background-color: var(--secondary-color); color: white; }
        .btn-primary:hover { background-color: #2980b9; }

        .alert { padding: 15px; border-radius: 6px; margin-top: 20px; text-align: left; }
        .alert-success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .alert-info { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }

        @media (max-width: 768px) {
            .sidebar { width: 0; overflow: hidden; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">Portal Menu</div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="book_appointment.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
        <li><a href="order_medication.php" class="active"><i class="fas fa-pills"></i> Medications</a></li>
        <li><a href="view_records.php"><i class="fas fa-file-medical"></i> Medical Records</a></li>
        <li><a href="account_settings.php"><i class="fas fa-user-cog"></i> Settings</a></li>
    </ul>
</div>

<div class="main-content">
    <header>
        <div class="logo"><i class="fas fa-hospital"></i> City General Hospital</div>
        <div class="user-info">
            <span>Welcome, <strong><?php echo htmlspecialchars($fullName); ?></strong></span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="container">
        <div class="page-card">
            <div class="upload-icon"><i class="fas fa-file-medical-alt"></i></div>
            <h2>Order Prescription Medication</h2>
            <p class="subtitle">Upload your digital prescription for approval and fulfillment.</p>
            
            <form action="" method="post" enctype="multipart/form-data">
                <div class="upload-box">
                    <p style="margin-bottom: 15px; color: #666;">Select your prescription file (PDF or Image)</p>
                    <input type="file" name="uploadedFile" id="uploadedFile" class="form-control" required>
                    <p style="font-size: 0.8rem; color: #999;">Approval may take up to 5 business days.</p>
                </div>
                <button type="submit" name="submit" class="btn btn-primary">Upload Prescription</button>
            </form>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <i class="fas <?php echo ($messageType === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'); ?>"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <!-- Developper Note//Folders will redirect to /uploads. -->
        </div>
    </div>
</div>

</body>
</html>
