<?php
require __DIR__.'/includes/bootstrap.php'; require __DIR__.'/includes/layout.php'; require_login();
$data=['title'=>'','language'=>'JavaScript','category_id'=>null,'description'=>'','code'=>'']; $errors=[];
if(is_post()){
    verify_csrf(); $data=snippet_input(); $errors=validate_snippet($data);
    if(!$errors){
        query('INSERT INTO snippets (user_id,title,language,category_id,description,code) VALUES (?,?,?,?,?,?)',[uid(),$data['title'],$data['language'],$data['category_id'],$data['description'],$data['code']]);
        flash('Snippet created successfully.'); redirect('snippet.php?id='.$pdo->lastInsertId());
    }
}
page_start('New snippet','snippets.php');
head_section('Create a snippet','Store reusable code in your personal library.');
snippet_form($data,$errors,'Save snippet'); page_end();
