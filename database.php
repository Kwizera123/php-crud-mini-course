<?php

class Database {
private string $servername = "localhost";
private string $dbname = 'php-mini-course-1'; //todo;

private string $username = "root";
private string $password = "";

private PDO $conn;

public function __construct() {
  $this->connect();
}

private function connect(): void {
  try {

  $this->conn = new PDO("mysql:host={$this->servername};dbname={$this->dbname}", $this->username, $this->password);
  $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  } catch (PDOException $e) {
      exit('Database connection error: ' . $e->getMessage());
  }
}

public function insertFormData(string $firstname, string $lastname, string $email): bool {
  $sql = "INSERT INTO formInputs (firstname, lastname, email) VALUES (:firstname, :lastname, :email)";
  $stmt = $this->conn->prepare($sql);

     return $stmt->execute([
          ':firstname' => $firstname,
          ':lastname' => $lastname,
          ':email' => $email
      ]);
    }

    public function getAllData(){
      $sql = "SELECT * FROM formInputs";
      $stmt = $this->conn->prepare($sql);
      $stmt->execute();
      return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteRowById(int $id): bool {
      $sql = "DELETE FROM formInputs WHERE id = :id";
      $stmt = $this->conn->prepare($sql);
      return $stmt->execute([':id' => $id]);
    }

    public function updateData($id, $firstname, $lastname, $email){
      $sql = "
      UPDATE formInputs 
      SET firstname = :firstname, lastname = :lastname, email = :email 
      WHERE id = :id
      ";
      $stmt = $this->conn->prepare($sql);
      return $stmt->execute([
          ':firstname' => $firstname,
          ':lastname' => $lastname,
          ':email' => $email,
          ':id' => $id
      ]);
    }

    public function find(int $id){
      $sql = "SELECT * FROM formInputs WHERE id = :id";
      $stmt = $this->conn->prepare($sql);
      $stmt->execute([':id' => $id]);
      return $stmt->fetch(PDO::FETCH_ASSOC);
    }
  
}