<?php

$connect = mysqli_connect('localhost','root','','payment');

$username=$_POST['username'];
$cardnumber=$_POST['cardnumber'];
$expirationdate=$_POST['expirationdate'];
$amount=$_POST['amount'];


mysqli_query($connect,"INSERT INTO  com(username,cardnumber,expirationdate,amount) VALUES ('$username', '$cardnumber', '$expirationdate', '$amount')");


?>