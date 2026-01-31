<!-- PDO php Data Object -->
<?php 
session_start();

require_once 'database.php';
$db = new Database();
$result = $db->getAllData();
// echo "<pre>";
// var_dump($result);
// echo "</pre>";
?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Form Database Tutorrial in php</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="style.css">
 </head>
 <body>
    <?php
      if (isset($_SESSION['error'])) {
          echo "<span style='color: red;'> {$_SESSION['error']} </span>";
          unset($_SESSION['error']);
      } else if (isset($_SESSION['success'])) {
          echo "<span style='color: green;'> {$_SESSION['success']} </span>";
          unset($_SESSION['success']);
      }
      ?>
    <form class="form-control-sm mt-3 col-6 card" action="manage-form.php" method="post">
        <div class="card-header mb-1">
        <h5 class="card-title">Connection a Database to a PHP Application</h5>
        </div>
      <label class="form-label" for="name"></label>
      <input class="form-control" type="text" id="firstname" name="firstname" placeholder="First Name" required>
      <br><br>
      <label class="form-label" for="name"></label>
      <input class="form-control" type="text" id="lastname" name="lastname" placeholder="Last Name" required>
      <br><br>
      <label class="form-label" for="email"></label>
      <input class="form-control" type="email" id="email" name="email" placeholder="Email Address" required>
      <br><br>
      <input type="submit" class="btn btn-primary mt-3" value="Submit">
    </form>


    <table class="table position-relative m-4 table-striped w-75 border">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">First Name</th>
      <th scope="col">Last Name</th>
      <th scope="col">Email</th>
      <th scope="col">Action</th>
    </tr>
  </thead> 
  <tbody>
    <?php foreach ($result as $row): ?>
    <tr>
      <th scope="row"><?= htmlspecialchars($row['id']) ?></th>
      <td><?= htmlspecialchars($row['firstname']) ?></td>
      <td><?= htmlspecialchars($row['lastname']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td>
        <a href="edit-row.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="script/delete-row.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
    </tr>
    <?php endforeach; ?>

  </tbody>
</table>


 </body>
 </html>