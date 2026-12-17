<?php
require_once __DIR__.'/bootstrap.php'; $a=$_GET['action']??'';
if($_SERVER['REQUEST_METHOD']==='GET'&&$a==='me')out(['user'=>$_SESSION['user']??null]);
if($_SERVER['REQUEST_METHOD']==='POST'&&$a==='login'){ $d=input();$q=$pdo->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=?');$q->execute([strtolower(trim($d['email']??''))]);$u=$q->fetch();if(!$u||!password_verify($d['password']??'',$u['password_hash']))out(['message'=>'Invalid email or password'],401);unset($u['password_hash']);session_regenerate_id(true);$_SESSION['user']=$u;out(['user'=>$u]);}
if($_SERVER['REQUEST_METHOD']==='POST'&&$a==='logout'){session_destroy();out(['message'=>'Logged out']);} out(['message'=>'Not found'],404);
