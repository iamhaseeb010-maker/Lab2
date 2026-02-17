<?php
session_start();

$email=$_POST['email'];
$password=$_POST['password'];

$users=file("users.txt");
$found=false;

foreach($users as $user){

list($name,$uemail,$upass)=explode("|",trim($user));

if($email==$uemail && $password==$upass){

$_SESSION['name']=$name;
$_SESSION['email']=$uemail;

$log=$uemail." logged in at ".date("Y-m-d H:i:s")."\n";
file_put_contents("logins.txt",$log,FILE_APPEND);

header("Location: dashboard.php");
exit();
}
}

echo "<h2 style='color:white'>Invalid Login Credentials</h2>";
?>

