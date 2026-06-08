<?php
// === STYLESHEET ===
$page_specific_stylesheet = [];
$page_specific_stylesheet[] = 'assets/css/reuse.css';
$page_specific_stylesheet[] = 'assets/css/index.css';

// === PAGE TITLE ===
$page_title = "home";

// === DOCTYPE HEAD ===
include "partials/doctype_head.php";

// === CLASS FOLDER CONNECTION ===
include "classes/todo.php";

// === SESSIONS ===
// Open the locker so we can store or read messages
// ex: notifications
session_start();

// === OOP DATABASE SETUP BY CLASS ===
include "configuration/database.php";
$database = new Database();
$db = $database->connect();


// INSTANTIATE THE CLASS Todo & CREATE AN OBJECT OF IT
// create a new Todo object from Todo class and hand it the database connection.
// we passed in ($db) into the parameter because the __construct in Todo class expects it.
$todo = new Todo($db);
// var_dump($todo->read());



// === HANDLE SUBMISSION ===
if ($_SERVER['REQUEST_METHOD'] === "POST") {
  if (isset($_POST['add_task_btn_trigger'])) {
    // === CREATE ===
    // assign data coming from input attr name="task_name" to the Todo class property public $task.
    // with object created, we can make use of the the class's property public $task.
    // assign what comes in from the input into objects property.
    $todo->task = $_POST['task_name'];
    $todo->create();
    // Store the TEXT that will be displayed
    $_SESSION['message'] = "task added successfully";
    // Store the STYLE NAME that decides the color (success, error, warning)
    $_SESSION['msg_type'] = "success";
  } elseif (isset($_POST['complete_task'])) {
    // === COMPLETE ===
    // Hey Todo object, mark this task as completed using this id
    $todo->complete($_POST['id']);
    // Store the TEXT that will be displayed
    $_SESSION['message'] = "task marked completed";
    // Store the STYLE NAME that decides the color (success, error, warning)
    $_SESSION['msg_type'] = "success";
  } elseif (isset($_POST['undo_complete_task'])) {
    // === UNCOMPLETE ===
    // var_dump($_POST['id']);
    $todo->undoComplete($_POST['id']);
    $_SESSION['message'] = "task marked uncompleted";
    $_SESSION['msg_type'] = "success";
  } elseif (isset($_POST['modal_delete_task'])) {
    // === DELETE ===
    // var_dump($_POST['id']);
    $todo->delete($_POST['id']);
    $_SESSION['message'] = "task deleted successfully";
    $_SESSION['msg_type'] = "success";
  }
}


//FETCH TASK
// Ask the Todo object to fetch tasks from the database,
// and store the result set in $tasks.”
$tasks = $todo->read();
?>


<!-- === NOTIFICATION CONTAINER === -->
<!-- If a message exists in the session locker,
show the notification UI -->
<?php if (isset($_SESSION['message'])): ?>
  <!-- This controls visibility of the notification container by applying "show" class and styling of the notification container "notification-container" class -->
  <!-- Always apply notification-container class by default [<div class="notification-container"]
AND ALSO apply "show" class IF message exists -->
  <div class="notification-container <?php echo isset($_SESSION['message']) ? "show" : '' ?>">
    <!-- This controls the color/style of the message -->
    <div class="notification <?php echo $_SESSION['msg_type']; ?>">
      <!-- This displays the actual message text -->
      <?php echo $_SESSION['message']; ?>
      <!-- Delete the message so it doesn't show again after refresh -->
      <?php unset($_SESSION['message']); ?>

    </div>
  </div>
<?php else: ?>
<?php endif; ?>







