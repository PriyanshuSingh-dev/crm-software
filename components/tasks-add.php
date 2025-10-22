<div id="taskModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeTaskModal()">&times;</span>
    <h2>Create Task</h2>
    <form id="taskForm">
      <div class="form-group">
        <label>Title*</label>
        <input type="text" name="title" required />
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option>New</option>
          <option>Completed</option>
        </select>
      </div>
      <div class="form-group">
        <label>Associated Contact</label>
        <input type="text" name="contact" />
      </div>
      <div class="form-group">
        <label>Associated Company</label>
        <input type="text" name="company" />
      </div>
      <div class="form-group">
        <label>Task Type</label>
        <select name="type">
          <option>Call</option>
          <option>Email</option>
          <option>Meeting</option>
        </select>
      </div>
      <div class="form-group">
        <label>Due Date</label>
        <input type="date" name="due_date" />
      </div>
      <div class="form-group">
        <button class="btn add-btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
