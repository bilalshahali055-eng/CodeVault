<?php
require __DIR__.'/includes/bootstrap.php'; require __DIR__.'/includes/layout.php'; require_login();
$user=current_user();$errors=[];
if(is_post()){
    verify_csrf();$action=$_POST['action']??'';
    if($action==='profile'){
        $name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));
        if($name===''||length($name)>80)$errors[]='Enter a name of 1–80 characters.';
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)||length($email)>190)$errors[]='Enter a valid email.';
        if(!$errors){try{query('UPDATE users SET name=?,email=? WHERE id=?',[$name,$email,uid()]);flash('Profile updated.');redirect('profile.php');}catch(PDOException $e){if($e->getCode()==='23000')$errors[]='This email is already in use.';else throw $e;}}
    }elseif($action==='password'){
        $current=(string)($_POST['current']??'');$new=(string)($_POST['new']??'');$hash=query('SELECT password_hash FROM users WHERE id=?',[uid()])->fetchColumn();
        if(!password_verify($current,$hash))$errors[]='Your current password is incorrect.';
        if(strlen($new)<8||strlen($new)>72||str_contains($new,"\0"))$errors[]='Choose a password of 8–72 bytes.';
        if($new!==($_POST['confirm']??''))$errors[]='Passwords do not match.';
        if(!$errors){query('UPDATE users SET password_hash=? WHERE id=?',[password_hash($new,PASSWORD_DEFAULT),uid()]);session_regenerate_id(true);flash('Password changed.');redirect('profile.php');}
    }else{http_response_code(400);exit('Unknown action.');}
}
page_start('Account','profile.php');head_section('Account settings','Manage your profile and password.');errors($errors);
?>
<div class="profile-hero panel"><span class="avatar large"><?=e(strtoupper(substr($user['name'],0,1)))?></span><div><h2><?=e($user['name'])?></h2><p><?=e($user['email'])?> · Member since <?=e(date('M Y',strtotime($user['created_at'])))?></p></div></div>
<div class="settings-grid"><section class="panel form-panel"><h2>Personal information</h2><form method="post" class="stack-form"><?=csrf_field()?><input type="hidden" name="action" value="profile"><label>Full name<input name="name" required maxlength="80" value="<?=e($user['name'])?>"></label><label>Email<input type="email" name="email" required maxlength="190" value="<?=e($user['email'])?>"></label><button class="button primary" type="submit">Save profile</button></form></section>
<section class="panel form-panel"><h2>Change password</h2><form class="stack-form" method="post"><?=csrf_field()?><input type="hidden" name="action" value="password"><label>Current password<input type="password" name="current" required autocomplete="current-password"></label><label>New password<input type="password" name="new" minlength="8" maxlength="72" required autocomplete="new-password"></label><label>Confirm password<input type="password" name="confirm" minlength="8" maxlength="72" required autocomplete="new-password"></label><button class="button primary" type="submit">Update password</button></form></section></div>
<?php page_end();?>
