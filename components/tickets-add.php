<div id="ticketModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeTicketModal()">&times;</span>
    <h2>Create Ticket</h2>
    <form id="ticketForm">
      <div class="form-group">
        <label>Ticket Name*</label>
        <input type="text" name="ticket_name" required />
      </div>
      <div class="form-group">
        <label>Pipeline</label>
        <input type="text" name="pipeline" />
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option>New</option>
          <option>Open</option>
          <option>Closed</option>
        </select>
      </div>
      <div class="form-group">
        <label>Create Date</label>
        <input type="date" name="create_date" />
      </div>
      <div class="form-group">
        <label>Priority</label>
        <select name="priority">
          <option>Low</option>
          <option>Medium</option>
          <option>High</option>
        </select>
      </div>
      <div class="form-group">
        <label>Ticket Owner</label>
        <input type="text" name="owner" />
      </div>
      <div class="form-group">
        <button class="btn add-btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
