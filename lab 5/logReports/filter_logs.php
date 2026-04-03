<!DOCTYPE html>
<html>
<head>
    <title>Filter Logs</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .nav { margin-bottom: 15px; }
        .nav a { margin-right: 10px; }
        .filters { margin-bottom: 15px; }
        .filters label { margin-right: 5px; }
        .filters select { padding: 5px; margin-right: 15px; }
        .severity-error { color: red; font-weight: bold; }
        .severity-critical { color: darkred; font-weight: bold; }
        .severity-warning { color: orange; }
        .severity-debug { color: gray; }
        .severity-notice { color: blue; }
    </style>
</head>
<body>
    <h1>Filter Logs</h1>

    <div class="nav">
        <a href="index.php">← All Logs</a>
        <a href="add_log.php">+ Add Log</a>
        <a href="my_logs.php">My Logs</a>
    </div>

    <div class="filters">
        <label>Severity:</label>
        <select id="filter-severity">
            <option value="">-- All --</option>
            <option value="debug">Debug</option>
            <option value="notice">Notice</option>
            <option value="warning">Warning</option>
            <option value="error">Error</option>
            <option value="critical">Critical</option>
        </select>

        <label>Type:</label>
        <input type="text" id="filter-type" placeholder="ex: system, auth...">
        <button id="btn-filter">Filter</button>
    </div>

    <div id="results">
        <p>Select a filter and click Filter.</p>
    </div>

    <script>
    $("#btn-filter").click(function() {
        const severity = $("#filter-severity").val();
        const type = $("#filter-type").val();

        $.ajax({
            url: "get_logs.php",
            method: "GET",
            data: { severity: severity, type: type },
            success: function(response) {
                $("#results").html(response);
            }
        });
    });
    </script>
</body>
</html>