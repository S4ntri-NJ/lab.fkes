<?php
$file = 'storage/logs/laravel.log';
if (!file_exists($file)) die("No log file");
$lines = file($file);
$found = false;
foreach($lines as $line) {
    if (stripos($line, 'Fonnte') !== false) {
        echo $line;
        $found = true;
    }
}
if (!$found) echo "No Fonnte logs found.";
