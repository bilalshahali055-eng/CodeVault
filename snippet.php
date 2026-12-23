<?php
require __DIR__.'/includes/bootstrap.php'; require __DIR__.'/includes/layout.php'; require_login();
handle_snippet_action();
$id=(int)($_GET['id']??0); $s=snippet($id);
page_start('Snippet details','snippets.php');
?>
<a class="inline-link back-link" href="snippets.php">← Back to snippets</a>
<div class="page-heading"><div><span class="language detail-language" style="--lang:<?=e(lang_color($s['language']))?>"><i></i><?=e($s['language'])?></span><h1><?=e($s['title'])?></h1><p><?=e($s['description'] ?: 'No description provided.')?></p></div><div class="action-group"><form method="post"><?=csrf_field()?><input type="hidden" name="id" value="<?=e($id)?>"><input type="hidden" name="action" value="favorite"><input type="hidden" name="back" value="snippet.php?id=<?=e($id)?>"><button class="button secondary <?=$s['favorite']?'is-favorite':''?>"><?=icon('star')?> <?=$s['favorite']?'Favorited':'Favorite'?></button></form><a class="button primary" href="edit.php?id=<?=e($id)?>"><?=icon('edit')?> Edit</a></div></div>
<div class="detail-grid"><section class="panel editor-panel"><div class="panel-head"><div><h2>Source code</h2><p><?=e($s['language'])?> · <?=substr_count($s['code'],"\n")+1?> lines</p></div><button class="button secondary small" type="button" data-copy="source-code"><?=icon('copy')?> <span>Copy code</span></button></div><pre class="source-code" id="source-code" data-highlight="<?=e($s['language'])?>">
<?=e($s['code'])?></pre></section>
<aside class="panel detail-info"><h2>Details</h2><dl><dt>Category</dt><dd><?=e($s['category']??'Uncategorized')?></dd><dt>Language</dt><dd><?=e($s['language'])?></dd><dt>Created</dt><dd><?=e(date('M j, Y',strtotime($s['created_at'])))?></dd><dt>Last updated</dt><dd><?=e(date('M j, Y',strtotime($s['updated_at'])))?></dd></dl><hr><form method="post" data-confirm="Delete this snippet permanently?"><?=csrf_field()?><input type="hidden" name="id" value="<?=e($id)?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="back" value="snippets.php"><button class="button danger" type="submit"><?=icon('trash')?> Delete snippet</button></form></aside></div>
<?php page_end();?>
