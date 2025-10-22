<div id="leadModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeLeadModal()">&times;</span>
    <h2>Create/Edit Lead</h2>
    <form id="leadForm">
      <div class="form-group">
        <label>Name*</label>
        <input type="text" name="name" required />
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required />
      </div>
      <div class="form-group">
        <label>Source</label>
        <select name="source">
          <option>Website</option>
          <option>Email</option>
          <option>Referral</option>
          <option>Ad Campaign</option>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option>New</option>
          <option>Qualified</option>
          <option>Converted</option>
          <option>Lost</option>
        </select>
      </div>
      <div class="form-group">
        <label>Assigned To</label>
        <input type="text" name="assigned_to" />
      </div>
      <div class="form-group">
        <label>Created Date</label>
        <input type="date" name="created_date" />
      </div>
      <div class="form-group">
        <button class="btn add-btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
