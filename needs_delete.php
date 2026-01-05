<?php
include 'include/connections.php';
if(!isset($_GET['id']) || empty($_GET['id'])){
    header('location:needs.php');
    exit();
}else{
    $id =$_GET['id'];
    $sql = "delete from `needy` WHERE id=$id";
    if ($conn->query($sql) == TRUE) {
        header('location:needs.php');
        exit();
    } else {
        die ("Error: " . $sql . "<br>" . $conn->error);
    }

}