<?php
require_once __DIR__.'/../app/bootstrap.php';require_once __DIR__.'/../app/layout.php';require_login();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$amount=(float)($_POST['amount']??0);$network=$_POST['network']??'';
$min=(float)db()->query("SELECT setting_value FROM settings WHERE setting_key='minimum_buy'")->fetchColumn();
if($amount<$min || !in_array($network,['TRC20','BEP20'],true)) flash('Check amount and network. Minimum buy is '.money_usdt($min).'.');
else {$code='BUY-'.strtoupper(bin2hex(random_bytes(5)));$s=db()->prepare("INSERT INTO orders(order_code,user_id,order_type,network,amount,status) VALUES(?,?,'buy',?,?, 'awaiting_review')");$s->execute([$code,$_SESSION['user_id'],$network,$amount]);flash('Buy request submitted. Wait for the company admin to provide verified payment instructions.');redirect('buy.php');}}
page_start('Buy USDT');?><div class="card form"><h2>Buy USDT</h2><p class="muted">Company-managed buy order request. Do not send funds until an approved order displays verified instructions.</p><form method="post"><?=csrf_field()?><label>Amount (USDT)</label><input type="number" name="amount" min="10" step="0.00000001" required><label>Network</label><select name="network" required><option>TRC20</option><option>BEP20</option></select><button class="btn">Create Buy Order</button></form></div><?php page_end();?>
