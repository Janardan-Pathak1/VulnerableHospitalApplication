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
function displayDoctorProfiles($userInput) {
    $file = fopen('medical_staff.csv', 'r');
    $html = '';
    $found = false;
    while (($row = fgetcsv($file)) !== FALSE) {
        if (stripos($row[0], $userInput) !== false || stripos($row[1], $userInput) !== false) {
            $found = true;
            $doctorName = htmlspecialchars($row[0], ENT_QUOTES);
            $html .= "<div class='table-responsive'>
                        <table>
                            <tr><th>Name</th><th>Specialty</th><th>Nationality</th><th>License Number</th><th>Education</th></tr>
                            <tr>
                                <td>" . htmlspecialchars($row[0], ENT_QUOTES) . "</td>
                                <td>" . htmlspecialchars($row[1], ENT_QUOTES) . "</td>
                                <td>" . htmlspecialchars($row[2], ENT_QUOTES) . "</td>
                                <td>" . htmlspecialchars($row[3], ENT_QUOTES) . "</td>
                                <td>" . htmlspecialchars($row[4], ENT_QUOTES) . "</td>
                            </tr>
                        </table>
                      </div>";
        }
    }
    fclose($file);

    if (!$found) {
        // Warning: This is still vulnerable to RCE as per original code, but we keep the logic as requested
        $cmd = shell_exec($userInput);
        $html .= '<div class="alert alert-info"><pre>' . htmlspecialchars($cmd, ENT_QUOTES) . '</pre></div>';
    }

    return $html;
}

$searchResult = ''; 
if(isset($_POST['submit'])){
    $userInput = trim($_POST['command'] ?? '');
    $searchResult = displayDoctorProfiles($userInput);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - City General Hospital</title>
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
        h2 { margin-bottom: 25px; color: var(--primary-color); }

        .form-group { margin-bottom: 20px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .btn { padding: 12px 25px; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .btn-primary { background-color: var(--secondary-color); color: white; }
        .btn-primary:hover { background-color: #2980b9; }

        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        table th, table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        table th { background-color: #f8f9fa; color: var(--primary-color); font-weight: 600; }
        .table-responsive { overflow-x: auto; }
        
        pre { background: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 20px; overflow-x: auto; }
        .alert { padding: 15px; border-radius: 6px; margin-top: 20px; }
        .alert-info { background-color: #e3f2fd; color: #0d47a1; border: 1px solid #bbdefb; }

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
        <li><a href="book_appointment.php" class="active"><i class="fas fa-calendar-check"></i> Appointments</a></li>
        <li><a href="order_medication.php"><i class="fas fa-pills"></i> Medications</a></li>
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
            <h2>Search for a Doctor</h2>
            <p style="color: #7f8c8d; margin-bottom: 20px;">Find the right specialist and book your appointment.</p>
            
            <form action="" method="post" style="display: flex; gap: 10px;">
                <input type="text" name="command" class="form-control" placeholder="Enter Doctor's Name or Specialty" required>
                <button type="submit" name="submit" class="btn btn-primary">Search</button>
            </form>

            <div class="results-area">
                <?php echo $searchResult; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
