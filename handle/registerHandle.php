<?php
// connection and check
require_once "../inc/conn.php";

if(!isset($_POST["register"])){

    header("location:../register.php");
    exit;

}

// catch

trim(htmlspecialchars(extract($_POST)));
$hashedPass = password_hash($password,PASSWORD_DEFAULT);

// handle Code


// validation
if(!is_string($name) || strlen($name) > 50 || empty($name)){
    $_SESSION["insertedName"] = $name;
    $_SESSION["insertedEmail"] = $email;
    pushError("Please enter a valid name with less than 50 characters.","../register.php");
    
}

if(!is_string($email) || strlen($email) > 50 || empty($email) || !filter_var($email,FILTER_VALIDATE_EMAIL)){

    $_SESSION["insertedName"] = $name;
    $_SESSION["insertedEmail"] = $email;

    
    pushError("Please enter a valid email with less than 70 characters.","../register.php");
    
}

// checking if email already exists

$query = "select email from users where email = '$email'";
$result = mysqli_query($conn,$query);
if(mysqli_num_rows($result) == 1){
    pushError("E-mail already exists.Please use another one.","../Login.php");
}
//  password check.

if(!is_string($password) || strlen($password) > 100 || empty($password)){
    $_SESSION["insertedName"] = $name;
    $_SESSION["insertedEmail"] = $email;
    pushError("Please enter a valid password with less than 100 characters.","../register.php");

}
// Ensuring No errors before inserting
terminate("../register.php");
// inserting, logging user in and ensuring that the posts added is theirs;

$query = "INSERT INTO users (`id`,`username`,`email`,`password`) values(null,'$name','$email','$hashedPass')";
$result = mysqli_query($conn,$query);

if($result){
    if(isset($_SESSION["insertedName"]) && isset($_SESSION["insertedEmail"])){
        unset($_SESSION["insertedName"]);
        unset($_SESSION["insertedEmail"]);
    }
    $_SESSION["isLogged"] = true;
    $query = "select id from users where email = '$email' ";
    $result = mysqli_query($conn,$query);
    $user = mysqli_fetch_assoc($result);
    $user_id = $user["id"];
    $_SESSION["user_id"] = $user_id;
    pushSuccess("Welcome $name!", "../index.php?page=1");
    exit;

}else{

    pushError("Error while registering, please try again later.","../register.php");
    
}