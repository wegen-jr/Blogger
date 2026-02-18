<?php
    session_start();
    $server="localhost";
    $username="root";
    $password="";
    $database="BlogDB";
    $conn="";
    try{
    $conn=mysqli_connect($server,$username,$password,$database);

    }catch(mysqli_sql_exception $e){
          echo "<script>alert('" . addslashes($e->getMessage()) . "');</script>";
    }
 
?>