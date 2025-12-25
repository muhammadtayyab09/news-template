<?php include "config.php";
if($_SESSION['role'] == '0'){
  header("Location:post.php");
  exit();
}
?>
<?php
$userid = $_GET['userid'];
$sql =  "DELETE FROM `user` WHERE `user`.`user_id` = $userid";
$result = mysqli_query($conn , $sql);
if($result){
    header("Location:users.php");
    exit();
}
?>