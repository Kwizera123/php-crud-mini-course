<?php
session_start();

if (isset($_GET['id'])){
   $id = $_GET['id'];

   //Delete from database
   require_once '../database.php';
   $db = new Database();
   $result = $db->deleteRowById((int)$id);

    if ($result === false){
      $_SESSION['error'] = "Failed to delete User Data.";
    } else {
       $_SESSION['success'] = "User Data deleted successfully with ID of: " . $id; 
    }

}
        header('Location: ../index.php');