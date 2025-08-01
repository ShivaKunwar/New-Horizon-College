<?php

$connect = mysqli_connect('localhost','root','','c');

$username=$_POST['cardnumber'];
$cardnumber=$_POST['cardholder'];
$expirationdate=$_POST['expirationmonth'];
$expirationdate=$_POST['expirationyear'];
$cvv=$_POST['cvv'];


mysqli_query($connect,"INSERT INTO  payment (cardnumber,cardholder,expirationmonth,expirationyear,cvv) VALUES ('$cardnumber', '$cardholder', '$expirationmonth','$expirationyear', '$cvv')");


?>