<?php
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/includes/functions.php';
if(current_user()){header('Location:index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $s=$pdo->prepare("SELECT * FROM users WHERE username=? AND status_akun='aktif' LIMIT 1");
  $s->execute([trim($_POST['username']??'')]);$u=$s->fetch();
  if($u && password_verify($_POST['password']??'',$u['password'])){
    session_regenerate_id(true);
    $_SESSION['user']=['id_user'=>$u['id_user'],'name'=>$u['nama_lengkap'],'username'=>$u['username'],'role'=>$u['role']];
    header('Location:index.php');exit;
  } $error='Username atau password salah, atau akun tidak aktif.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login CRN HRMS</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head><body class="login-page"><div class="login-card">
<div class="login-logo"><span class="brand-mark">CRN</span><div><b style="color:#172b4d;font-family:Manrope">CRN HRMS</b><small class="d-block text-secondary">People Management System</small></div></div>
<h1>Selamat datang</h1><p>Masuk untuk mengakses sistem informasi sumber daya manusia.</p>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<form method="post"><div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required autocomplete="username"></div><div class="mb-4"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required autocomplete="current-password"></div><button class="btn btn-primary w-100 py-2">Masuk ke Sistem</button></form>
<div class="login-note"><b>Akun demo</b><br>Admin HR: adminhr / admin123<br>Manajer: manajer / manager123<br>Direktur: direktur / director123</div>
</div></body></html>
