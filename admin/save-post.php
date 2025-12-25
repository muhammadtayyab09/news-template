<?php



// Collect POST data
if($_SERVER['REQUEST_METHOD'] == 'POST'){
if(empty($_POST['post_title'])){
    echo "title is required";
}else{
    $title = input_test($_title);
    if(!preg_match("/^[a-zA-Z-' ]*$/",$title)){
        echo "white space and sapce allowed";
    }
}
$description = $_POST['postdesc'];
$category = $_POST['category'];
$author = $_SESSION['user_id'];

// Escape data for SQL safety
$tittle = mysqli_real_escape_string($conn, $tittle);
$description = mysqli_real_escape_string($conn, $description);
$category = mysqli_real_escape_string($conn, $category);
$file_name = mysqli_real_escape_string($conn, $file_name);

// Insert post into database

}

?>
