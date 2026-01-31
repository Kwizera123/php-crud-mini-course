<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST'){

if (
  isset($_GET['id']) &&
  isset($_POST['firstname']) &&
  isset($_POST['lastname']) &&
  isset($_POST['email'])
  ){
   $id = $_GET['id'];
    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $email = htmlspecialchars($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid Email format.';
        header('Location: ../edit-row.php');
        exit();
    }

   //Edit from database
   require_once '../database.php';
   $db = new Database();
   $result = $db->updateData($id, $firstname, $lastname, $email);
    if ($result === false){
        $_SESSION['error'] = 'Unable to update user data.';
      header('Location: ../edit-row.php');
      exit();
     } else {
              $_SESSION['success'] = ' Data updated successfully.';
              header('Location: ../index.php');
              exit();
     }
    } else {
      $_SESSION['success'] = 'Data updated successfully.';
      header('Location: ../edit-row.php');
      exit();
    }

  }
        header('Location: ../index.php');
