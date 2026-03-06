<?php
require_once "../inc/conn.php";
if(!isset($_POST["delete"])){
    header("location:../viewPost.php");
    exit;
}

$post_id= checkPost($_POST["delete"],"../messages/notfound.php"); 
$user_id = checkUser($_SESSION["user_id"],"../messages/notfound.php");
$query = "select image from posts where id=$post_id";
$result = mysqli_query($conn,$query);
$image = mysqli_fetch_assoc($result)["image"];

$query = "delete from posts where user_id = $user_id && id=$post_id";
$result = mysqli_query($conn,$query);
if($result){
    if(!empty(scandir("../uploads"))){
        unlink("../uploads/$image");
    }
    pushSuccess("POST DELETED SUCCESSFULLY!","../index.php");
}else{
    pushError("ERROR WHILE DELETING.","../viewPost.php");
}