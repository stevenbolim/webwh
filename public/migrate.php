<?php
$mysqli = new mysqli("127.0.0.1", "root", "root", "warehouse_management");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

$queries = [
    "ALTER TABLE materials ADD COLUMN branch_id INT NULL",
    "ALTER TABLE materials MODIFY COLUMN status VARCHAR(50) DEFAULT NULL"
];

foreach ($queries as $q) {
    try {
        if ($mysqli->query($q)) {
            echo "SUCCESS: $q\n";
        } else {
            echo "ERROR: " . $mysqli->error . " -> $q\n";
        }
    } catch (Throwable $e) {
        echo "EXCEPTION: " . $e->getMessage() . " -> $q\n";
    }
}

$res = $mysqli->query("SELECT id, branch_name FROM branches");
while ($row = $res->fetch_assoc()) {
    echo "BRANCH: {$row['id']} = {$row['branch_name']}\n";
}
$mysqli->close();
