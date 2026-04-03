<?php
include "db.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $type     = mysqli_real_escape_string($conn, $_POST["type"]);
    $severity = mysqli_real_escape_string($conn, $_POST["severity"]);
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $message  = mysqli_real_escape_string($conn, $_POST["message"]);
    $date     = date("Y-m-d H:i:s");

    if (empty($type) || empty($severity) || empty($username) || empty($message)) {
        $error = "Toate campurile sunt obligatorii!";
    } else {
        $sql = "INSERT INTO logs (type, severity, date, username, message) 
                VALUES ('$type', '$severity', '$date', '$username', '$message')";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Log adaugat cu succes!";
        } else {
            $error = "Eroare: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Log</title>
    <style>
        <head>
    <title>Log Reports - Add Log</title>
    <link rel="stylesheet" href="style.css">
</head>
    </style>
</head>
<body>
    <h1>Add Log Report</h1>
    <a href="index.php">← Back to all logs</a>

    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Type:</label>
        <input type="text" name="type" placeholder="ex: system, network, auth">

        <label>Severity:</label>
        <select name="severity">
            <option value="debug">Debug</option>
            <option value="notice">Notice</option>
            <option value="warning">Warning</option>
            <option value="error">Error</option>
            <option value="critical">Critical</option>
        </select>

        <label>Username:</label>
        <input type="text" name="username" placeholder="numele tau">

        <label>Message:</label>
        <textarea name="message" rows="4" placeholder="descrie log-ul..."></textarea>

        <button type="submit">Add Log</button>
    </form>
</body>
</html>