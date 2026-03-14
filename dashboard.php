<?php
session_start();
include "db.php";

if(!isset($_SESSION['user']))
{
header("Location: login.php");
exit();
}

if(isset($_GET['attack']))
{

$user=$_SESSION['user'];
$attack=$_GET['attack'];
$result="Clicked";

$sql="INSERT INTO results(user_email,attack_type,result)
VALUES('$user','$attack','$result')";

mysqli_query($conn,$sql);

}
?>

<!DOCTYPE html>
<html>
<head>

<title>User Dashboard</title>

<style>

body{
font-family:Segoe UI;
margin:0;
background:#f2f4f8;
}

header{
background:#0b3d91;
color:white;
padding:20px;
display:flex;
justify-content:space-between;
align-items:center;
}

.container{
padding:40px;
}

.card{
background:white;
padding:25px;
margin:20px 0;
border-radius:8px;
box-shadow:0 10px 20px rgba(0,0,0,0.1);
}

button{
background:#0b3d91;
color:white;
border:none;
padding:10px 20px;
border-radius:5px;
cursor:pointer;
}

button:hover{
background:#072a63;
}

.result{
margin-top:20px;
background:#ffe3e3;
padding:15px;
border-radius:5px;
}

.logout{
color:white;
text-decoration:none;
}

</style>

</head>

<body>

<header>

<h2>Cyber Security Training Dashboard</h2>

<a class="logout" href="logout.php">Logout</a>

</header>

<div class="container">

<div class="card">

<h3>Phishing Email Simulation</h3>

<p>
You received an email saying your bank account is locked.
Click the link below to verify your account.
</p>

<button onclick="phishing()">Verify Account</button>

<div id="result"></div>

</div>

<div class="card">

<h3>Suspicious Link Test</h3>

<p>
You received a message:  
"Congratulations! You won a free iPhone. Click the link below."
</p>

<button onclick="suspicious()">Open Link</button>

<div id="result2"></div>

</div>

</div>

<script>

function phishing()
{
document.getElementById("result").innerHTML=
"<div class='result'><b>⚠ Simulated Phishing Attack!</b><br><br>Never click unknown email links. Always check the sender and website URL.</div>";
}

function suspicious()
{
document.getElementById("result2").innerHTML=
"<div class='result'><b>⚠ Suspicious Link Detected!</b><br><br>This was a simulated malicious link. Avoid clicking unknown prize links.</div>";
}

</script>

</body>
</html>