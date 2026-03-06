<?php
// connection and check
include_once "../inc/conn.php";
if(!isset($_POST["edit"])){

    header("location: ../editPost.php");
    exit;

}
// catching post image
$id = checkPost($_GET["id"],"../messages/notfound.php");
$query = "select image from posts where id=$id";
$result = mysqli_query($conn,$query);
$imageOldName =mysqli_fetch_assoc($result)["image"];

// catching data from form.

trim(htmlspecialchars(extract($_POST)));

// Handle Code

if(!is_string($title) || strlen($title) > 200 || empty($title)){

    $_SESSION["insertedTitle"] = $title;
    $_SESSION["insertedBody"] = $body;
    pushError("Please Enter a valid compact title with characters less than 200","../editPost.php?id=$id");

}
if(!is_string($body) || empty($body)){

    $_SESSION["insertedTitle"] = $title;
    $_SESSION["insertedBody"] = $body;
    pushError("Please enter a valid body text","../editPost.php?id=$id");

}

// image code

if(isset($_FILES["editimage"]) && !empty($_FILES["editimage"]["name"])){
    
    $imageFile = $_FILES["editimage"];
    $ext = strtoupper(pathinfo($imageFile["name"], PATHINFO_EXTENSION));
    $imageNewName = uniqid() . ".$ext";
    $tmp = $imageFile["tmp_name"];
    $extensions= ["JPG", "PNG", "JPEG"];
    $size = $imageFile["size"]/(1024*1024);
    if($_FILES["editimage"]["error"] != 0){

        $_SESSION["insertedTitle"] = $title;
        $_SESSION["insertedBody"] = $body;
        pushError("Error while uploading image","../editPost.php?id=$id");
        
    }elseif(!in_array($ext,$extensions)){

        $_SESSION["insertedTitle"] = $title;
        $_SESSION["insertedBody"] = $body;
        pushError("Please provide an image of JPG, JPEG or PNG extensions.","../editPost.php?id=$id");
        
    }elseif($size > 50){
        
        $_SESSION["insertedTitle"] = $title;
        $_SESSION["insertedBody"] = $body;
        pushError("Image must be less than 50MB of size.","../editPost.php?id=$id");

    }else{
        move_uploaded_file($tmp,"../uploads/$imageNewName");
    }
    
}else{
    $imageNewName = $imageOldName;
}
// ensuring no errors before inserting

terminate("../editPost.php");

// update Code

$query = "UPDATE posts SET `image` = '$imageNewName',`title` = '$title',`body` = '$body' where id=$id";
$result = mysqli_query($conn,$query);

// message code

if($result){
    
    if(isset($_SESSION["insertedTitle"]) && isset($_SESSION["insertedBody"])){
        
        unset($_SESSION["insertedTitle"]);
        unset($_SESSION["insertedBody"]);
        
    }
    if(!empty($_FILES["editimage"]["name"])){
        unlink("../uploads/$imageOldName");
    }
    pushSuccess("Post edited successfully!", "../index.php");
    exit;

}else{

    pushError("Error while editing post, please try again later.","../editPost.php?id=$id");
    
}
