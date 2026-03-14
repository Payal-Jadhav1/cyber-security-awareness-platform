<?php
include "db.php";

$message="";
$success=false;

if(isset($_POST['register']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];

$check="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$check);

if(mysqli_num_rows($result)>0)
{
$message="Email already registered! Please login.";
}
else
{

$hashed_password=password_hash($password,PASSWORD_DEFAULT);

$sql="INSERT INTO users(name,email,password)
VALUES('$name','$email','$hashed_password')";

if(mysqli_query($conn,$sql))
{
$message="Registration Successful! Redirecting to login...";
$success=true;
}
else
{
$message="Error registering user";
}

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Registration</title>

<style>

body{
font-family:'Segoe UI',sans-serif;
margin:0;
background:#f2f4f8;
}

header{
background:#0b3d91;
color:white;
padding:20px;
text-align:center;
font-size:22px;
font-weight:bold;
}

.container{
display:flex;
justify-content:center;
align-items:center;
height:85vh;
}

.box{
background:white;
padding:35px;
width:380px;
border-radius:10px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
text-align:center;
}

.box h2{
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
font-size:14px;
}

button{
width:100%;
padding:12px;
background:#0b3d91;
color:white;
border:none;
border-radius:6px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#072a63;
}

.msg{
margin-top:10px;
color:red;
}

.success{
color:green;
}

.login-link{
margin-top:15px;
font-size:14px;
}

.login-link a{
color:#0b3d91;
font-weight:600;
text-decoration:none;
}

.login-link a:hover{
text-decoration:underline;
}

footer{
background:#0b3d91;
color:white;
text-align:center;
padding:10px;
font-size:14px;
}

</style>

<?php
if($success)
{
echo "<meta http-equiv='refresh' content='4;url=login.php'>";
}
?>

</head>

<body>

<header>
Cyber Security Awareness Platform
</header>

<div class="container">

<div class="box">

<h2>Create Account</h2>

<form method="post">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email Address" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

<p class="<?php echo $success ? 'success' : 'msg'; ?>">
<?php echo $message; ?>
</p>

<div class="login-link">
Already have an account? <a href="login.php">Login</a>
</div>

</div>

</div>

<footer>
© 2026 Cyber Security Awareness Training Platform
</footer>

</body>
</html>