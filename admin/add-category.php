<?php 
include "header.php"; 
if($_SESSION['role'] == '0'){
  header("Location: post.php");
  exit();
}
include "config.php";

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $cat_name = trim($_POST['cat']);

 
    if(empty($cat_name)){
        $errors[] = "Category name is required";
    }

    if(strlen($cat_name) > 50){
        $errors[] = "Category name cannot exceed 50 characters";
    }

    if(!preg_match("/^[a-zA-Z ]+$/", $cat_name)){
        $errors[] = "Category name can only contain letters and spaces";
    }

    
    $check_sql = "SELECT * FROM category WHERE category_name = '".mysqli_real_escape_string($conn, $cat_name)."'";
    $check_res = mysqli_query($conn, $check_sql);
    if(mysqli_num_rows($check_res) > 0){
        $errors[] = "Category name already exists";
    }

    if(empty($errors)){
        $insert_sql = "INSERT INTO category (category_name, post) VALUES ('".mysqli_real_escape_string($conn, $cat_name)."', 0)";
        if(mysqli_query($conn, $insert_sql)){
            header("Location: category.php");
            exit();
        } else {
            $errors[] = "Database error: ".mysqli_error($conn);
        }
    }
}
?>

<div id="admin-content">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h1 class="admin-heading">Add New Category</h1>
      </div>
      <div class="col-md-offset-3 col-md-6">

        <!-- Display errors -->
        <?php if(!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
            </div>
        <?php endif; ?>

        <!-- Form Start -->
        <form action="add-category.php" method="POST" autocomplete="off">
            <div class="form-group">
                <label>Category Name</label>
                <input type="text" name="cat" class="form-control" 
                       placeholder="Category Name" 
                       value="<?php echo htmlspecialchars($_POST['cat'] ?? ''); ?>" required>
            </div>
            <input type="submit" name="save" class="btn btn-primary" value="Save" />
        </form>
        
      </div>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
