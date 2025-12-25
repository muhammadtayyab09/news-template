<?php include 'header.php'; ?>
    <div id="main-content">
      <div class="container">
        <div class="row">
            <div class="col-md-8">
                <!-- post-container -->
                <div class="post-container">
                  <h2 class="page-heading">Category Name</h2>
                   <?php
                   if(isset($_GET['cid'])){
                    $cat_id = $_GET['cid'];
                   }
                $sql = "SELECT post.post_id, post.title, post.description, post.post_img, post.post_date,
                               category.category_id, category.category_name, user.user_id, user.username
                        FROM post
                        LEFT JOIN category ON post.category = category.category_id
                        LEFT JOIN user ON post.author = user.user_id
                        WHERE post.category = '$cat_id'
                        ORDER BY post.post_date DESC";

                $result = mysqli_query($conn, $sql);
                if(mysqli_num_rows($result) > 0){
                    while($row = mysqli_fetch_assoc($result)){
                ?>
                <div class="post-container" style="border:1px solid #ccc; padding:15px; margin-bottom:20px;">
                <div class="row">
                <div class="col-md-4">
                <a href="single.php?id=<?php echo $row['post_id']; ?>">
                <img src="admin/upload/<?php echo $row['post_img']; ?>" alt="" style="width:100%;">
                </a>
                </div>
                <div class="col-md-8">
                <h3>
                <a href="single.php?id=<?php echo $row['post_id']; ?>">
                <?php echo $row['title']; ?>
                </a>
                </h3>
                <div class="post-information">
                <span><i class="fa fa-tags"></i>
                <a href="category.php?cid=<?php echo $row['category_id']; ?>"><?php echo $row['category_name']; ?></a>
                </span>
                <span><i class="fa fa-user"></i>
                <a href="author.php?aid=<?php echo $row['user_id']; ?>"><?php echo $row['username']; ?></a>
                </span>
                <span><i class="fa fa-calendar"></i>
                <?php echo date("d M, Y", strtotime($row['post_date'])); ?>
                </span>
                </div>
                <p class="description">
                <?php echo substr($row['description'],0,200); ?>...
                </p>
                <a class="read-more pull-right" href="single.php?id=<?php echo $row['post_id']; ?>">Read More</a>
                </div>
                </div>
                </div>
                <?php
                    }
                } else {
                    echo "<p>No posts found</p>";
                }
                ?>
                </div>    
            </div>
            <?php include 'sidebar.php'; ?>
        </div>
      </div>
    </div>
<?php include 'footer.php'; ?>
