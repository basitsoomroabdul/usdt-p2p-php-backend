<?php
require_once __DIR__.'/../app/bootstrap.php';require_once __DIR__.'/../app/layout.php';require_admin();$pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$id=(int)($_POST['order_id']??0);$action=$_POST['action']??'';$note=trim($_POST['note']??'');$pdo->beginTransaction();try{
$s=$pdo->prepare('SELECT * FROM orders WHERE id=? FOR UPDATE');$s->execute([$id]);$o=$s->fetch();if(!$o)throw new RuntimeException('Order not found.');
if($action==='approve' && $o['order_type']==='buy' && in_array($o['status'],['awaiting_review','pending'],true)){
 // Demo: admin confirmation only. In production, credit only after independently verified on-chain settlement.
 $pdo->prepare("UPDATE orders SET status='approved',admin_note=?,reviewed_by=? WHERE id=?")->execute([$note,$_SESSION['user_id'],$id]);
}elseif($action==='paid' && $o['order_type']==='sell' && $o['status']==='pending'){
 $w=$pdo->prepare('SELECT reserved FROM wallets WHERE user_id=? FOR UPDATE');$w->execute([$o['user_id']]);$wallet=$w->fetch();
 if(!$wallet || (float)$wallet['reserved']<(float)$o['amount'])throw new RuntimeException('Reserved balance mismatch.');
 $pdo->prepare('UPDATE wallets SET reserved=reserved-? WHERE user_id=?')->execute([$o['amount'],$o['user_id']]);
 $pdo->prepare("UPDATE orders SET status='paid',admin_note=?,reviewed_by=? WHERE id=?")->execute([$note,$_SESSION['user_id'],$id]);
 ledger((int)$o['user_id'],'sell_paid',(float)$o['amount'],'debit',$o['order_code'],'Admin marked payout completed; record payout hash in production workflow.');
}elseif($action==='reject' && $o['status']==='pending' && $o['order_type']==='sell'){
 $pdo->prepare('UPDATE wallets SET available=available+?,reserved=reserved-? WHERE user_id=?')->execute([$o['amount'],$o['amount'],$o['user_id']]);
 ledger((int)$o['user_id'],'sell_release',(float)$o['amount'],'release',$o['order_code'],'Sell request rejected; reserved funds released.');
 $pdo->prepare("UPDATE orders SET status='rejected',admin_note=?,reviewed_by=? WHERE id=?")->execute([$note,$_SESSION['user_id'],$id]);
}else throw new RuntimeException('Action not allowed for this order state.');
$pdo->commit();flash('Order updated.');
}catch(Throwable $e){$pdo->rollBack();flash($e->getMessage());}redirect('admin.php');}
$orders=$pdo->query('SELECT o.*,u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 100')->fetchAll();
page_start('Admin');?><h2>Admin Order Review</h2><p class="muted">Manual review demo. Verify blockchain settlement and payout externally before any real approval.</p><div class="table-wrap"><table><tr><th>ORDER</th><th>USER</th><th>TYPE</th><th>AMOUNT</th><th>NETWORK</th><th>STATUS</th><th>ACTION</th></tr><?php foreach($orders as $o):?><tr><td><?=e($o['order_code'])?></td><td><?=e($o['email'])?></td><td><?=e($o['order_type'])?></td><td><?=money_usdt($o['amount'])?></td><td><?=e($o['network'])?></td><td><?=e($o['status'])?></td><td><form method="post" style="display:flex;gap:5px;flex-wrap:wrap"><?=csrf_field()?><input type="hidden" name="order_id" value="<?=(int)$o['id']?>"><input name="note" placeholder="Admin note" style="width:110px"><?php if($o['order_type']==='buy' && in_array($o['status'],['awaiting_review','pending'],true)):?><button name="action" value="approve">Review OK</button><?php elseif($o['order_type']==='sell' && $o['status']==='pending'):?><button name="action" value="paid">Mark paid</button><button name="action" value="reject">Reject</button><?php endif;?></form></td></tr><?php endforeach;?></table></div><?php page_end();?>
