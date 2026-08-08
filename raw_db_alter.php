<?php
$env = parse_ini_file('.env');
$host = $env['DB_HOST'];
$db   = $env['DB_DATABASE'];
$user = $env['DB_USERNAME'];
$pass = $env['DB_PASSWORD'] ?? '';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$sql = "ALTER TABLE peminjamans ADD COLUMN tenggat_waktu DATE NULL, ADD COLUMN terlambat_hari INT NULL DEFAULT 0";
if ($mysqli->query($sql) === TRUE) {
    echo "Columns added successfully";
} else {
    // maybe it already exists
    echo "Error adding columns: " . $mysqli->error;
}
$mysqli->close();
