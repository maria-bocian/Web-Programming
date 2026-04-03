<?php
include "db.php";

$where = [];

if (!empty($_GET["severity"])) {
    $severity = mysqli_real_escape_string($conn, $_GET["severity"]);
    $where[] = "severity = '$severity'";
}

if (!empty($_GET["type"])) {
    $type = mysqli_real_escape_string($conn, $_GET["type"]);
    $where[] = "type = '$type'";
}

$sql = "SELECT * FROM logs";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY date DESC";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p>No logs found.</p>";
} else {
    echo "<table>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Severity</th>
                <th>Date</th>
                <th>Username</th>
                <th>Message</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['type']}</td>
                <td class='severity-{$row['severity']}'>{$row['severity']}</td>
                <td>{$row['date']}</td>
                <td>{$row['username']}</td>
                <td>{$row['message']}</td>
              </tr>";
    }
    echo "</table>";
}
?>