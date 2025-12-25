<?php 
include "header.php"; 
if($_SESSION['role'] == '0'){
  header("Location:post.php");
  exit();
}
include "config.php";

$errors = [];
$userid = isset($_GET['userid']) ? intval($_GET['userid']) : 0;

// Fetch existing user
$sql = "SELECT * FROM user WHERE user_id = $userid";
$res = mysqli_query($conn, $sql);
if(mysqli_num_rows($res) == 0){
    die("User not found");
}
$user = mysqli_fetch_assoc($res);

// Handle POST
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $user_id  = intval($_POST['user_id']);
    $fname    = trim($_POST['f_name']);
    $lname    = trim($_POST['l_name']);
    $username = trim($_POST['username']);
    $role     = $_POST['role'];


    if(empty($fname)) $errors[] = "First name is required";
    if(empty($lname)) $errors[] = "Last name is required";
    if(empty($username)) $errors[] = "Username is required";

  
    if(!empty($fname) && (!preg_match("/^[a-zA-Z]+$/", $fname) || strlen($fname) > 30)){
        $errors[] = "First name can only contain letters (max 30 chars)";
    }
    if(!empty($lname) && (!preg_match("/^[a-zA-Z]+$/", $lname) || strlen($lname) > 30)){
        $errors[] = "Last name can only contain letters (max 30 chars)";
    }


    if(!empty($username) && (!preg_match("/^[a-zA-Z0-9]+$/", $username) || strlen($username) > 20)){
        $errors[] = "Username can only contain letters and numbers (max 20 chars)";
    }

    if(!empty($username)){
        $check_sql = "SELECT * FROM user WHERE username='".mysqli_real_escape_string($conn, $username)."' AND user_id != $user_id";
        $check_res = mysqli_query($conn, $check_sql);
        if(mysqli_num_rows($check_res) > 0){
            $errors[] = "Username already exists";
        }
    }

 
    if(!in_array($role, ['0','1'])){
        $errors[] = "Invalid role selected";
    }


    if(empty($errors)){
        $update_sql = "UPDATE user SET 
                        first_name='".mysqli_real_escape_string($conn, $fname)."',
                        last_name='".mysqli_real_escape_string($conn, $lname)."',
                        username='".mysqli_real_escape_string($conn, $username)."',
                        role='".intval($role)."'
                       WHERE user_id=$user_id";

        if(mysqli_query($conn, $update_sql)){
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
              <h1 class="admin-heading">Modify User Details</h1>
          </div>
          <div class="col-md-offset-4 col-md-4">

              <!-- Display errors -->
              <?php if(!empty($errors)): ?>
                  <div class="alert alert-danger">
                      <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
                  </div>
              <?php endif; ?>

              <!-- Form Start -->
              <form action="update-user.php?userid=<?php echo $userid; ?>" method="POST">

                  <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">

                  <div class="form-group">
                      <label>First Name</label>
                      <input type="text" name="f_name" class="form-control" 
                             value="<?php echo htmlspecialchars($_POST['f_name'] ?? $user['first_name']); ?>" required>
                  </div>

                  <div class="form-group">
                      <label>Last Name</label>
                      <input type="text" name="l_name" class="form-control" 
                             value="<?php echo htmlspecialchars($_POST['l_name'] ?? $user['last_name']); ?>" required>
                  </div>

                  <div class="form-group">
                      <label>Username</label>
                      <input type="text" name="username" class="form-control" 
                             value="<?php echo htmlspecialchars($_POST['username'] ?? $user['username']); ?>" required>
                  </div>

                  <div class="form-group">
                      <label>User Role</label>
                      <select class="form-control" name="role">
                          <option value="0" <?php echo ((isset($_POST['role']) && $_POST['role']=='0') || $user['role']==0) ? "selected" : ""; ?>>Normal User</option>
                          <option value="1" <?php echo ((isset($_POST['role']) && $_POST['role']=='1') || $user['role']==1) ? "selected" : ""; ?>>Admin</option>
                      </select>
                  </div>

                  <input type="submit" name="submit" class="btn btn-primary" value="Update" />

              </form>
              <!-- /Form End -->
          </div>
      </div>
  </div>
</div>

<?php include "footer.php"; ?>
