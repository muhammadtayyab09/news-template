<?php

include "config.php";
include "header.php";


$title = $description = "";
$category = 0;
$file_name = "";
$errors = [];

if(isset($_POST['submit'])){

if(empty($_POST['post_title'])){
    $errors['title'] = "Title is required";
}else{
    $title = trim($_POST['post_title']);
    $title = preg_replace('/\s+/', ' ', $title);

    if(preg_match('/\d/', $title)){
        $errors['title'] = "Numbers not allowed";
    }
    elseif(!preg_match('/^[a-zA-Z ]+$/', $title)){
        $errors['title'] = "Only alphabets allowed";
    }
    elseif(strlen($title) < 3 || strlen($title) > 100){
        $errors['title'] = "Title must be 3–100 characters";
    }

    $title = mysqli_real_escape_string($conn, $title);
}


if(empty($_POST['postdesc'])){
    $errors['desc'] = "Description required";
}else{
    $description = trim($_POST['postdesc']);

    if(strlen($description) < 10){
        $errors['desc'] = "Minimum 10 characters";
    }
    elseif(strlen($description) > 500){
        $errors['desc'] = "Max 500 characters";
    }

    $description = mysqli_real_escape_string($conn, $description);
}


if(empty($_POST['category'])){
    $errors['cat'] = "Select category";
}else{
    $category = (int)$_POST['category'];
}


if(empty($_FILES['fileToUpload']['name'])){
    $errors['img'] = "Image required";
}else{
    $file_name = $_FILES['fileToUpload']['name'];
    $file_tmp  = $_FILES['fileToUpload']['tmp_name'];
    $file_size = $_FILES['fileToUpload']['size'];

    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if(!in_array($ext, $allowed)){
        $errors['img'] = "Only JPG, JPEG, PNG allowed";
    }
    elseif($file_size > 2097152){
        $errors['img'] = "Image must be less than 2MB";
    }
}


if(count($errors) == 0){

    $folder = "upload/";
    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $new_name = time()."-".$file_name;
    move_uploaded_file($file_tmp, $folder.$new_name);

    $author = $_SESSION['user_id'] ?? 1;

    $sql = "INSERT INTO post(title,description,category,author,post_img)
            VALUES('$title','$description','$category','$author','$new_name')";

    if(mysqli_query($conn,$sql)){
        mysqli_query($conn,"UPDATE category SET post = post + 1 WHERE category_id='$category'");
        header("Location: post.php");
        exit();
    }else{
        echo "DB Error: ".mysqli_error($conn);
    }
} 
}
?>

<div id="admin-content">
<div class="container">
<div class="row">
<div class="col-md-12">
<h1 class="admin-heading">Add New Post</h1>
</div>

<div class="col-md-offset-3 col-md-6">
<form method="POST" enctype="multipart/form-data">

<div class="form-group">
<label>Title</label>
<input type="text" name="post_title" class="form-control" value="<?= $title ?>">
<span class="text-danger"><?= $errors['title'] ?? '' ?></span>
</div>

<div class="form-group">
<label>Description</label>
<textarea name="postdesc" class="form-control"><?= $description ?></textarea>
<span class="text-danger"><?= $errors['desc'] ?? '' ?></span>
</div>

<div class="form-group">
<label>Category</label>
<select name="category" class="form-control">
<option value="">Select Category</option>
<?php
$q = mysqli_query($conn,"SELECT * FROM category");
while($row = mysqli_fetch_assoc($q)){
$sel = ($category == $row['category_id']) ? "selected" : "";
echo "<option value='{$row['category_id']}' $sel>{$row['category_name']}</option>";
}
?>
</select>
<span class="text-danger"><?= $errors['cat'] ?? '' ?></span>
</div>

<div class="form-group">
<label>Post Image</label>
<input type="file" name="fileToUpload">
<span class="text-danger"><?= $errors['img'] ?? '' ?></span>
</div>

<input type="submit" name="submit" class="btn btn-primary" value="Save Post">

</form>
</div>
</div>
</div>
</div>

<?php include "footer.php"; ?>
