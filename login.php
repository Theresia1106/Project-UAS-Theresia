<?php

session_start();

require_once '../config/koneksi.php';

if(isset($_POST['login'])){

$user=$_POST['username'];

$pass=md5($_POST['password']);

$cek=mysqli_query(
$conn,
"SELECT * FROM admin
WHERE username='$user'
AND password='$pass'"
);

if(mysqli_num_rows($cek)>0){

$_SESSION['login']=true;

header("Location: dashboard.php");

}else{

echo "Login Gagal";

}

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#4facfe,#00f2fe);
}

.login-box{
    width:400px;
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.login-box h2{
    text-align:center;
    color:#333;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:15px;
}

.form-group input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    transition:.3s;
}

.form-group input:focus{
    border-color:#4facfe;
    box-shadow:0 0 5px rgba(79,172,254,.5);
}

.btn-login{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#4facfe;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:.3s;
}

.btn-login:hover{
    background:#2196f3;
}

.error{
    background:#ffebee;
    color:#c62828;
    padding:10px;
    border-radius:5px;
    margin-bottom:15px;
    text-align:center;
}

.footer{
    text-align:center;
    margin-top:15px;
    color:#777;
    font-size:14px;
}

</style>

</head>
<body>

<div class="login-box">

    <h2>Login Admin</h2>

    <?php if(isset($error)){ ?>
        <div class="error">
            <?= $error ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="form-group">
            <input
                type="text"
                name="username"
                placeholder="Masukkan Username"
                required>
        </div>

        <div class="form-group">
            <input
                type="password"
                name="password"
                placeholder="Masukkan Password"
                required>
        </div>

        <button
            type="submit"
            name="login"
            class="btn-login">
            Login
        </button>

    </form>

    <div class="footer">
        Sistem Polling Online
    </div>

</div>

</body>
</html>