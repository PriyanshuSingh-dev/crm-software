<div id="marketingModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeMarketingModal()">&times;</span>
    <h2>Create/Edit Campaign</h2>
    <form id="marketingForm">
      <div class="form-group">
        <label>Campaign Name*</label>
        <input type="text" name="campaign_name" required />
      </div>
      <div class="form-group">
        <label>Type</label>
        <select name="type">
          <option>Email Blast</option>
          <option>SMS Push</option>
          <option>Lead Magnet</option>
          <option>Webinar</option>
        </select>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select name="status">
          <option>Active</option>
          <option>Paused</option>
          <option>Completed</option>
        </select>
      </div>
      <div class="form-group">
        <label>Start Date</label>
        <input type="date" name="start_date" />
      </div>
      <div class="form-group">
        <label>Emails/SMS Scheduled</label>
        <input type="text" name="messages" />
      </div>
      <div class="form-group">
        <label>Target Leads</label>
        <input type="number" name="target_leads" />
      </div>
      <div class="form-group">
        <label>Conversion Rate (%)</label>
        <input type="text" name="conversion_rate" />
      </div>
      <div class="form-group">
        <button class="btn add-btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</div>
