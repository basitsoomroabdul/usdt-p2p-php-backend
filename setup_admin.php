<?php
// Run once locally, then DELETE this file. It creates an admin only if none exists.
require_once __DIR__.'/../app/bootstrap.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL);$pass=$_POST['password']??'';
 if(!$name||!$email||strlen($pass)<12)exit('Provide valid details and a password of at least 12 characters.');
 if((int)db()->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn()>0)exit('An admin already exists. Delete this setup file.');
 $pdo=db();$pdo->beginTransaction();$s=$pdo->prepare("INSERT INTO users(name,email,password_hash,role,referral_code) VALUES(?,?,?,'admin',?)");$s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),strtoupper(bin2hex(random_bytes(4)))]);$id=(int)$pdo->lastInsertId();$pdo->prepare('INSERT INTO wallets(user_id) VALUES(?)')->execute([$id]);$pdo->commit();exit('Admin created. Delete setup_admin.php now and login.');
}
?><form method="post"><h2>One-time Admin Setup</h2><input name="name" placeholder="Admin name" required><input name="email" type="email" placeholder="Admin email" required><input name="password" type="password" placeholder="12+ character password" required><button>Create admin</button></form>
