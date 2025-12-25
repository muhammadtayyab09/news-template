<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "news-site";

$conn = mysqli_connect($servername, $username , $password , $database);
if(!$conn ){
  die( "you are not connected with database" . mysqli_connect_error());
}
else{
//     echo "you are successfully connected with database.";
}
?>