<?php
$host='127.0.0.1'; $db='student_management'; $user='root'; $pass=''; $charset='utf8mb4';
try { $pdo=new PDO("mysql:host=$host;dbname=$db;charset=$charset",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]); }
catch(PDOException $e){ header('Content-Type: application/json'); http_response_code(500); echo json_encode(['message'=>'Database connection failed. Check database.php']); exit; }
