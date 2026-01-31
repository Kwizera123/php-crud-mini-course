<?php 

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['firstname']) || empty($_POST['lastname']) || empty($_POST['email'])) {
        $_SESSION['error'] = 'Invalid Inputs.';
        header('Location: index.php');
        exit();
    }

    $firstname = htmlspecialchars($_POST['firstname']);
    $lastname = htmlspecialchars($_POST['lastname']);
    $email = htmlspecialchars($_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid Email format.';
        header('Location: index.php');
        exit();
    }

    require_once 'database.php';
    $db = new Database();
    $result = $db->insertFormData($firstname, $lastname, $email);
    if ($result === false) {
        $_SESSION['error'] = 'Database error occurred.';
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['success'] = 'Form Data submitted successfully.';
        header('Location: index.php');
        exit();
    }
}