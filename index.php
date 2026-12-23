<?php
require __DIR__.'/includes/bootstrap.php';
require __DIR__.'/includes/layout.php';
require_login();
handle_snippet_action();
$user = current_user();
$stats = query('SELECT COUNT(*) AS total, COALESCE(SUM(favorite),0) AS favorites, COUNT(DISTINCT language) AS languages FROM snippets WHERE user_id=?',[uid()])->fetch();
$catCount = query('SELECT COUNT(*) FROM categories WHERE user_id=?',[uid()])->fetchColumn();
$recent = query('SELECT s.*,c.name AS category FROM snippets s LEFT JOIN categories c ON c.id=s.category_id AND c.user_id=s.user_id WHERE s.user_id=? ORDER BY s.updated_at DESC,s.id DESC LIMIT 6',[uid()])->fetchAll();
$breakdown = query('SELECT language,COUNT(*) AS count FROM snippets WHERE user_id=? GROUP BY language ORDER BY count DESC,language LIMIT 6',[uid()])->fetchAll();
page_start('Dashboard','index.php');
?>
<div class="welcome"><div><div class="eyebrow"><span class="status-dot"></span> YOUR PERSONAL CODE VAULT</div><h1>Welcome back, <?=e(explode(' ',$user['name'])[0])?>.</h1><p>Save what works. Find it fast. Build something better.</p><a class="button primary" href="add.php"><?=icon('plus')?> Create snippet</a></div><div class="hero-art" aria-hidden="true"><div class="hero-terminal"><div class="terminal-head"><i></i><i></i><i></i><span>workspace.js</span></div><pre><span class="code-muted">// Your next great idea</span>
<span class="code-accent">const</span> codeVault = {
  organize: <span class="code-green">true</span>,
  create: <span class="code-green">true</span>,
  repeat: <span class="code-green">true</span>
};</pre></div></div></div>
<div class="stats-grid">
<?php foreach([['Total snippets',$stats['total'],'code','snippets.php'],['Favorites',$stats['favorites'],'star','favorites.php'],['Categories',$catCount,'folder','categories.php'],['Languages',$stats['languages'],'logo','snippets.php']] as $stat): ?>
<a class="stat-card" href="<?=$stat[3]?>"><div class="stat-top"><span><?=$stat[0]?></span><span class="stat-icon"><?=icon($stat[2])?></span></div><strong><?=e($stat[1])?></strong></a>
<?php endforeach; ?>
</div>
<section class="section"><div class="section-head"><div><h2>Recent snippets</h2><p>Pick up where you left off.</p></div><a href="snippets.php" class="inline-link">View all <?=icon('arrow')?></a></div>
<?php if($recent): ?><div class="snippet-grid"><?php foreach($recent as $s) card_snippet($s,'index.php'); ?></div><?php else: empty_state('Your library is empty'); endif;?>
</section>
<section class="panel language-panel"><div class="section-head"><div><h2>Language overview</h2><p>A snapshot of your library by language.</p></div></div><?php if(!$breakdown): ?><p class="muted">Add snippets to see your language breakdown.</p><?php endif; ?>
<?php foreach($breakdown as $b): ?><div class="bar-row"><span class="language" style="--lang:<?=e(lang_color($b['language']))?>"><i></i><?=e($b['language'])?></span><div class="bar-track"><div class="bar-fill" style="width:<?=round(100*$b['count']/max(1,$stats['total']))?>%;background:<?=e(lang_color($b['language']))?>"></div></div><strong><?=e($b['count'])?></strong></div><?php endforeach; ?>
</section>
<?php page_end();?>
