<?php 
include "header.php";
if($_SESSION['role'] == '0'){
  header("Location:post.php");
  exit();
}
include "config.php";

$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;


$total_sql = "SELECT COUNT(*) as total FROM post";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_posts = $total_row['total'];
$total_pages = ceil($total_posts / $limit);


$sql = "SELECT post.post_id, post.title, post.description, post.post_date, post.author, 
               category.category_name, user.username
        FROM post
        LEFT JOIN category ON post.category = category.category_id
        LEFT JOIN user ON post.author = user.user_id
        ORDER BY post.post_id DESC
        LIMIT $offset, $limit";
$result = mysqli_query($conn , $sql);
?>

<div id="admin-content">
  <div class="container">
      <div class="row">
          <div class="col-md-10">
              <h1 class="admin-heading">All Posts</h1>
          </div>
          <div class="col-md-2">
              <a class="add-new" href="add-post.php">Add Post</a>
          </div>
          <div class="col-md-12">
              <table class="content-table">
                  <thead>
                      <tr>
                          <th>S.No.</th>
                          <th>Title</th>
                          <th>Description</th>
                          <th>Category</th>
                          <th>Date</th>
                          <th>Author</th>
                          <th>Edit</th>
                          <th>Delete</th>
                      </tr>
                  </thead>
                  <tbody>
                      <?php 
                      $sno = $offset + 1;
                      while($row = mysqli_fetch_assoc($result)){                 
                          $role = ($row['author'] == 1) ? "Admin" : "User";

                          // truncate description for table
                          $desc = htmlspecialchars($row['description']);
                          if(strlen($desc) > 50){
                              $desc = substr($desc,0,50).'...';
                          }

                          echo "<tr>
                                  <td>".$sno."</td>
                                  <td>".htmlspecialchars($row['title'])."</td>
                                  <td>".$desc."</td>
                                  <td>".htmlspecialchars($row['category_name'])."</td>
                                  <td>".htmlspecialchars($row['post_date'])."</td>
                                  <td>".htmlspecialchars($row['username'])."</td>
                                  <td class='edit'><a href='update-post.php?postid=".$row['post_id']."'><i class='fa fa-edit'></i></a></td>
                                  <td class='delete'><a href='delete-post.php?postid=".$row['post_id']."'><i class='fa fa-trash-o'></i></a></td>
                                </tr>"; 
                          $sno++;
                      } 
                      ?> 
                  </tbody>
              </table>

              <!-- PAGINATION LINKS -->
              <div class="pagination">
                <?php if($page > 1): ?>
                  <a href="?page=<?php echo $page-1; ?>">&laquo; Previous</a>
                <?php endif; ?>

                <?php
                for($i=1; $i<=$total_pages; $i++){
                    if($i == $page){
                        echo "<strong>$i</strong> ";
                    } else {
                        echo "<a href='?page=$i'>$i</a> ";
                    }
                }
                ?>

                <?php if($page < $total_pages): ?>
                  <a href="?page=<?php echo $page+1; ?>">Next &raquo;</a>
                <?php endif; ?>
              </div>

          </div>
      </div>
  </div>
</div>

<?php include "footer.php"; ?>
