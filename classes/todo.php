<?php
// EXTRACT DATA FROM SUBMISSION AND ASSIGN TO AN OBJECT
// We extract POST data and assign it to a Task object so the 
// task becomes a structured entity that knows how to save, update, and manage itself.

// Why does the Todo object even need the database?
// The Todo object needs the DB because:

// Todo must be able to:
// 	•	save itself
// 	•	fetch tasks
// 	•	update tasks
// 	•	delete tasks

// All of those require database access.

class Todo
{
  private $conn;
  private $table = 'todo_lists';
  public $id;
  public $task;
  // let us know if something is complete, uncompleted or undo.
  public $is_completed;

  // bring in database connection with a construct when instantiating the Todo class.
  public function __construct($db)
  {
    // Take the value ($db) that was passed into the constructor
    // and store it inside this object as $conn.
    // When we instantiate an object, it gets its own copies of the properties
    // defined by the class.
    // `$this` refers to the current object, not the class itself.
    //
    // So this object now has:
    // - private $conn  → its own database connection
    // - private $table → its own table name
    // - public $id     → its own id value
    // - public $task   → its own task value
    // `$this->conn = $db` stores the database connection inside THIS object
    $this->conn = $db;
  }

  // METHOD: create
  // No rows returned (adds new data)
  public function create()
  {
    // 1️. Prepare the SQL with a placeholder using "?" which means (no user data inside)
    // The -> arrow means “go inside this object and use something it owns.
    $query = "INSERT INTO " . $this->table . " (task) VALUES (?)";
    // 2️. Prepare the statement object
    // Take the connection stored inside this object (which was defined by the class) to prepare the SQL query safely.
    $stmt = $this->conn->prepare($query);
    // 3. Bind the user value to the placeholder as a string ("s") or ("i") as integer as the first argument, then second argument is the value itself.
    // Take the task stored inside this Todo object
    // and attach it to the ? in the query as a string.
    // $this->task = the task text saved in the object
    $stmt->bind_param("s", $this->task);
    return $stmt->execute();
  }

  // METHOD: read
  // Returns rows (data retrieval)
  public function read()
  {
    $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
    // Use the database connection stored inside this object to run the SQL query,
    // and store whatever the database returns into $result.
    // ->query() → send the SQL command to the database
    $result = $this->conn->query($query);
    return $result;
  }

  // METHOD: complete
  public function complete($id)
  {
    $query = "UPDATE " . $this->table . " SET is_completed = 1 WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
  }

  // METHOD: undoComplete
  // Purpose: mark one task as NOT completed in database
  public function undoComplete($id)
  {
    // "Find the row whose id matches, and set is_completed = 0"
    // 0 means NOT completed
    $query = "UPDATE " . $this->table . " SET is_completed = 0 WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    // Put the actual id value into the ? placeholder
    // "i" means the value is an integer
    // $id comes from the method parameter above
    // which originally came from $_POST['id']
    $stmt->bind_param("i", $id);
    return $stmt->execute();
  }

  // METHOD: undoComplete
  public function delete($id)
  {
    $query = "DELETE FROM " . $this->table . " WHERE id = ?";
    $stmt = $this->conn->prepare($query);
    $stmt->bind_param("i", $id);
    return $stmt->execute();
  }
}
