<?php
require_once __DIR__.'/bootstrap.php'; admin();
if($_SERVER['REQUEST_METHOD']==='GET')out(['students'=>$pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll()]);
if($_SERVER['REQUEST_METHOD']==='POST'){ $d=input();foreach(['student_number','full_name','email','course','year_level'] as $k)if(empty($d[$k]))out(['message'=>"Missing $k"],422);try{$q=$pdo->prepare('INSERT INTO students(student_number,full_name,email,course,year_level) VALUES(?,?,?,?,?)');$q->execute([$d['student_number'],$d['full_name'],$d['email'],$d['course'],$d['year_level']]);}catch(PDOException $e){out(['message'=>'Student number or email already exists'],422);}out(['message'=>'Student added'],201);}
if($_SERVER['REQUEST_METHOD']==='DELETE'){ $q=$pdo->prepare('DELETE FROM students WHERE id=?');$q->execute([(int)($_GET['id']??0)]);out(['message'=>'Student deleted']);}out(['message'=>'Method not allowed'],405);
