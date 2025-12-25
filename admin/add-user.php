<?php 
include "header.php"; 
if($_SESSION['role'] == '0'){
  header("Location: post.php");
  exit();
}
include "config.php"; 

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $fname    = trim($_POST['fname']);
    $lname    = trim($_POST['lname']);
    $username = trim($_POST['user']);
    $password = $_POST['password'];
    $role     = $_POST['role'];


    if(empty($fname)) $errors[] = "First name is required";
    if(empty($lname)) $errors[] = "Last name is required";
    if(empty($username)) $errors[] = "Username is required";
    if(empty($password)) $errors[] = "Password is required";


    if(!empty($fname) && (!preg_match("/^[a-zA-Z]+$/", $fname) || strlen($fname) > 30)){
        $errors[] = "First name can only contain letters (max 30 chars)";
    }
    if(!empty($lname) && (!preg_match("/^[a-zA-Z]+$/", $lname) || strlen($lname) > 30)){
        $errors[] = "Last name can only contain letters (max 30 chars)";
    }


    if(!empty($username) && (!preg_match("/^[a-zA-Z0-9]+$/", $username) || strlen($username) > 20)){
        $errors[] = "Username can only contain letters and numbers (max 20 chars)";
    }

  
    if(!empty($password) && strlen($password) < 6){
        $errors[] = "Password must be at least 6 characters long";
    }

    if(!empty($username)){
        $check_sql = "SELECT * FROM user WHERE username='".mysqli_real_escape_string($conn, $username)."'";
        $check_res = mysqli_query($conn, $check_sql);
        if(mysqli_num_rows($check_res) > 0){
            $errors[] = "Username already exists";
        }
    }


    if(empty($errors)){
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $insert_sql = "INSERT INTO user (first_name, last_name, username, password, role) 
                       VALUES (
                           '".mysqli_real_escape_string($conn, $fname)."',
                           '".mysqli_real_escape_string($conn, $lname)."',
                           '".mysqli_real_escape_string($conn, $username)."',
                           '$hash',
                           '".intval($role)."'
                       )";
        if(mysqli_query($conn, $insert_sql)){
            header("Location: users.php");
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
              <h1 class="admin-heading">Add User</h1>
          </div>
          <div class="col-md-offset-3 col-md-6">

              <!-- Display errors -->
              <?php if(!empty($errors)): ?>
                  <div class="alert alert-danger">
                      <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
                  </div>
              <?php endif; ?>

              <!-- Form Start -->
              <form action="add-user.php" method="POST" autocomplete="off">

                  <div class="form-group">
                      <label>First Name</label>
                      <input type="text" name="fname" class="form-control" 
                             placeholder="First Name" 
                             value="<?php echo htmlspecialchars($_POST['fname'] ?? ''); ?>" required>
                  </div>

                  <div class="form-group">
                      <label>Last Name</label>
                      <input type="text" name="lname" class="form-control" 
                             placeholder="Last Name" 
                             value="<?php echo htmlspecialchars($_POST['lname'] ?? ''); ?>" required>
                  </div>

                  <div class="form-group">
                      <label>Username</label>
                      <input type="text" name="user" class="form-control" 
                             placeholder="Username" 
                             value="<?php echo htmlspecialchars($_POST['user'] ?? ''); ?>" required>
                  </div>

                  <div class="form-group">
                      <label>Password</label>
                      <input type="password" name="password" class="form-control" placeholder="Password" required>
                  </div>

                  <div class="form-group">
                      <label>User Role</label>
                      <select class="form-control" name="role">
                          <option value="0" <?php if(isset($_POST['role']) && $_POST['role']==0) echo "selected"; ?>>Normal User</option>
                          <option value="1" <?php if(isset($_POST['role']) && $_POST['role']==1) echo "selected"; ?>>Admin</option>
                      </select>
                  </div>

                  <input type="submit" name="save" class="btn btn-primary" value="Save" />
              </form>
          
          </div>
      </div>
  </div>
</div>

<?php include "footer.php"; ?>
