<?php include "config.php";
?>
<?php
$catid = $_GET['catid'];
$sql =  "DELETE FROM `category` WHERE `category`.`category_id` = $catid";
$result = mysqli_query($conn , $sql);
if($result){
    header("Location:category.php");
    exit();
}
?>
