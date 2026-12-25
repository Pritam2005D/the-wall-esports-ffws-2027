<?php
session_start();
$base='../';
if(isset($_SESSION['admin_id'])){header('Location: dashboard.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  require_once __DIR__.'/../config/db.php';
  $username=trim($_POST['username']??'');$password=$_POST['password']??'';
  try{
    $stmt=db()->prepare("SELECT id,username,password_hash,display_name FROM admins WHERE username=?");
    $stmt->execute([$username]);$admin=$stmt->fetch();
    if($admin&&password_verify($password,$admin['password_hash'])){
      session_regenerate_id(true);$_SESSION['admin_id']=$admin['id'];$_SESSION['admin_name']=$admin['display_name'];
      header('Location: dashboard.php');exit;
    }else{$error='INVALID CONTROL ROOM CREDENTIALS';}
  }catch(Throwable $e){$error='Database unavailable // Import database.sql';}
}
$page='admin';
require __DIR__.'/../includes/header.php';
?>
<div class="login-wrap"><section class="glass-card login-card">
  <p class="eyebrow">Restricted // TWE Control</p><h1>Admin Control Room</h1>
  <?php if($error): ?><p style="color:var(--crimson)"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post">
    <div class="field"><label>Operator ID</label><input name="username" autocomplete="username" required></div>
    <div class="field" style="margin-top:14px"><label>Passcode</label><input name="password" type="password" autocomplete="current-password" required></div>
    <button class="btn" style="width:100%;margin-top:18px" type="submit">ENTER CONTROL ROOM</button>
  </form>
</section></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
