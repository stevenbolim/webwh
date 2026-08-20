<?php
$mysqli = new mysqli("127.0.0.1", "root", "root", "warehouse_management");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

$queries = [
    "ALTER TABLE distribution ADD COLUMN biteship_order_id VARCHAR(255) NULL",
    "ALTER TABLE distribution ADD COLUMN biteship_awb VARCHAR(255) NULL",
    "ALTER TABLE distribution ADD COLUMN biteship_status VARCHAR(255) NULL"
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
$mysqli->close();
