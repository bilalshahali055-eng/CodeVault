<?php
require __DIR__.'/includes/bootstrap.php'; require __DIR__.'/includes/layout.php';
if(uid()) redirect('index.php');
$errors=[];$name='';$email='';
if(is_post()){
    verify_csrf();$name=trim((string)($_POST['name']??''));$email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
    if($name===''||length($name)>80)$errors[]='Enter a name of 1–80 characters.';
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)||length($email)>190)$errors[]='Enter a valid email address.';
    if(strlen($password)<8||strlen($password)>72||str_contains($password,"\0"))$errors[]='Choose a password of 8–72 bytes.';
    if($password!==($_POST['confirm']??''))$errors[]='Passwords do not match.';
    if(!$errors){
        try {
            $pdo->beginTransaction();
            query('INSERT INTO users (name,email,password_hash) VALUES (?,?,?)',[$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            $newId=(int)$pdo->lastInsertId(); if(isset($_POST['samples']))seed_library($newId);
            $pdo->commit();
            session_regenerate_id(true);$_SESSION['user_id']=$newId;unset($_SESSION['csrf']);flash('Your workspace is ready.');redirect('index.php');
        } catch(PDOException $e){if($pdo->inTransaction())$pdo->rollBack();if($e->getCode()==='23000')$errors[]='This email address is already registered.';else throw $e;}
    }
}
page_start('Create account','',true);
?>
<div class="auth-card"><span class="mobile-brand">CodeVault</span><h1>Create your vault.</h1><p>Start building your personal developer library.</p><?php errors($errors);?>
<form method="post" class="stack-form"><?=csrf_field()?><label>Full name<input name="name" maxlength="80" required value="<?=e($name)?>" placeholder="Your name" autocomplete="name"></label><label>Email address<input type="email" name="email" maxlength="190" required value="<?=e($email)?>" placeholder="you@example.com" autocomplete="email"></label><label>Password<input type="password" name="password" minlength="8" maxlength="72" required placeholder="At least 8 characters" autocomplete="new-password"></label><label>Confirm password<input type="password" name="confirm" minlength="8" maxlength="72" required autocomplete="new-password" placeholder="Repeat password"></label><label class="checkbox-row"><input type="checkbox" name="samples" checked> Include four sample snippets to get started</label><button class="button primary" type="submit">Create account <?=icon('arrow')?></button></form><p class="auth-switch">Already have an account? <a href="login.php">Sign in</a></p></div>
<?php page_end(true);?>
