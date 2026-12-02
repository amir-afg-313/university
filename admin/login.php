<?php 
session_start();
require '../config/db_connection.php';
if ($_SERVER['REQUEST_METHOD']==='POST' ){
    $email=$_POST['email'];
    $password=$_POST['password'];
   $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
 $admin = $stmt->fetch();

    if ($admin && $password==$admin['password']) {
$_SESSION['admin_logged']=true;
$_SESSION['admin_name']=$admin['name'];
header("Location:index.php");
exit;
    }
       $error='invalid email or password';

}

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo 'login';?></title>
    <link rel="stylesheet" href="assets/css/admin.css">
     <link rel="stylesheet" href="../assets/css/mediaquery.css">
    <script defer src="assets/js/app.js"></script>
</head>
<body>
  <?php include __DIR__ .'/partials/head.php';?>
<div class="login-box">
    <h1><i class="fa-solid fa-user-shield"></i>  Admin panal</h1>
    
    <form method="post">
        <label id="email"><i class="fa-solid fa-envelope"></i>  Email</label>
        <input type="email" name="email" required>
        <label id="password"><i class="fa-solid fa-lock"></i>Password</label>
        <input type="password" name="password" required>
        <button type="submit"><i class="fa-solid fa-right-to-bracket"></i>Login</button>
<?php if(!empty($error)): ?>
        <div class="error"><?php echo $error; ?></div>
        <?php endif ?>
    </form>
</div>
    
</body>
</html>