<?php
require_once __DIR__.'/config/database.php';
$demo=[
 ['Administrator HR','adminhr','admin123','admin_hr'],
 ['Manajer Operasional','manajer','manager123','manajer'],
 ['Direktur Utama','direktur','director123','direktur']
];
foreach($demo as $u){
 $s=$pdo->prepare("SELECT id_user FROM users WHERE username=?");$s->execute([$u[1]]);
 if(!$s->fetch()){
  $i=$pdo->prepare("INSERT INTO users(nama_lengkap,username,password,role,status_akun) VALUES(?,?,?,?, 'aktif')");
  $i->execute([$u[0],$u[1],password_hash($u[2],PASSWORD_DEFAULT),$u[3]]);
 }
}
echo '<h2>Setup CRN HRMS berhasil.</h2><p>Akun demo telah dibuat jika belum ada.</p><p><a href="login.php">Buka login</a></p><b>Hapus setup.php setelah proses selesai.</b>';
