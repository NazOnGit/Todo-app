<?php
// ==============================================
// 1. PROCEDURAL STYLE CONNECTION USING MYSQLI
// ==============================================
// === DATABASE CONNECTION ===
// when creating database $conn must NOT be connected to a specific database yet.
// $conn = mysqli_connect($host, $username, $password); no database in conn.
// $host = "localhost";
// $username = "root";
// $password = "root";
// $conn = mysqli_connect($host, $username, $password);


// === CREATE DATABASE USING SQL OPERATIONS ===
// $sql = "CREATE DATABASE todo_main_app_with_oop";
// $result = mysqli_query($conn, $sql);


// === DELETE DATABASE USING SQL OPERATIONS ===
// when deleting a database $conn must NOT be connected to a specific database yet.
// $conn = mysqli_connect($host, $username, $password); no database in conn.
// $sql = "DROP DATABASE todo_app";
// $result = mysqli_query($conn, $sql);


// === RECONNECT TO DATABASE AFTER CREATING DATABASE ===
// $conn = mysqli_connect($host, $username, $password, "todo_main_app_with_oop");

// === CREATE TABLE USING SQL OPERATIONS ===
// $sql = "CREATE TABLE users (
//   id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
//   task VARCHAR(255),
//   is_completed TINYINT(1),
//   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

// $result = mysqli_query($conn, $sql);

// === RENAME TABLE USING SQL OPERATIONS ===
// $sql = "RENAME TABLE users TO todo_lists";
// $result = mysqli_query($conn, $sql);
// if ($result) {
//   echo "table renamed successfully.";
// } else {
//   echo "error renaming table" . mysqli_error($conn);
// }

// ==============================================
// 1. OOP STYLE CONNECTION
// ==============================================
// CLASS DATABASE METHOD WITH OBJECT ORIENTED PROGRAMMING
class Database
{
  private $db_host = 'localhost';
  private $db_user = 'root';
  private $db_password = 'root';
  private $db_name = 'todo_main_app_with_oop';
  public $conn;

  public function connect()
  {
    $this->conn = null;

    try {
      $this->conn = new mysqli($this->db_host, $this->db_user, $this->db_password, $this->db_name);

      if ($this->conn->connect_error) {
        die("connection failed" . $this->conn->connect_error);
      }
    } catch (exception $error) {
      echo "connection error" . $error->getMessage();
    }
    return $this->conn;
  }
}
