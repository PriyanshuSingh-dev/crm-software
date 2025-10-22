<div id="companyModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeCompanyModal()">&times;</span>
    <h2>Add New Company</h2>
    <form id="companyForm">
      <div class="form-group">
        <label>Company Name*</label>
        <input type="text" name="company_name" required />
      </div>
      <div class="form-group">
        <label>Owner</label>
        <input type="text" name="owner" />
      </div>
      <div class="form-group">
        <label>Phone Number</label>
        <input type="text" name="phone" />
      </div>
      <div class="form-group">
        <label>Create Date</label>
        <input type="date" name="create_date" />
      </div>
      <div class="form-group">
        <label>Last Activity Date</label>
        <input type="date" name="last_activity" />
      </div>
      <div class="form-group">
        <label>City</label>
        <input type="text" name="city" />
      </div>
      <div class="form-group">
        <button class="btn add-btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
