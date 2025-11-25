<?php
$mysqli = new mysqli("data", "test", "test", "testdb");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$random = rand(1, 9999);

// Insert
$mysqli->query("INSERT INTO test (value) VALUES ('$random')");

// Select last
$res = $mysqli->query("SELECT * FROM test ORDER BY id DESC LIMIT 1;");
$row = $res->fetch_assoc();

echo "<h1>Inserted value: " . $random . "</h1>";
echo "<h2>Last row: " . $row['value'] . "</h2>";
