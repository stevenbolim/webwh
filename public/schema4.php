<?php
$mysqli = new mysqli("127.0.0.1", "root", "root", "warehouse_management");
if ($mysqli->connect_error) die("Connection failed: " . $mysqli->connect_error);

$tables = [];
$res = $mysqli->query("SHOW TABLES");
while ($row = $res->fetch_array()) $tables[] = $row[0];

foreach ($tables as $table) {
    echo "TABLE: $table\n";
    $cols = $mysqli->query("SHOW COLUMNS FROM $table");
    while ($col = $cols->fetch_assoc()) {
        echo "  " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
}
$mysqli->close();
