<?php
require __DIR__.'/includes/bootstrap.php'; require __DIR__.'/includes/layout.php';
if(uid()) redirect('index.php');
$errors=[];$email='';
if(is_post()){
    verify_csrf(); $email=trim((string)($_POST['email']??''));$password=(string)($_POST['password']??'');
    $user=query('SELECT id,password_hash FROM users WHERE email=?',[$email])->fetch();
    if($user && password_verify($password,$user['password_hash'])){
        session_regenerate_id(true); $_SESSION['user_id']=(int)$user['id']; unset($_SESSION['csrf']);redirect('index.php');
    }
    $errors[]='Email or password is incorrect.';
}
page_start('Sign in','',true);
?>
<div class="auth-card"><span class="mobile-brand">CodeVault</span><h1>Welcome back.</h1><p>Sign in to access your private code library.</p><?php errors($errors);?>
<form method="post" class="stack-form"><?=csrf_field()?><label>Email address<input type="email" name="email" value="<?=e($email)?>" placeholder="you@example.com" required autocomplete="email"></label><label>Password<input type="password" name="password" required autocomplete="current-password" placeholder="Your password"></label><button class="button primary" type="submit">Sign in <?=icon('arrow')?></button></form><p class="auth-switch">New to CodeVault? <a href="register.php">Create an account</a></p></div>
<?php page_end(true); ?>
