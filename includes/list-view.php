<?php
require_login();
handle_snippet_action();
$q=trim((string)($_GET['q']??''));
$lang=(string)($_GET['language']??'');
$category=(int)($_GET['category']??0);
$sort=(string)($_GET['sort']??'recent');
$where=['s.user_id=?']; $params=[uid()];
if($onlyFavorites) $where[]='s.favorite=1';
if($q!==''){ $where[]='(s.title LIKE ? OR s.description LIKE ? OR s.code LIKE ?)'; $term='%'.$q.'%'; array_push($params,$term,$term,$term); }
if(in_array($lang,languages(),true)){ $where[]='s.language=?'; $params[]=$lang; }
if($category){ $where[]='s.category_id=?'; $params[]=$category; }
$order = ['recent'=>'s.updated_at DESC,s.id DESC','oldest'=>'s.created_at ASC,s.id ASC','name'=>'s.title ASC,s.id ASC'][$sort] ?? 's.updated_at DESC,s.id DESC';
$items=query('SELECT s.*,c.name AS category FROM snippets s LEFT JOIN categories c ON c.id=s.category_id AND c.user_id=s.user_id WHERE '.implode(' AND ',$where).' ORDER BY '.$order,$params)->fetchAll();
$back=$onlyFavorites?'favorites.php':'snippets.php';
page_start($onlyFavorites?'Favorites':'All snippets',$back);
head_section($onlyFavorites?'Favorites':'All snippets',$onlyFavorites?'Your most useful code, always within reach.':'Search, organize and reuse your saved code.','<a href="add.php" class="button primary">'.icon('plus').' New snippet</a>');
?>
<form action="<?=e($back)?>" method="get" class="filter-bar">
<div class="filter-search"><?=icon('search')?><input type="search" name="q" placeholder="Search title, description or code…" value="<?=e($q)?>"></div>
<select name="language" aria-label="Filter by language"><option value="">All languages</option><?php foreach(languages() as $l):?><option value="<?=e($l)?>" <?=$lang===$l?'selected':''?>><?=e($l)?></option><?php endforeach;?></select>
<select name="category" aria-label="Filter by category"><option value="0">All categories</option><?php foreach(categories() as $c):?><option value="<?=e($c['id'])?>" <?=$category===(int)$c['id']?'selected':''?>><?=e($c['name'])?></option><?php endforeach;?></select>
<select name="sort" aria-label="Sort snippets"><option value="recent" <?=$sort==='recent'?'selected':''?>>Recently updated</option><option value="oldest" <?=$sort==='oldest'?'selected':''?>>Oldest first</option><option value="name" <?=$sort==='name'?'selected':''?>>A–Z</option></select>
<button class="button secondary" type="submit">Filter</button><a class="clear-link" href="<?=e($back)?>">Reset</a>
</form>
<div class="results-count"><?=count($items)?> <?=count($items)===1?'snippet':'snippets'?></div>
<?php if($items):?><div class="snippet-grid"><?php foreach($items as $s) card_snippet($s,$back);?></div><?php else: empty_state($onlyFavorites?'No matching favorites':'No matching snippets',$onlyFavorites?'snippets.php':(($q||$lang||$category)?'snippets.php':'add.php'),$onlyFavorites||$q||$lang||$category?'Browse all snippets':'Create a snippet');endif;?>
<?php page_end();?>
