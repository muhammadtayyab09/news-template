<?php
include "header.php";
include "config.php";

/* ================= SESSION CHECK ================= */
if($_SESSION['role'] == '0'){
    header("Location: post.php");
    exit();
}

/* ================= PAGINATION SETTINGS ================= */
$limit = 5; 
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) { $page = 1; }

$offset = ($page - 1) * $limit;
?>

<div id="admin-content">
  <div class="container">
    <div class="row">

      <div class="col-md-10">
        <h1 class="admin-heading">All Users</h1>
      </div>

      <div class="col-md-2">
        <a class="add-new" href="add-user.php">add user</a>
      </div>

      <div class="col-md-12">
        <table class="content-table">
          <thead>
            <tr>
              <th>S.No.</th>
              <th>Full Name</th>
              <th>User Name</th>
              <th>Role</th>
              <th>Edit</th>
              <th>Delete</th>
            </tr>
          </thead>
          <tbody>

<?php
/* ================= FETCH USERS ================= */
$sql = "SELECT * FROM user ORDER BY user_id DESC LIMIT $offset, $limit";
$result = mysqli_query($conn, $sql);

$num = $offset + 1;

while($row = mysqli_fetch_assoc($result)) {
    $role = ($row['role'] == 1) ? "Admin" : "User";

    echo "<tr>
        <td>{$num}</td>
        <td>{$row['first_name']} {$row['last_name']}</td>
        <td>{$row['username']}</td>
        <td>{$role}</td>
        <td class='edit'>
            <a href='update-user.php?userid={$row['user_id']}'><i class='fa fa-edit'></i></a>
        </td>
        <td class='delete'>
            <a href='delete-user.php?userid={$row['user_id']}' onclick=\"return confirm('Are you sure?')\">
                <i class='fa fa-trash-o'></i>
            </a>
        </td>
    </tr>";

    $num++;
}
?>

          </tbody>
        </table>
      </div>

<?php
/* ================= PAGINATION LINKS ================= */
$total_sql = "SELECT COUNT(user_id) AS total FROM user";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);

$total_records = $total_row['total'];
$total_pages   = ceil($total_records / $limit);
?>

      <div class="col-md-12">
        <ul class="pagination admin-pagination">

<?php
if($page > 1){
    echo "<li><a href='?page=".($page-1)."'>Prev</a></li>";
}

for($i = 1; $i <= $total_pages; $i++){
    if($i == $page){
        echo "<li class='active'><a href=''>$i</a></li>";
    }else{
        echo "<li><a href='?page=$i'>$i</a></li>";
    }
}

if($page < $total_pages){
    echo "<li><a href='?page=".($page+1)."'>Next</a></li>";
}
?>

        </ul>
      </div>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>
