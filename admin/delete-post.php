<?php
include "header.php";
include "config.php";

if($_SESSION['role'] == '0'){
    header("Location: all-posts.php");
    exit();
}

if(isset($_GET['postid'])){
    $postid = intval($_GET['postid']);

   
    $res = mysqli_query($conn, "SELECT category FROM post WHERE post_id = $postid");
    if(mysqli_num_rows($res) > 0){
        $row = mysqli_fetch_assoc($res);
        $cat_id = $row['category'];

  
        mysqli_query($conn, "DELETE FROM post WHERE post_id = $postid");

       
        mysqli_query($conn, "UPDATE category SET post = post - 1 WHERE category_id = $cat_id");
    }

    
    header("Location: post.php");
    exit();
}
?>
