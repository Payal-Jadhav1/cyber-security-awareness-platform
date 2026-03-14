<?php

$host="localhost";
$user="root";
$password="";
$db="cyber_awareness";

$conn=mysqli_connect($host,$user,$password,$db);

if(!$conn)
{
die("Database connection failed");
}

?>