<?php
session_start();

// Hardcoded credentials
$adminUser = "admin";
$adminPass = "admin123"; // change this

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $adminUser && $password === $adminPass) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_user'] = $username;
        header("Location: admin.php"); // redirect to admin dashboard
        exit();
    } else {
        $message = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<style>
body{font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh; background:#0f2027; color:#fff}
.login-box{background:rgba(0,0,0,0.6); padding:20px; border-radius:10px; width:300px;}
input{width:100%; margin-bottom:10px; padding:8px; border-radius:5px; border:none;}
button{width:100%; padding:8px; border:none; border-radius:5px; background:#00ffff; color:#000; font-weight:bold; cursor:pointer;}
.error{color:#ff6b6b; margin-bottom:10px;}
</style>
</head>
<body>
<div class="login-box">
<h2>Admin Login</h2>
<?php if($message) echo "<div class='error'>$message</div>"; ?>
<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
</div>
</body>
</html>
