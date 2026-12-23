<?php
require __DIR__.'/includes/bootstrap.php'; require __DIR__.'/includes/layout.php'; require_login();
$id=(int)($_GET['id']??0); $data=snippet($id); $errors=[];
if(is_post()){
    verify_csrf(); $data=snippet_input(); $errors=validate_snippet($data);
    if(!$errors){
        query('UPDATE snippets SET title=?,language=?,category_id=?,description=?,code=? WHERE id=? AND user_id=?',[$data['title'],$data['language'],$data['category_id'],$data['description'],$data['code'],$id,uid()]);
        flash('Snippet updated.'); redirect('snippet.php?id='.$id);
    }
}
page_start('Edit snippet','snippets.php'); head_section('Edit snippet','Refine your code and keep your library up to date.'); snippet_form($data,$errors,'Save changes'); page_end();
