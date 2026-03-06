<?php require_once 'inc/header.php' ?>
<?php 
  $user_id = checkUser($_SESSION["user_id"],"messages/notfound.php");
  $id = checkPost($_GET["id"],"messages/notfound.php");
  $query = "select posts.* , users.username from posts join users on posts.user_id=users.id where posts.id =$id";
  $result = mysqli_query($conn,$query);
  $post = mysqli_fetch_assoc($result);
  ?>
    <!-- Page Content -->
    <div class="page-heading products-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4>new Post</h4>
              <h2>add new personal post</h2>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div class="best-features about-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Our Background</h2>
            </div>
          </div>
          <div class="col-md-6">
            <div class="right-image">
        <?php if(!empty($post["image"])): ?>
              <img src="uploads/<?php echo $post["image"] ?>" alt="">
        <?php else: ?>
              <img src="assets/images/product_01.jpg" alt="">
          <?php endif; ?>
            </div>
          </div>
          <div class="col-md-6">
            <div class="left-content">
              <h4><?php echo $post["title"] ?></h4>
              <p><?php echo $post["body"] ?></p>
              <p>Created at: <?php echo $post["created_at"] ?></p>
              <p>Created by: <?php echo $post["username"] ?></p>
              <div class="d-flex justify-content-center">
                  <a href="editPost.php?id=<?php echo $id; ?>" class="btn btn-success mr-3 ">edit post</a>
                  <form action="handle/deleteHandle.php" method="POST">
                    <button class="btn btn-info " type="submit" name="delete" value=<?php echo $id ?>>delete</button>
                  </form>
              </div>
            </div>
          </div>
        </div>
      </div>
</div>

    <?php require_once 'inc/footer.php' ?>
