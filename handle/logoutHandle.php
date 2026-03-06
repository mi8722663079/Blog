<?php
session_start();
if(isset($_SESSION["isLogged"]) && $_SESSION["isLogged"] == true){

    $_SESSION["isLogged"] = false;
    header("location: ../index.php");
    
}