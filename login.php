<?php
require_once __DIR__.'/../app/bootstrap.php';require_once __DIR__.'/../app/layout.php';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$email=trim($_POST['email']??'');$pass=$_POST['password']??'';
 $s=db()->prepare("SELECT id,name,password_hash,status FROM users WHERE email=?");$s->execute([$email]);$u=$s->fetch();
 if($u && $u['status']==='active' && password_verify($pass,$u['password_hash'])){session_regenerate_id(true);$_SESSION['user_id']=$u['id'];$_SESSION['user_name']=$u['name'];redirect('dashboard.php');}
 flash('Invalid credentials or account unavailable.');
}
page_start('Login',false);?><h1>USDT P2P Login</h1><p class="muted">Sign in to your account</p><form class="form" method="post"><?=csrf_field()?><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn">Login</button></form><p>New user? <a href="register.php">Create account</a></p><?php page_end(false); ?>
