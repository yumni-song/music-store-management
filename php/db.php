<?php
$host = "localhost";
$user = "root";
$pass = "0311";        
$db   = "music_shop";  

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die("MySQL 연결 실패: " . $mysqli->connect_error);
}
?>
