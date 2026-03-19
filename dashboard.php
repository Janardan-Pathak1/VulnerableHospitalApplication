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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - City General Hospital</title>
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--primary-color);
            color: white;
            padding-top: 20px;
            position: fixed;
            height: 100%;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li a {
            padding: 15px 25px;
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            transition: 0.3s;
        }

        .sidebar-menu li a:hover {
            color: white;
            background-color: rgba(255,255,255,0.1);
        }

        .sidebar-menu li a i {
            margin-right: 10px;
            width: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        header {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
            display: flex;
            align-items: center;
        }

        .logo i {
            margin-right: 10px;
            color: var(--secondary-color);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background-color: var(--accent-color);
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        /* Dashboard Container */
        .container {
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }

        .welcome-msg {
            margin-bottom: 30px;
        }

        .welcome-msg h1 {
            font-size: 1.8rem;
            color: var(--primary-color);
        }

        .welcome-msg p {
            color: #7f8c8d;
            margin-top: 5px;
        }

        /* Grid Layout for Cards */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .card {
            background-color: var(--card-bg);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            border: 1px solid transparent;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
            border-color: var(--secondary-color);
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--primary-color);
        }

        .card-desc {
            font-size: 0.9rem;
            color: #7f8c8d;
            line-height: 1.4;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }
            .main-content {
                margin-left: 0;
            }
            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">
        Portal Menu
    </div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="book_appointment.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
        <li><a href="order_medication.php"><i class="fas fa-pills"></i> Medications</a></li>
        <li><a href="view_records.php"><i class="fas fa-file-medical"></i> Medical Records</a></li>
        <li><a href="account_settings.php"><i class="fas fa-user-cog"></i> Settings</a></li>
    </ul>
</div>

<div class="main-content">
    <header>
        <div class="logo">
            <i class="fas fa-hospital"></i>
            City General Hospital
        </div>
        <div class="user-info">
            <span>Welcome, <strong><?php echo htmlspecialchars($fullName); ?></strong></span>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="container">
        <div class="welcome-msg">
            <h1>Welcome back, <?php echo htmlspecialchars($firstName); ?>!</h1>
            <p>Access your healthcare services and medical information here.</p>
        </div>

        <div class="card-grid">
            <a href="book_appointment.php" class="card">
                <div class="card-icon"><i class="fas fa-calendar-plus"></i></div>
                <div class="card-title">Book Appointment</div>
                <div class="card-desc">Schedule a visit with one of our specialized doctors at your convenience.</div>
            </a>

            <a href="order_medication.php" class="card">
                <div class="card-icon"><i class="fas fa-prescription-bottle-alt"></i></div>
                <div class="card-title">Order Medication</div>
                <div class="card-desc">Request prescription refills and have them ready for pickup or delivery.</div>
            </a>

            <a href="view_records.php?patient_id=<?php echo $_SESSION['id']; ?>" class="card">
                <div class="card-icon"><i class="fas fa-clipboard-list"></i></div>
                <div class="card-title">View Past Records</div>
                <div class="card-desc">Access your medical history, test results, and immunization records.</div>
            </a>

            <a href="account_settings.php" class="card">
                <div class="card-icon"><i class="fas fa-user-edit"></i></div>
                <div class="card-title">Account Settings</div>
                <div class="card-desc">Update your personal information, contact details, and security preferences.</div>
            </a>
        </div>
    </div>
</div>

</body>
</html>
