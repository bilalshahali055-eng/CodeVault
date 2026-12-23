<?php
require __DIR__.'/includes/bootstrap.php'; require __DIR__.'/includes/layout.php'; require_login();
$errors=[];
if(is_post()){
    verify_csrf(); $action=$_POST['action']??''; $id=(int)($_POST['id']??0); $name=trim((string)($_POST['name']??''));
    if(in_array($action,['edit','delete'],true) && !query('SELECT id FROM categories WHERE id=? AND user_id=?',[$id,uid()])->fetch()) $errors[]='Category not found.';
    if(in_array($action,['add','edit'],true) && ($name===''||length($name)>60)) $errors[]='Enter a category name of 1–60 characters.';
    if(!$errors){
        try {
            if($action==='add'){query('INSERT INTO categories (user_id,name) VALUES (?,?)',[uid(),$name]);flash('Category created.');}
            elseif($action==='edit'){query('UPDATE categories SET name=? WHERE id=? AND user_id=?',[$name,$id,uid()]);flash('Category renamed.');}
            elseif($action==='delete'){query('DELETE FROM categories WHERE id=? AND user_id=?',[$id,uid()]);flash('Category deleted. Its snippets are now uncategorized.');}
            else {http_response_code(400);exit('Unknown action.');}
            redirect('categories.php');
        } catch(PDOException $e){if($e->getCode()==='23000') $errors[]='That category already exists.'; else throw $e;}
    }
}
$items=query('SELECT c.id,c.name,COUNT(s.id) AS total FROM categories c LEFT JOIN snippets s ON s.category_id=c.id AND s.user_id=c.user_id WHERE c.user_id=? GROUP BY c.id,c.name ORDER BY c.name',[uid()])->fetchAll();
page_start('Categories','categories.php'); head_section('Categories','Keep related snippets in neatly organized collections.');errors($errors);
?>
<div class="panel category-create"><h2>New category</h2><form method="post" class="inline-form"><?=csrf_field()?><input type="hidden" name="action" value="add"><input name="name" placeholder="e.g. Web development" maxlength="60" required aria-label="New category name"><button class="button primary"><?=icon('plus')?> Create category</button></form></div>
<div class="section-head"><h2>Your collections</h2><span class="muted"><?=count($items)?> categories</span></div>
<?php if(!$items):?><div class="empty-state"><h3>No categories yet</h3><p>Create your first category above.</p></div><?php else:?>
<div class="category-grid"><?php foreach($items as $c):?><article class="panel category-card"><div class="category-top"><span class="stat-icon"><?=icon('folder')?></span><span class="muted"><?=e($c['total'])?> snippets</span></div><h3><?=e($c['name'])?></h3><a class="inline-link" href="snippets.php?category=<?=e($c['id'])?>">Browse collection <?=icon('arrow')?></a><details><summary>Manage category</summary><form class="inline-form" method="post"><?=csrf_field()?><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?=e($c['id'])?>"><input name="name" maxlength="60" required aria-label="Category name" value="<?=e($c['name'])?>"><button class="button secondary small">Rename</button></form><form method="post" data-confirm="Delete this category? Its snippets will be kept."><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=e($c['id'])?>"><button class="button danger small"><?=icon('trash')?> Delete category</button></form></details></article><?php endforeach;?></div>
<?php endif; page_end();?>
