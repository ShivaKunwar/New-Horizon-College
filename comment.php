<?php

$connect = mysqli_connect('localhost','root','','people');

$username=$_POST['comments'];


mysqli_query($connect,"INSERT INTO feedback (comments) VALUES ('$comments')");


?>