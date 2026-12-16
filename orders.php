<?php
require_once __DIR__.'/../../app/bootstrap.php';header('Content-Type: application/json');
if(empty($_SESSION['user_id'])){http_response_code(401);echo json_encode(['error'=>'unauthorized']);exit;}
if($_SERVER['REQUEST_METHOD']!=='GET'){http_response_code(405);echo json_encode(['error'=>'method_not_allowed']);exit;}
$s=db()->prepare('SELECT order_code,order_type,network,amount,status,created_at FROM orders WHERE user_id=? ORDER BY id DESC LIMIT 50');$s->execute([$_SESSION['user_id']]);echo json_encode(['orders'=>$s->fetchAll()],JSON_THROW_ON_ERROR);
