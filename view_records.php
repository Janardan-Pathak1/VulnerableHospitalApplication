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

$firstName = $user['First Name'] ?? $user['username'];
$lastName = $user['Family Name'] ?? '';
$fullName = trim($firstName . ' ' . $lastName);

// --- Page Specific Logic ---
$message = '';
$recordsHtml = '';
$patientId = $_GET['patient_id'] ?? $_SESSION['id'];

// Note: Keeping the original SQL structure (vulnerable to SQLi as per original code)
$sql_records = "SELECT * FROM patient_records WHERE patient_id = '$patientId'";
$result_records = $conn->query($sql_records);

if ($result_records && $result_records->num_rows > 0) {
    $recordsHtml = "<div class='table-responsive'>
                    <table>
                        <thead>
                            <tr>
                                <th><i class='fas fa-calendar-day'></i> Date</th>
                                <th><i class='fas fa-stethoscope'></i> Diagnosis</th>
                                <th><i class='fas fa-procedural'></i> Treatment</th>
                                <th><i class='fas fa-notes-medical'></i> Notes</th>
                            </tr>
                        </thead>
                        <tbody>";
    while($record = $result_records->fetch_assoc()) {
        $recordsHtml .= "<tr>
                            <td>" . htmlspecialchars($record['record_date']) . "</td>
                            <td><strong>" . htmlspecialchars($record['diagnosis']) . "</strong></td>
                            <td>" . htmlspecialchars($record['treatment']) . "</td>
                            <td><small>" . htmlspecialchars($record['notes']) . "</small></td>
                         </tr>";
    }
    $recordsHtml .= "</tbody></table></div>";
} else {
    $message = "No medical records found for this patient.";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - City General Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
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

        .container { padding: 40px; max-width: 1200px; margin: 0 auto; width: 100%; }
        .page-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { margin-bottom: 25px; color: var(--primary-color); border-bottom: 2px solid #f4f7f6; padding-bottom: 15px; }

        .table-responsive { overflow-x: auto; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        table th { background-color: #f8f9fa; color: var(--primary-color); font-weight: 600; padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; }
        table td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: top; }
        table tr:hover { background-color: #fdfdfd; }
        
        .alert { padding: 20px; border-radius: 8px; background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; text-align: center; }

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
        <li><a href="order_medication.php"><i class="fas fa-pills"></i> Medications</a></li>
        <li><a href="view_records.php" class="active"><i class="fas fa-file-medical"></i> Medical Records</a></li>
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
            <h2><i class="fas fa-history"></i> Your Medical History</h2>
            
            <?php if ($recordsHtml): ?>
                <?php echo $recordsHtml; ?>
            <?php else: ?>
                <div class="alert">
                    <i class="fas fa-info-circle"></i> <?php echo $message; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
