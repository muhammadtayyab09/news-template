<?php
include "header.php";
include "config.php";

// Only admin can access
if($_SESSION['role'] == '0'){
    header("Location: post.php");
    exit();
}

$errors = [];


if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $catid = intval($_POST['cat_id']);           
    $category_name = trim($_POST['cat_name']);   

    if(empty($category_name)){
        $errors[] = "Category name is required";
    }


    if(strlen($category_name) > 50){
        $errors[] = "Category name cannot exceed 50 characters";
    }

    if(!preg_match("/^[a-zA-Z ]+$/", $category_name)){
        $errors[] = "Category name can only contain letters and spaces";
    }

    $check_sql = "SELECT * FROM category 
                  WHERE category_name = '".mysqli_real_escape_string($conn, $category_name)."' 
                  AND category_id != $catid";
    $check_res = mysqli_query($conn, $check_sql);
    if(mysqli_num_rows($check_res) > 0){
        $errors[] = "Category name already exists";
    }

    if(empty($errors)){
        $update_sql = "UPDATE category 
                       SET category_name = '".mysqli_real_escape_string($conn, $category_name)."' 
                       WHERE category_id = $catid";

        if(mysqli_query($conn, $update_sql)){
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
                <h1 class="admin-heading">Update Category</h1>
            </div>
            <div class="col-md-offset-3 col-md-6">

                <!-- Display errors -->
                <?php if(!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
                    </div>
                <?php endif; ?>

                <form action="update-category.php" method="POST">
                    <input type="hidden" name="cat_id" value="<?php echo $_POST['cat_id'] ?? 1; ?>">

                    <div class="form-group">
                        <label>Category Name</label>
                        <input type="text" name="cat_name" class="form-control" 
                               placeholder="Enter category name" 
                               value="<?php echo htmlspecialchars($_POST['cat_name'] ?? ''); ?>" required>
                    </div>

                    <input type="submit" name="submit" class="btn btn-primary" value="Update">
                </form>

            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>
