<?php
$serverName = "localhost";
$userNameDB = "root";
$passWordDB = "";
$dbname = "dbspot777coffee";
$dsn = "mysql:host={$serverName};dbname={$dbname}";
try {
    $conn = new PDO($dsn,$userNameDB,$passWordDB);
} catch (PDOException $th) {
    echo "Error : " . $th->getMessage();
} 

?>