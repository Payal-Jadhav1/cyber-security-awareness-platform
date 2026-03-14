<?php
session_start();
include "db.php";

$message="";

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{

$user=mysqli_fetch_assoc($result);

/* verify hashed password */

if(password_verify($password,$user['password']))
{

$_SESSION['user']=$email;

header("Location: dashboard.php");
exit();

}
else
{
$message="Invalid Password";
}

}
else
{
$message="Email not found";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Login</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:white;
padding:30px;
width:350px;
border-radius:8px;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:12px;
background:#0b3d91;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#072a63;
}

.msg{
margin-top:10px;
color:red;
}

</style>

</head>

<body>

<div class="box">

<h2>User Login</h2>

<form method="post">

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

<p class="msg"><?php echo $message; ?></p>

</div>

</body>
</html>