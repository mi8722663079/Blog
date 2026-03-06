<?php
// connection and check

require_once "../inc/conn.php";

if(!isset($_POST["login"])){
    header("location: ../Login.php");
    exit;
}

// catch

trim(htmlspecialchars(extract($_POST)));

// validation

if(!is_string($email) || strlen($email) > 50 || empty($email) || !filter_var($email,FILTER_VALIDATE_EMAIL)){
    pushError("Please enter a valid email.","../Login.php");
};
if(empty($password)){
    pushError("Please provide a password.","../Login.php");
}
// ensuring no errors before logging in process

terminate("../Login.php");

// checking Code

$query = "select id, username, password from users where email = '$email' ";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) != 1){

    pushError("No such Acount is avaliable.","../Login.php");

}else{
    // catching user 
    $user = mysqli_fetch_assoc($result);

    //  verifying password
    if(password_verify($password, $user["password"])){
        
        $user_id = $user["id"];
        $username = $user["username"];
        $_SESSION["user_id"] = $user_id;
        $_SESSION["isLogged"] = true;
        pushSuccess("welcome $username!", "../index.php?page=1");

    }else{

        pushError("invalid email or password.","../Login.php");
        
    }
}
