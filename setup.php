<?php
require_once 'includes/db.php';

echo "<h2>Database Setup</h2>";

$sql = file_get_contents('schema.sql');
if (!$sql) {
    die("Error: schema.sql file not found.");
}

if ($conn->multi_query($sql)) {
    do {
        if ($res = $conn->store_result()) {
            $res->free();
        }
    } while ($conn->more_results() && $conn->next_result());
    echo "<p style='color:green;'>Setup completed. All tables recreated and defaults inserted successfully.</p>";
} else {
    echo "<p style='color:red;'>Error executing setup: " . $conn->error . "</p>";
}

echo "<p><a href='index.php'>Go to Homepage</a></p>";
?>
