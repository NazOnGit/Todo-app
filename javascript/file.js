function openModal(taskId) {
  // we say look for a hidden input by its id "modal-task-id"
  // add the column value from the button pressed coming from:
  // delete task primary button
  // onclick="openModal(<?php echo $task['id']; ?>)"
  // So this from CUSTOM MODAL POPUP DELETE SECONDARY:
  // <input type="hidden" name="id" id="modal-task-id">
  // becomes:
  // <input type="hidden" name="id" id="modal-task-id" value="7"></input>
  document.getElementById("modal-task-id").value = taskId;
  document.body.classList.add("modal-open");
}
function closeModal() {
  document.body.classList.remove("modal-open");
}
