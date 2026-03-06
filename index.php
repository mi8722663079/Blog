<?php require_once 'inc/header.php';
if((isset($_SESSION["insertedTitle"]) && isset($_SESSION["insertedBody"])) || (isset($_SESSION["insertedName"]) && isset($_SESSION["insertedEmail"]))){
  unset($_SESSION["insertedTitle"]);
  unset($_SESSION["insertedBody"]);
  unset($_SESSION["insertedName"]);
  unset($_SESSION["insertedEmail"]);
}

?>
    <!-- Page Content -->
    <!-- Banner Starts Here -->
    <div class="banner header-text" style="padding-top: 0px"> 
      <div class="owl-banner owl-carousel">
        <div class="banner-item-01">
          <div class="text-content">
            <h4>Best Offer</h4>
            <h2>New Arrivals On Sale</h2>
          </div>
        </div>
        <div class="banner-item-02">
          <div class="text-content">
            <h4>Flash Deals</h4>
            <h2>Get your best products</h2>
          </div>
        </div>
        <div class="banner-item-03">
          <div class="text-content">
            <h4>Last Minute</h4>
            <h2>Grab last minute deals</h2>
          </div>
        </div>
      </div>
    </div>
    <!-- Banner Ends Here -->

    <div class="latest-products">
      <div class="container">
        <div class="row">
          <div class="col-md-12" style="width:100%; height: 80%;">
          <?php if(isset($_SESSION["isLogged"]) && $_SESSION["isLogged"] == true): ?>
            <div class="section-heading">
              <h2>Latest Posts</h2>
              <?php include_once "messages/success.php" ?>
            </div>
            <?php
            // pagination logic
            $user_id = checkUser($_SESSION["user_id"],"messages/notfound.php");
            $self = $_SERVER["PHP_SELF"];
            $limit = 6;
            $count= "select count(`id`) AS total from `posts` where user_id=$user_id";
            $table = mysqli_query($conn,$count);
            $total = mysqli_fetch_assoc($table)["total"];
            $pages = ceil($total/$limit);
            if(!is_numeric($_GET["page"])){
              header("location:messages/notfound.php");
            }
            $current = $_GET["page"];
            if($current > $pages){
              header("location: $self?page=$pages");
            }elseif($current < 1 || $current != floor($current)){
              header("location: $self?page=1");
            }
            $offset = ($current-1) * $limit;

            // end of pagination logic
            
            $query="select * from posts where user_id=$user_id limit $limit offset $offset";
            $result = mysqli_query($conn,$query);
            if(mysqli_num_rows($result) == 0){
              ?>
              <h1>NO POSTS ADDED YET!!</h1>
              <?php
            }else{
              $posts = mysqli_fetch_all($result,MYSQLI_ASSOC);
              foreach($posts as $post){
            ?><div class="col-md-4" style="display: inline-block; width: 33%; height: 33%;"> <?php
                ?>
                <div class="product-item">
                    <a href="#"><img src=<?php
                      if($post["image"] == null){
                        echo "assets/images/product_01.jpg";
                      }else{
                        echo "uploads/".$post["image"];
                      }
                     ?> alt=""></a>
                  <div class="down-content">
                    <a href="viewPost.php"><h4><?php echo $post["title"] ?></h4></a>
                    <h6 style="display: block;"><?php echo $post["created_at"] ?></h6>
                    <p> <?php echo $post["body"] ?></p>
                    <div class="d-flex justify-content-end">
                      <a href="viewPost.php?id=<?php echo $post['id']?>" class="btn btn-info ">view</a>
                    </div>
                  </div>  
                </div>
                <?php
?>            </div> <?php
              }?>  
              <nav aria-label="Page navigation example">
                <ul class="pagination">
                  <li class="page-item <?php if($_GET["page"] == 1) echo "disabled"; ?>"><a class="page-link" href=<?php echo "$self?page=" . $current-1 ?>>Previous</a></li>
                  <?php
                  $i =1;
                  while($i  <= $pages){
                    ?>
                    <li class="page-item"><a class="page-link" href=<?php echo "$self?page=$i" ?>><?php echo $i ?></a></li>
                  <?php
                  $i++;
                  }
                   ?>
                  <li class="page-item <?php if($_GET["page"] == $pages) echo "disabled"; ?>"><a class="page-link" href=<?php echo "$self?page=" . $current+1 ?>>Next</a></li>
                </ul>
              </nav>
            <?php
            }
            ?>
          <?php else: ?>
            <h1>LOGIN TO CREATE AND VIEW POSTS!</h1>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

 
    
<?php require_once 'inc/footer.php' ?>
