<?php
include "db.php";

$success = "";
$error = "";

// citim logul din baza de date
if (isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $result = mysqli_query($conn, "SELECT * FROM logs WHERE id = $id");
    $log = mysqli_fetch_assoc($result);
    
    if (!$log) {
        header("Location: index.php");
        exit();
    }
}

// salvam modificarile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id       = (int)$_POST["id"];
    $type     = mysqli_real_escape_string($conn, $_POST["type"]);
    $severity = mysqli_real_escape_string($conn, $_POST["severity"]);
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $message  = mysqli_real_escape_string($conn, $_POST["message"]);

    if (empty($type) || empty($severity) || empty($username) || empty($message)) {
        $error = "Toate campurile sunt obligatorii!";
    } else {
        $sql = "UPDATE logs SET type='$type', severity='$severity', 
                username='$username', message='$message' WHERE id=$id";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Eroare: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Log</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        label { display: block; margin-top: 10px; }
        input, select, textarea { width: 300px; padding: 5px; }
        button { margin-top: 15px; padding: 8px 20px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Edit Log #<?php echo $log["id"]; ?></h1>
    <a href="index.php">← Back to all logs</a>

    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $log["id"]; ?>">

        <label>Type:</label>
        <input type="text" name="type" value="<?php echo $log["type"]; ?>">

        <label>Severity:</label>
        <select name="severity">
            <?php
            $severities = ["debug", "notice", "warning", "error", "critical"];
            foreach ($severities as $s) {
                $selected = $log["severity"] == $s ? "selected" : "";
                echo "<option value='$s' $selected>$s</option>";
            }
            ?>
        </select>

        <label>Username:</label>
        <input type="text" name="username" value="<?php echo $log["username"]; ?>">

        <label>Message:</label>
        <textarea name="message" rows="4"><?php echo $log["message"]; ?></textarea>

        <button type="submit">Save Changes</button>
    </form>
</body>
</html>