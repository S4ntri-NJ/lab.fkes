<?php
$file = 'storage/logs/laravel.log';
if (!file_exists($file)) die("No log file");
$lines = file($file);
$last_lines = array_slice($lines, -50);
foreach($last_lines as $line) {
    echo $line;
}
