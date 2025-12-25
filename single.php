<?php include 'header.php'; ?>
<?php include 'config.php'; ?>

<div id="main-content">
    <div class="container">
        <div class="row">

            <!-- Left Column: Single Post -->
            <div class="col-md-8">
                <?php
                if(isset($_GET['id'])){
                    $post_id = intval($_GET['id']);

                    $sql = "SELECT post.post_id, post.title, post.description, post.post_img, post.post_date,
                                   category.category_id, category.category_name,
                                   user.user_id, user.username
                            FROM post
                            LEFT JOIN category ON post.category = category.category_id
                            LEFT JOIN user ON post.author = user.user_id
                            WHERE post.post_id = $post_id";

                    $result = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($result) > 0){
                        $row = mysqli_fetch_assoc($result);
                ?>
                        <!-- post-container -->
                    <div class="post-container">
                    <div class="post-content single-post">
                    <h3><?php echo $row['title']; ?></h3>
                    <div class="post-information">
                    <span>
                    <i class="fa fa-tags" aria-hidden="true"></i>
                    <a href="category.php?cid=<?php echo $row['category_id']; ?>"><?php echo $row['category_name']; ?></a>
                    </span>
                    <span>
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <a href="author.php?aid=<?php echo $row['user_id']; ?>"><?php echo $row['username']; ?></a>
                    </span>
                    <span>
                    <i class="fa fa-calendar" aria-hidden="true"></i>
                    <?php echo date("d M, Y", strtotime($row['post_date'])); ?>
                    </span>
                    </div>

                    <!-- Image -->
                    <?php
                    // Check if image exists
                    $image_path = "admin/upload/".$row['post_img'];
                    if(!empty($row['post_img']) && file_exists($image_path)){
                    echo '<img class="single-feature-image" src="'.$image_path.'" alt="" style="width:100%;">';
                    } else {
                    echo '<img class="single-feature-image" src="images/default.png" alt="" style="width:100%;">';
                    }
                    ?>

                    <p class="description">
                    <?php echo nl2br($row['description']); ?>
                    </p>
                    </div>
                    </div>
                        <!-- /post-container -->
                <?php
                    } else {
                        echo "<p>Post not found!</p>";
                    }
                } else {
                    echo "<p>Invalid post ID!</p>";
                }
                ?>
            </div>
             g
            <!-- Right Column: Sidebar -->
            
                <?php include 'sidebar.php'; ?>
            </div>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
