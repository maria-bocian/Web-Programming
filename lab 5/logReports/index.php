<?php
include "db.php";

$logs_per_page = 4;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
$offset = ($page - 1) * $logs_per_page;

$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM logs");
$total_row = mysqli_fetch_assoc($total_result);
$total_logs = $total_row["total"];
$total_pages = ceil($total_logs / $logs_per_page);

$sql = "SELECT * FROM logs ORDER BY date DESC LIMIT $logs_per_page OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Logs</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .pagination { margin-top: 15px; }
        .pagination a { margin-right: 5px; padding: 5px 10px; border: 1px solid #ccc; text-decoration: none; }
        .pagination a.active { background-color: #333; color: white; }
        .nav { margin-bottom: 15px; }
        .nav a { margin-right: 10px; }
        .severity-error { color: red; font-weight: bold; }
        .severity-critical { color: darkred; font-weight: bold; }
        .severity-warning { color: orange; }
        .severity-debug { color: gray; }
        .severity-notice { color: blue; }
    </style>
</head>
<body>
    <h1>All Log Reports</h1>
    
    <div class="nav">
        <a href="add_log.php">+ Add Log</a>
        <a href="my_logs.php">My Logs</a>
        <a href="filter_logs.php">Filter Logs</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Type</th>
            <th>Severity</th>
            <th>Date</th>
            <th>Username</th>
            <th>Message</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row["id"]; ?></td>
            <td><?php echo $row["type"]; ?></td>
            <td class="severity-<?php echo $row['severity']; ?>">
                <?php echo $row["severity"]; ?>
            </td>
            <td><?php echo $row["date"]; ?></td>
            <td><?php echo $row["username"]; ?></td>
            <td><?php echo $row["message"]; ?></td>
            <td>
    <a href="edit_log.php?id=<?php echo $row['id']; ?>">Edit</a>
    |
    <a href="delete_log.php?id=<?php echo $row['id']; ?>" 
       onclick="return confirm('Sigur vrei sa stergi acest log?')">
       Delete
    </a>
</td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>" 
               class="<?php echo $i == $page ? 'active' : ''; ?>">
               <?php echo $i; ?>
            </a>
        <?php endfor; ?>
    </div>

</body>
</html>