<!-- === CUSTOM MODAL POPUP DELETE SECONDARY === -->
<!-- this element is outside <main> and has position: fixed; AND transform: translateX(-50%); -->
<!-- this is important for positioning an element if you plan to take it out of flow -->
<!-- while this <div> has position fixed, IF it were to be inside a parent ex: <main> with its position transformed fixed; the div would loose its own positioning and take that of the parent <main>  -->
<!-- position: fixed on a child is sensitive to transformed ancestors -->
<div id="confirm-modal" class="modal-wrapper">
  <div class="modal-content">
    <h2 class="modal-heading">delete task</h2>
    <p class="modal-text">are you sure you want to delete task?</p>


    <form method="POST" class="modal-btns">


      <input
        type="hidden"
        name="id"
        id="modal-task-id" />


      <button type="button"
        onclick="closeModal()">cancel</button>
      <button type="submit" name="modal_delete_task">delete</button>
    </form>
  </div>
</div>


<!-- === MAIN === -->
<main class="index-page-wrapper">

  <!-- === MAIN CONTENT WRAPPER === -->
  <div class="content-wrapper">
    <div class="primary-wrapper">
      <h1 class="primary">todo app</h1>
    </div>

    <!-- === ADD TASK FORM === -->
    <form class="task-form__wrapper" method="POST">
      <input
        class="enter-new-task__input-field"
        type="text"
        name="task_name"
        placeholder="enter a new task"
        required />
      <div class="tsk-btn__wrapper">
        <button type="submit" name='add_task_btn_trigger' class="add-tsk-btn">add task</button>
      </div>
    </form>

    <!-- === DISPLAY TASKS === -->
    <ul class="task-list">
      <!-- $tasks = boxes delivered to you -->
      <!-- $task = the contents of one box -->
      <!-- fetch_assoc() = open one box at a time -->
      <?php while ($task = $tasks->fetch_assoc()): ?>
        <li class="task-item__contents">
          <!-- TASK NAME FROM DB LOOPED INTO SPAN-->
          <!-- $task = one database row -->
          <!-- is_completed = column value -->
          <!-- 1 means completed -->
          <!-- 0 means not completed -->
          <!-- add CSS class conditionally -->
          <!-- If it’s 1 → add CSS class "completed" -->
          <!-- If it’s 0 '' → add "not_completed" class -->
          <!-- $task['task'] is the task text column value -->
          <!-- The <span> shows the task text -->
          <!-- CSS changes the look when completed -->
          <span class="<?php echo $task['is_completed'] ? 'completed' : 'not-completed'; ?>">
            <?php echo $task['task']; ?></span>

          <div class="task-items">
            <!-- COMPLETE TASK -->
            <!-- !$task['is_completed'] -> If this task is NOT completed -->
            <!-- What the UI should show (logic rules) -->
            <!-- Task is NOT completed (0) -->
            <!-- You can complete it -->
            <!-- You cannot undo something that isn’t done yet -->
            <!-- Show Complete -->
            <!-- Hide Undo -->
            <!-- OR -->
            <!-- Task IS completed (1) -->
            <!-- You cannot complete again -->
            <!-- You can undo completion -->
            <?php if (!$task['is_completed']): ?>
              <form class="inline-form" method="POST">
                <input type="hidden" name="id" value="<?php echo $task['id']; ?>" />
                <button class="task-btn complete-btn" type="submit" name="complete_task">complete</button>
              </form>
            <?php else: ?>
              <!-- UNDO COMPLETED TASK -->
              <form class="inline-form" method="POST">
                <input
                  type="hidden"
                  name="id"
                  value="<?php echo $task['id']; ?>" />
                <button class="task-btn undo-btn" type="submit" name="undo_complete_task">undo</button>
              </form>
            <?php endif; ?>


            <!-- DELETE TASK PRIMARY -->
            <!-- openModal is the function that sends the id to js -->
            <!-- this button doesnt send any data to php but only opens modal via js -->
            <!-- why? because of the type="button" -->
            <button
              onclick="openModal(<?php echo $task['id']; ?>)"
              class="task-btn delete-btn"
              type="button">delete
            </button>
          </div>
        </li>
      <?php endwhile; ?>
    </ul>
  </div>
</main>

<!-- CONNECT JAVASCRIPT -->
<script defer src="javascript/file.js"></script>


<?php
include "partials/footer.php";
?>