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

// --- Page Specific Logic: Update Detail ---
if (isset($_POST['action']) && $_POST['action'] == 'updateDetails') {
    $userId = $_SESSION['id'];
    $fieldToUpdate = $conn->real_escape_string($_POST['field']);
    $newValue = $conn->real_escape_string($_POST['newValue']);

    $stmt = $conn->prepare("UPDATE users SET `$fieldToUpdate` = ? WHERE id = ?");
    $stmt->bind_param("si", $newValue, $userId);
    if ($stmt->execute()) {
        echo "Success";
    } else {
        echo "Error";
    }
    $stmt->close();
    $conn->close();
    exit; 
}

$userId = $_SESSION['id'];
$sql = "SELECT * FROM users WHERE id = $userId";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$firstName = $user['First Name'] ?? $user['username'];
$lastName = $user['Family Name'] ?? '';
$fullName = trim($firstName . ' ' . $lastName);

// Fields to display
$fields = [
    'username' => 'Username',
    'password' => 'Password',
    'First Name' => 'First Name',
    'Family Name' => 'Family Name',
    'Date of birth' => 'Date of Birth',
    'Gender' => 'Gender',
    'Contact Information' => 'Contact Info',
    'Emergency Contact information' => 'Emergency Contact',
    'Marital status' => 'Marital Status',
    'Occupation' => 'Occupation'
];

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings - City General Hospital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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

        .container { padding: 40px; max-width: 900px; margin: 0 auto; width: 100%; }
        .page-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h2 { margin-bottom: 25px; color: var(--primary-color); border-bottom: 2px solid #f4f7f6; padding-bottom: 15px; }

        .settings-table { width: 100%; border-collapse: collapse; }
        .settings-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .field-label { font-weight: 600; color: #7f8c8d; width: 30%; }
        .field-value { color: var(--text-color); }
        .edit-icon { color: var(--secondary-color); cursor: pointer; margin-left: 10px; transition: 0.2s; }
        .edit-icon:hover { color: var(--primary-color); }

        .edit-input { padding: 8px; border: 1px solid #ddd; border-radius: 4px; width: 200px; }
        .save-btn { padding: 8px 15px; background: var(--secondary-color); color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 5px; }

        @media (max-width: 768px) {
            .sidebar { width: 0; overflow: hidden; }
            .main-content { margin-left: 0; }
        }
    </style>
    <script>
    $(document).ready(function() {
        $('.edit-icon').click(function() {
            var field = $(this).data('field');
            var currentValue = $(this).siblings('.field-value').text().trim();
            var parentTd = $(this).parent();
            
            var inputHtml = '<input type="text" class="edit-input" id="edit-' + field + '" value="' + currentValue + '">';
            inputHtml += '<button class="save-btn" onclick="updateDetail(\'' + field + '\')">Save</button>';
            parentTd.html(inputHtml);
        });
    });

    function updateDetail(field) {
        var newValue = $('#edit-' + field).val();
        $.ajax({
            type: "POST",
            url: window.location.href,
            data: {
                action: 'updateDetails',
                field: field,
                newValue: newValue
            },
            success: function(response) {
                if(response == "Success") {
                    location.reload(); 
                } else {
                    alert('Update failed');
                }
            }
        });
    }
    </script>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-header">Portal Menu</div>
    <ul class="sidebar-menu">
        <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
        <li><a href="book_appointment.php"><i class="fas fa-calendar-check"></i> Appointments</a></li>
        <li><a href="order_medication.php"><i class="fas fa-pills"></i> Medications</a></li>
        <li><a href="view_records.php"><i class="fas fa-file-medical"></i> Medical Records</a></li>
        <li><a href="account_settings.php" class="active"><i class="fas fa-user-cog"></i> Settings</a></li>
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
            <h2><i class="fas fa-user-circle"></i> Account Information</h2>
            <p style="color: #7f8c8d; margin-bottom: 25px;">Review and update your personal profile details below.</p>
            
            <table class="settings-table">
                <?php foreach($fields as $key => $label): ?>
                <tr>
                    <td class="field-label"><?php echo $label; ?></td>
                    <td>
                        <span class="field-value"><?php echo htmlspecialchars($user[$key] ?? ''); ?></span>
                        <?php 
                        // Only show edit icon for editable fields from original code
                        $editable = ['username', 'password', 'Gender', 'Marital status', 'Occupation'];
                        if (in_array($key, $editable)): 
                        ?>
                            <i class="fas fa-edit edit-icon" data-field="<?php echo $key; ?>"></i>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
