<?php
function page_start(string $title, bool $app = true): void {
    $u = !empty($_SESSION['user_id']) ? current_user() : null;
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=e($title)?> · <?=e(APP_NAME)?></title><link rel="stylesheet" href="<?=e(APP_URL)?>/assets/style.css"></head><body>
    <?php if ($app && $u): ?>
    <aside class="sidebar"><div class="brand"><small>USDT P2P MARKETPLACE</small><h2>USDT P2P Buy/Sell</h2><p>USDT Only • TRC20 & BEP20</p></div>
    <nav><a href="dashboard.php">⌂ <span><b>HOME</b><small>Balances, Stats & Notices</small></span></a>
    <a href="buy.php">🛒 <span><b>BUY</b><small>Company USDT Buy Orders</small></span></a>
    <a href="team.php">♟ <span><b>MY TEAM</b><small>Referral Levels & Reports</small></span></a>
    <a href="sell.php">⇄ <span><b>SELL</b><small>USDT Sell Orders & Payouts</small></span></a>
    <a href="mine.php">● <span><b>MINE</b><small>Profile, Wallets & Histories</small></span></a>
    <?php if ($u['role']==='admin'): ?><a href="admin.php">⚙ <span><b>ADMIN</b><small>Review orders & users</small></span></a><?php endif; ?>
    <a href="logout.php">↪ <span><b>LOG OUT</b><small>End your session</small></span></a></nav>
    <div class="side-note"><b>Company Order System</b><p>Company-managed buy offers and sell payout review for TRC20 and BEP20.</p></div></aside>
    <main class="main"><header class="top"><div class="logo">₮</div><h1>USDT P2P Buy/Sell</h1><span class="pill">TRC20 • BEP20</span><span class="pill gold">USDT Only</span><span class="user">Hi, <?=e($u['name'])?></span></header><section class="content"><?php show_flash(); ?>
    <?php else: ?><main class="auth-wrap"><?php show_flash(); ?><?php endif;
}
function page_end(bool $app = true): void {
    if ($app && !empty($_SESSION['user_id'])) echo '</section></main>';
    else echo '</main>';
    echo '</body></html>';
}
