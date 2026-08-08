<?php
// fix_db.php
$mysqli = new mysqli("localhost", "root", "", "lab_peminjaman");

if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

// Ubah user_id menjadi nullable
$mysqli->query("ALTER TABLE peminjamans MODIFY user_id bigint(20) unsigned NULL");
echo "user_id modified.\n";

// Tambahkan no_wa jika belum ada
$res = $mysqli->query("SHOW COLUMNS FROM peminjamans LIKE 'no_wa'");
if($res->num_rows == 0) {
    $mysqli->query("ALTER TABLE peminjamans ADD no_wa VARCHAR(20) NULL AFTER peminjam_nim");
    echo "no_wa added.\n";
} else {
    echo "no_wa already exists.\n";
}

$mysqli->close();
?>
