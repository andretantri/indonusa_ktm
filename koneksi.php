<?php

$hostname_conf = "116.206.197.228";
$database_conf = "siakaddb";
$username_conf = "uti-check";
$password_conf = "asd";

/*
$hostname_conf = "localhost";
$database_conf = "siakaddb2";
$username_conf = "root";
$password_conf = "";
*/

$connection = mysqli_connect($hostname_conf,$username_conf,$password_conf,$database_conf);
$base_url="http://localhost/presensiv2";
?>