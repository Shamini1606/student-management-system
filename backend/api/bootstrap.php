<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: http://localhost:5173'); header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Headers: Content-Type'); header('Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS');
if($_SERVER['REQUEST_METHOD']==='OPTIONS'){http_response_code(204);exit;}
session_start(); require_once __DIR__.'/../config/database.php';
function out($d,$s=200){http_response_code($s);echo json_encode($d);exit;}
function input(){return json_decode(file_get_contents('php://input'),true)??[];}
function signed(){if(empty($_SESSION['user']))out(['message'=>'Please log in'],401);return $_SESSION['user'];}
function admin(){ $u=signed();if($u['role']!=='admin')out(['message'=>'Admin access required'],403);return $u;}
