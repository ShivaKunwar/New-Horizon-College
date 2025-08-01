<?php

$connect = mysqli_connect('localhost','root','','black');

$username=$_POST['username'];
$password=$_POST['password'];


mysqli_query($connect,"INSERT INTO  brown(username,password) VALUES ('$username', '$password' )");


?>