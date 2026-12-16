<?php
require_once __DIR__.'/../app/bootstrap.php';
require_once __DIR__.'/../app/layout.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verify_csrf();
 $name=trim($_POST['name']??''); $email=filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL); $pass=$_POST['password']??'';
 $ref=trim($_POST['ref']??'');
 if (!$name || !$email || strlen($pass)<10) flash('Enter a name, valid email and password of at least 10 characters.');
 else {
  $pdo=db(); $referrer=null;
  if ($ref!=='') { $s=$pdo->prepare('SELECT id FROM users WHERE referral_code=?');$s->execute([$ref]);$referrer=$s->fetchColumn()?:null; }
  try {
   $code=strtoupper(bin2hex(random_bytes(4)));
   $pdo->beginTransaction();
   $s=$pdo->prepare('INSERT INTO users(name,email,password_hash,referral_code,referred_by) VALUES(?,?,?,?,?)');
   $s->execute([$name,$email,password_hash($pass,PASSWORD_DEFAULT),$code,$referrer]);
   $id=(int)$pdo->lastInsertId();$pdo->prepare('INSERT INTO wallets(user_id) VALUES(?)')->execute([$id]);
   $pdo->commit(); flash('Account created. Please sign in.'); redirect('login.php');
  } catch(Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); flash('Could not create account. Email may already be registered.'); }
 }
}
page_start('Register',false);
?><h1>Create account</h1><p class="muted">Join the USDT P2P Marketplace</p><form class="form" method="post"><?=csrf_field()?>
<label>Full name</label><input name="name" required maxlength="100">
<label>Email</label><input type="email" name="email" required>
<label>Password (minimum 10 characters)</label><input type="password" name="password" minlength="10" required>
<label>Referral code (optional)</label><input name="ref" value="<?=e($_GET['ref']??'')?>">
<button class="btn">Create account</button></form><p>Already registered? <a href="login.php">Login</a></p><?php page_end(false); ?>
