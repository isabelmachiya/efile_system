<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "efile_system";

$conn = mysqli_connect("localhost", "root", "", "efile_system");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>