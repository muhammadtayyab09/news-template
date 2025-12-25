<?php
include "config.php";
include "header.php";


$post_id = isset($_GET['postid']) ? (int)$_GET['postid'] : 0;
$errors  = [];
$success = "";


$post_sql = "SELECT * FROM post WHERE post_id = $post_id";
$post_result = mysqli_query($conn, $post_sql);

if(mysqli_num_rows($post_result) == 0){
    die("Post nahi mila");
}
$post = mysqli_fetch_assoc($post_result);


$cat_sql = "SELECT * FROM category";
$cat_result = mysqli_query($conn, $cat_sql);


if(isset($_POST['submit'])){

    $title = mysqli_real_escape_string($conn, trim($_POST['post_title']));
    $desc  = mysqli_real_escape_string($conn, trim($_POST['postdesc']));
    $cat   = (int)$_POST['category'];

    if(empty($title)) $errors[] = "Title required hai";
    if(empty($desc))  $errors[] = "Description required hai";
    if(empty($cat))   $errors[] = "Category select karo";

    /* IMAGE UPDATE */
    if(!empty($_FILES['fileToUpload']['name'])){
        $img_name = time().'_'.$_FILES['fileToUpload']['name'];
        $img_tmp  = $_FILES['fileToUpload']['tmp_name'];
        move_uploaded_file($img_tmp, "upload/".$img_name);
    } else {
        $img_name = $post['post_img'];
    }

    /* UPDATE QUERY */
    if(empty($errors)){
        $update = "UPDATE post SET
                    title       = '$title',
                    description = '$desc',
                    category    = $cat,
                    post_img    = '$img_name'
                   WHERE post_id = $post_id";

        if(mysqli_query($conn, $update)){
            $success = "Post successfully update ho gaya";
            header("Location: post.php"); exit;
        } else {
            $errors[] = "Database update failed";
        }
    }
}
?>

<div id="admin-content">
  <div class="container">

    <div class="row">
      <div class="col-md-10">
        <h1 class="admin-heading">Update Post</h1>
      </div>
    </div>

    <div class="row">
      <div class="col-md-10">

        <!-- MESSAGES -->
        <?php
        foreach($errors as $e){
            echo "<div class='alert alert-danger'>$e</div>";
        }
        if($success){
            echo "<div class='alert alert-success'>$success</div>";
        }
        ?>

        <!-- FORM -->
        <form method="POST" enctype="multipart/form-data" class="post-form">

          <div class="form-group">
            <label>Title</label>
            <input type="text" name="post_title" class="form-control"
            value="<?php echo $_POST['post_title'] ?? $post['title']; ?>">
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="postdesc" rows="5" class="form-control"><?php
                echo $_POST['postdesc'] ?? $post['description'];
            ?></textarea>
          </div>

          <div class="form-group">
            <label>Category</label>
            <select name="category" class="form-control">
              <option value="">Select Category</option>

              <?php
              mysqli_data_seek($cat_result, 0);
              while($cat_row = mysqli_fetch_assoc($cat_result)){
                  $selected = "";
                  if(($_POST['category'] ?? $post['category']) == $cat_row['category_id']){
                      $selected = "selected";
                  }
              ?>
                <option value="<?php echo $cat_row['category_id']; ?>" <?php echo $selected; ?>>
                    <?php echo $cat_row['category_name']; ?>
                </option>
              <?php } ?>

            </select>
          </div>

          <div class="form-group">
            <label>Post Image</label><br>
            <input type="file" name="fileToUpload"><br><br>
            <img src="upload/<?php echo $post['post_img']; ?>" height="100">
          </div>

          <input type="submit" name="submit" value="Update Post" class="btn btn-primary">

        </form>

      </div>
    </div>

  </div>
</div>

<?php include "footer.php"; ?>
