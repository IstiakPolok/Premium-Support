<?php
$host = 'YOUR_DB_HOST';
$user = 'YOUR_DB_USER';
$pass = 'YOUR_DB_PASS';
$db   = 'YOUR_DB_NAME';
$port = 3306;

$mysqli = new mysqli($host, $user, $pass, $db, $port);
if ($mysqli->connect_error) {
    echo "Connect Error: " . $mysqli->connect_error;
} else {
    echo "Connected OK to MySQL (".$host.")";
}
