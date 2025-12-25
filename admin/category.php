<?php 
include "config.php";
include "header.php";


if($_SESSION['role'] == '0'){
    header("Location: post.php");
    exit();
}


$limit = 5;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;


$total_sql = "SELECT COUNT(*) as total FROM category";
$total_result = mysqli_query($conn, $total_sql);
$total_row = mysqli_fetch_assoc($total_result);
$total_categories = $total_row['total'];
$total_pages = ceil($total_categories / $limit);

$sql = "SELECT * FROM category ORDER BY category_id LIMIT $offset, $limit";
$result = mysqli_query($conn, $sql);
?>

<div id="admin-content">
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <h1 class="admin-heading">All Categories</h1>
            </div>
            <div class="col-md-2">
                <a class="add-new" href="add-category.php">Add Category</a>
            </div>
            <div class="col-md-12">
                <table class="content-table">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>Category Name</th>
                            <th>No. of Posts</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sno = $offset + 1;
                        while($row = mysqli_fetch_assoc($result)){                  
                            echo "<tr>
                                    <td>".$sno."</td>
                                    <td>".htmlspecialchars($row['category_name'])."</td>
                                    <td>".$row['post']."</td>
                                    <td class='edit'><a href='update-category.php?catid=".$row['category_id']."'><i class='fa fa-edit'></i></a></td>
                                    <td class='delete'><a href='delete-category.php?catid=".$row['category_id']."'><i class='fa fa-trash-o'></i></a></td>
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
