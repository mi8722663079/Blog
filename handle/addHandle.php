<?php
// connection and check
include_once "../inc/conn.php";
if(!isset($_POST["add"])){

    header("location: ../addPost.php");
    exit;

}

// catching data from form.

trim(htmlspecialchars(extract($_POST)));

// Handle Code

if(!is_string($title) || strlen($title) > 200 || empty($title)){

    $_SESSION["insertedTitle"] = $title;
    $_SESSION["insertedBody"] = $body;
    pushError("Please Enter a valid compact title with characters less than 200","../addPost.php");

}
if(!is_string($body) || empty($body)){

    $_SESSION["insertedTitle"] = $title;
    $_SESSION["insertedBody"] = $body;
    pushError("Please enter a valid body text","../addPost.php");

}

// image code

if(isset($_FILES["image"]) && !empty($_FILES["image"]["name"])){
    
    $imageFile = $_FILES["image"];
    $ext = strtoupper(pathinfo($imageFile["name"], PATHINFO_EXTENSION));
    $imageOldName = $imageFile["tmp_name"];
    $imageNewName = uniqid() . ".$ext";
    $extensions= ["JPG", "PNG", "JPEG"];
    $size = $imageFile["size"]/(1024*1024);
    if($_FILES["image"]["error"] != 0){

        $_SESSION["insertedTitle"] = $title;
        $_SESSION["insertedBody"] = $body;
        pushError("Error while uploading image","../addPost.php");
        
    }elseif(!in_array($ext,$extensions)){

        $_SESSION["insertedTitle"] = $title;
        $_SESSION["insertedBody"] = $body;
        pushError("Please provide an image of JPG, JPEG or PNG extensions.","../addPost.php");
        
    }elseif($size > 50){
        
        $_SESSION["insertedTitle"] = $title;
        $_SESSION["insertedBody"] = $body;
        pushError("Image must be less than 50MB of size.","../addPost.php");

    }else{
        move_uploaded_file($imageOldName,"../uploads/$imageNewName");
    }
    
}
// ensuring no errors before inserting

terminate("../addPost.php");

// Insert Code

$user_id = checkUser($_SESSION["user_id"],"../messages/notfound.php");
$query = "INSERT INTO posts (`id`,`image`,`title`,`body`, `created_at`,`user_id`)  values(NULL,'$imageNewName','$title', '$body', $time, $user_id)";
$result = mysqli_query($conn,$query);

// message code

if($result){
    
    if(isset($_SESSION["insertedTitle"]) && isset($_SESSION["insertedBody"])){

        unset($_SESSION["insertedTitle"]);
        unset($_SESSION["insertedBody"]);

    }
    pushSuccess("Post added successfully!", "../index.php");
    exit;

}else{

    pushError("Error while adding post, please try again later.","../addPost.php");
    
}
