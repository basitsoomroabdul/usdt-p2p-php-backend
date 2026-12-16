<?php
require_once __DIR__.'/../../app/bootstrap.php';header('Content-Type: application/json');
if(empty($_SESSION['user_id'])){http_response_code(401);echo json_encode(['error'=>'unauthorized']);exit;}
$s=db()->prepare('SELECT u.id,u.name,u.email,w.available,w.reserved FROM users u JOIN wallets w ON w.user_id=u.id WHERE u.id=?');$s->execute([$_SESSION['user_id']]);echo json_encode($s->fetch(),JSON_THROW_ON_ERROR);
