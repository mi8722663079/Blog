<?php
session_start();
$conn = mysqli_connect("localhost","root","","blogdb");
$time = 'current_timestamp()';

// function to push errors in session 
function pushError($message,$location){

    $_SESSION["errors"][] = $message;
    header("location:$location");

}
// function to push success messages in session 
function pushSuccess($message,$location){

    $_SESSION["success"][] = $message;
    header("location:$location");

}
// function to terminate code before any data base interaction in handle code.
function terminate($location){
    if(isset($_SESSION["errors"]) && !empty($_SESSION["errors"])){
        header("location:$location");
        exit;
    }
}
function checkUser($id,$errorFilePath){
    if(isset($id)){
        $conn = mysqli_connect("localhost","root","","blogdb");
        $user_id = $id;
        $query = "select id from users where id=$user_id";
        $result = mysqli_query($conn,$query);
        if(mysqli_num_rows($result) != 1){
            header("location:$errorFilePath");
        }
        $_SESSION["user_id"] = $user_id;
        return $user_id;
    }else{
        header("location:$errorFilePath");

    }
};
function checkPost($id,$errorFilePath){
    if(isset($id)){
        $conn = mysqli_connect("localhost","root","","blogdb");
        $post_id = $id;
        $query = "select id from posts where id=$post_id";
        $result = mysqli_query($conn,$query);
        if(mysqli_num_rows($result) != 1){
            header("location:$errorFilePath");
            return null;
        }
        return $post_id;
    }else{
        header("location:$errorFilePath");
        return null;
    }
}