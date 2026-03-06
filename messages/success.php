<?php
if(isset($_SESSION["success"]) && !empty($_SESSION["success"])){
    foreach($_SESSION["success"] as $message){
        ?>
        <div class="alert alert-success" >
            <?php echo $message ?>
        </div>
<?php
    }
    unset($_SESSION["success"]);
}