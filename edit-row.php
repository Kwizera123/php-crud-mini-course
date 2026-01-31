<?php
session_start();

if (empty($_GET['id'])) {
    $_SESSION['error'] = 'Invalid URL Request.';
    header('Location: index.php');
    exit();
}
$id = (int)$_GET['id'];

require_once 'database.php';
$db = new Database();
$result = $db->find($id);
if ($result === false) {
    $_SESSION['error'] = 'Invalid Data ID.';
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit User Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="style.css">
</head>
<body>


  <h2 class="d-flex justify-content-center text-success">Edit User Data Id: <?= $id ?></h2>


    <?php
      if (isset($_SESSION['error'])) {
          echo "<span style='color: red;'> {$_SESSION['error']} </span>";
          unset($_SESSION['error']);
      } else if (isset($_SESSION['success'])) {
          echo "<span style='color: green;'> {$_SESSION['success']} </span>";
          unset($_SESSION['success']);
      }
      ?>


    <form class="form-control-sm mt-3 col-6 card" action="script/edit-row.php?id=<?= $id ?>" method="post">
        <div class="card-header mb-1">
        <h5 class="card-title">Connection a Database to a PHP Application</h5>
        </div>
      <label class="form-label" for="name">First Name:</label>
      <input class="form-control" type="text" id="firstname" name="firstname" placeholder="Edit First Name" value="<?= $result['firstname'] ?>">
      <br><br>
      <label class="form-label" for="name">Last Name:</label>
      <input class="form-control" type="text" id="lastname" name="lastname" placeholder="Last Name" value="<?= $result['lastname'] ?>">
      <br><br>
      <label class="form-label" for="email">Email:</label>
      <input class="form-control" type="email" id="email" name="email" placeholder="Email Address" value="<?= $result['email'] ?>">
      <br><br>
      <input type="submit" class="btn btn-success mt-3" value="Update">
    </form>
  
</body>
</html>