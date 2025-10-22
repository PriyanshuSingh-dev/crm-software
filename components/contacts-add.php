<div id="contactModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeContactModal()">&times;</span>
    <h2>Add New Contact</h2>
    <form id="contactForm">
      <div class="form-group">
        <label>Name*</label>
        <input type="text" name="name" required />
      </div>
      <div class="form-group">
        <label>Email*</label>
        <input type="email" name="email" required />
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone" />
      </div>
      <div class="form-group">
        <label>Company</label>
        <input type="text" name="company" />
      </div>
      <div class="form-group">
        <label>Contact Owner</label>
        <input type="text" name="owner" />
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option>New</option>
          <option>Lead</option>
          <option>Customer</option>
          <option>Inactive</option>
        </select>
      </div>
      <div class="form-group">
        <button class="btn add-btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
