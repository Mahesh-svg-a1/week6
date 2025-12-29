<?php

$server = 'localhost';
$database = 'school_db';
$username='root';
$password='';

try{
$pdo = new PDO("mysql:host=$server;dbname=$database;",$username,$password);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
echo "Connection established successfully!";
}catch(PDOException $e){
    die("Server couldn't be connected".e->getMessage());
}

?>