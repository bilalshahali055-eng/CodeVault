<?php
function icon(string $key): string {
    $paths = [
        'logo'=>'<path d="m8 6-6 6 6 6m8-12 6 6-6 6m-2-15-4 18"/>',
        'dashboard'=>'<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'code'=>'<path d="m8 6-6 6 6 6m8-12 6 6-6 6"/>', 'star'=>'<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9Z"/>',
        'folder'=>'<path d="M3 7a2 2 0 0 1 2-2h5l2 2h7a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z"/>',
        'user'=>'<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
        'plus'=>'<path d="M12 5v14M5 12h14"/>', 'search'=>'<circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/>',
        'logout'=>'<path d="M10 17l5-5-5-5m5 5H3m10-8h6a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/>',
        'copy'=>'<rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/>',
        'arrow'=>'<path d="M4 12h15m-6-6 6 6-6 6"/>', 'edit'=>'<path d="m13 6 5 5M4 20l5-1L21 7l-5-5L4 14Z"/>',
        'trash'=>'<path d="M4 7h16M9 7V4h6v3m3 0-1 14H7L6 7m4 3v7m4-7v7"/>',
        'sun'=>'<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/>',
        'menu'=>'<path d="M4 6h16M4 12h16M4 18h16"/>', 'check'=>'<path d="m5 12 5 5L20 7"/>'
    ];
    return '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$paths[$key].'</svg>';
}
function page_start(string $title, string $active='', bool $auth=false): void {
    $user = $auth ? null : current_user();
    $nav = ['index.php'=>['Dashboard','dashboard'],'snippets.php'=>['All snippets','code'],'favorites.php'=>['Favorites','star'],'categories.php'=>['Categories','folder'],'profile.php'=>['Account','user']];
    ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=e($title)?> · CodeVault</title>
<script>try{document.documentElement.dataset.theme=localStorage.getItem('cv-theme')||'dark'}catch(e){}</script>
<link rel="stylesheet" href="assets/style.css">
<script defer src="assets/app.js"></script>
</head>
<body class="<?=$auth?'auth-body':'app-body'?>">
<?php if($auth): ?>
<div class="auth-layout"><section class="auth-brand">
<a class="brand" href="login.php"><span class="brand-icon"><?=icon('logo')?></span> Code<span>Vault</span></a>
<div class="auth-art"><div class="terminal-head"><i></i><i></i><i></i><span>vault.js</span></div><pre><span class="code-muted">// Your knowledge, organized.</span>
<span class="code-accent">const</span> vault = {
  snippets: [],
  creativity: <span class="code-green">true</span>,
  limit: <span class="code-green">Infinity</span>
};

<span class="code-accent">await</span> vault.build();</pre></div>
<h2>Keep the code<br>that matters.</h2><p>A private workspace for your best ideas, reusable snippets and everyday developer tools.</p>
</section><main class="auth-main">
<?php else: ?>
<aside class="sidebar" id="sidebar">
<a class="brand" href="index.php"><span class="brand-icon"><?=icon('logo')?></span> Code<span>Vault</span></a>
<div class="nav-label">WORKSPACE</div>
<nav><?php foreach($nav as $url=>$n): ?><a class="nav-link <?=$active===$url?'active':''?>" href="<?=$url?>" <?=$active===$url?'aria-current="page"':''?>><?=icon($n[1])?><span><?=e($n[0])?></span></a><?php endforeach; ?></nav>
<div class="sidebar-bottom">
<div class="workspace-status"><span class="status-dot"></span> Private workspace</div>
<a class="account-mini" href="profile.php"><span class="avatar"><?=e(strtoupper(substr($user['name'],0,1)))?></span><span class="account-text"><strong><?=e($user['name'])?></strong><small>Developer</small></span></a>
<form method="post" action="logout.php"><?=csrf_field()?><button class="nav-link logout" type="submit"><?=icon('logout')?> Sign out</button></form>
</div>
</aside>
<div class="app-content"><header class="topbar">
<div class="topbar-left"><button class="icon-btn mobile-menu" type="button" aria-label="Toggle menu" data-menu><?=icon('menu')?></button><span class="breadcrumb">Workspace <span>/</span> <?=e($title)?></span></div>
<div class="topbar-right"><form class="top-search" action="snippets.php" method="get"><?=icon('search')?><input name="q" placeholder="Search snippets" aria-label="Search snippets"></form><button class="icon-btn" type="button" data-theme-toggle aria-label="Toggle color theme"><?=icon('sun')?></button><a class="button primary small" href="add.php"><?=icon('plus')?> New snippet</a></div>
</header><main class="main">
<?php endif; ?>
<?php if(isset($_SESSION['flash'])): ?><div class="flash" role="status"><?=icon('check')?> <?=e($_SESSION['flash'])?></div><?php unset($_SESSION['flash']); endif; ?>
<?php
}
function page_end(bool $auth=false): void { echo '</main>'.($auth?'</div>':'</div>').'</body></html>'; }
function errors(array $errors): void { if($errors){ echo '<div class="alert" role="alert"><ul>'; foreach($errors as $error) echo '<li>'.e($error).'</li>'; echo '</ul></div>'; } }
function head_section(string $heading, string $sub='', string $action=''): void { ?>
<div class="page-heading"><div><h1><?=e($heading)?></h1><?php if($sub): ?><p><?=e($sub)?></p><?php endif;?></div><?=$action?></div>
<?php }
function card_snippet(array $s, string $back): void { ?>
<article class="snippet-card">
<div class="card-top"><span class="language" style="--lang:<?=e(lang_color($s['language']))?>"><i></i><?=e($s['language'])?></span><form method="post"><?=csrf_field()?><input type="hidden" name="action" value="favorite"><input type="hidden" name="id" value="<?=e($s['id'])?>"><input type="hidden" name="back" value="<?=e($back)?>"><button class="icon-btn star <?=$s['favorite']?'is-favorite':''?>" type="submit" title="<?=$s['favorite']?'Remove from favorites':'Add to favorites'?>" aria-label="<?=$s['favorite']?'Remove from favorites':'Add to favorites'?>"><?=icon('star')?></button></form></div>
<a class="snippet-title" href="snippet.php?id=<?=e($s['id'])?>"><?=e($s['title'])?></a>
<p class="snippet-desc"><?=e($s['description'] ?: 'No description provided.')?></p>
<pre class="code-preview" data-highlight="<?=e($s['language'])?>"><?=e(preview_code($s['code']))?></pre>
<div class="card-bottom"><span><?=icon('folder')?> <?=e($s['category'] ?? 'Uncategorized')?></span><a href="snippet.php?id=<?=e($s['id'])?>" class="inline-link">View <?=icon('arrow')?></a></div>
</article>
<?php }
function empty_state(string $message, string $link='add.php', string $label='Create a snippet'): void { ?>
<div class="empty-state"><span class="empty-icon"><?=icon('code')?></span><h3><?=e($message)?></h3><a class="button secondary" href="<?=e($link)?>"><?=e($label)?></a></div>
<?php }
function snippet_form(array $data, array $errors, string $button): void { errors($errors); ?>
<form class="editor-form" method="post"><?=csrf_field()?>
<div class="panel form-panel"><div class="form-grid">
<label>Snippet title<input name="title" maxlength="120" required placeholder="e.g. Fetch API helper" value="<?=e($data['title'])?>"></label>
<label>Language<select name="language" required><?php foreach(languages() as $lang): ?><option <?=$data['language']===$lang?'selected':''?>><?=e($lang)?></option><?php endforeach;?></select></label>
<label>Category<select name="category_id"><option value="0">Uncategorized</option><?php foreach(categories() as $c): ?><option value="<?=e($c['id'])?>" <?=(int)$data['category_id']===(int)$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select></label>
<label>Description<input name="description" maxlength="500" placeholder="What does this code do?" value="<?=e($data['description'])?>"></label>
</div></div>
<div class="panel editor-panel"><div class="panel-head"><div><h2>Source code</h2><p>Use Tab to indent. Code is saved as text, not executed.</p></div><span class="code-counter" id="code-count"></span></div><textarea class="code-input" id="code-input" name="code" spellcheck="false" required maxlength="100000" placeholder="// Paste or write your code here">
<?=e($data['code'])?></textarea></div>
<div class="form-actions"><a class="button secondary" href="snippets.php">Cancel</a><button class="button primary" type="submit"><?=icon('check')?> <?=e($button)?></button></div>
</form>
<?php }
