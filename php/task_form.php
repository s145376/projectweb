<?php
/* =====================================================================
   task_form.php  –  The task form, shared by manage_tasks.php (add)
   and update_task.php (edit). Before including this file, the page sets:
     $formAction  – the PHP page that receives the form
     $task        – an array with the values to show in the boxes
     $buttonText  – the text of the submit button
     $showStatus  – true to show the Status select box (only when editing)
   ===================================================================== */
?>
<form action="<?php echo h($formAction); ?>" method="post" class="row g-3">
  <?php if (isset($task['id'])) { ?><input type="hidden" name="id" value="<?php echo (int) $task['id']; ?>" /><?php } ?>
  <input type="hidden" name="from_page" value="manage" />
  <div class="col-12">
    <label for="task_title" class="form-label">Task title</label>
    <input type="text" class="form-control" id="task_title" name="task_title" required="required" minlength="2" maxlength="150" value="<?php echo h($task['title']); ?>" />
  </div>
  <div class="col-md-6">
    <label for="task_workspace" class="form-label">Course / category</label>
    <select class="form-select" id="task_workspace" name="task_workspace"><?php echo courseOptions($conn, $task['course']); ?></select>
  </div>
  <div class="col-md-6">
    <label for="task_type" class="form-label">Task type</label>
    <select class="form-select" id="task_type" name="task_type">
      <?php foreach ($TASK_TYPES as $value => $label) {
          echo '<option value="' . $value . '"' . ($value === $task['task_type'] ? ' selected="selected"' : '') . '>' . $label . '</option>';
      } ?>
    </select>
  </div>
  <div class="col-md-4">
    <label for="task_due_date" class="form-label">Due date</label>
    <input type="date" class="form-control" id="task_due_date" name="task_due_date" required="required" value="<?php echo h($task['due_date']); ?>" />
  </div>
  <div class="col-md-4">
    <label for="task_due_time" class="form-label">Due time</label>
    <input type="time" class="form-control" id="task_due_time" name="task_due_time" required="required" value="<?php echo h(substr($task['due_time'], 0, 5)); ?>" />
  </div>
  <div class="col-md-4">
    <label for="task_priority" class="form-label">Priority</label>
    <select class="form-select" id="task_priority" name="task_priority">
      <?php foreach ($PRIORITIES as $p) {
          echo '<option value="' . $p . '"' . ($p === $task['priority'] ? ' selected="selected"' : '') . '>' . $p . '</option>';
      } ?>
    </select>
  </div>
  <?php if ($showStatus) { ?>
  <div class="col-md-4">
    <label for="task_status" class="form-label">Status</label>
    <select class="form-select" id="task_status" name="task_status">
      <option value="Not completed"<?php echo $task['status'] === 'Not completed' ? ' selected="selected"' : ''; ?>>Not completed</option>
      <option value="Completed"<?php echo $task['status'] === 'Completed' ? ' selected="selected"' : ''; ?>>Completed</option>
    </select>
  </div>
  <?php } ?>
  <div class="col-12">
    <label for="task_notes" class="form-label">Notes (optional)</label>
    <textarea class="form-control" id="task_notes" name="task_notes" rows="2" maxlength="500"><?php echo h($task['notes'] ?? ''); ?></textarea>
  </div>
  <div class="col-12 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><?php echo h($buttonText); ?></button>
    <a class="btn btn-outline-secondary" href="manage_tasks.php">Cancel</a>
  </div>
</form>
