<?php include '../includes/header.php'; ?>

<div class="layout">
  <?php include '../sidebar.php'; ?>

  <main class="main-content">
    <section class="marketing-header">
      <h1>Marketing & Campaigns</h1>
      <div class="marketing-actions">
        <button class="btn add-btn" onclick="openMarketingModal()"><i class="fas fa-bullhorn"></i> Create Campaign</button>
        <button class="btn import-btn"><i class="fas fa-upload"></i> Import Leads</button>
        <button class="btn export-btn"><i class="fas fa-download"></i> Export Data</button>
      </div>
      <div class="marketing-filters">
        <input type="text" class="search-input" placeholder="Search campaign, lead, email..." />
        <select class="filter-select">
          <option>Status</option>
          <option>Active</option>
          <option>Paused</option>
          <option>Completed</option>
        </select>
        <button class="btn filter-btn"><i class="fas fa-filter"></i> Advanced Filters</button>
      </div>
    </section>

    <section class="marketing-overview">
      <div class="overview-card">
        <h4>Total Campaigns</h4>
        <p>6</p>
      </div>
      <div class="overview-card">
        <h4>Active Leads</h4>
        <p>152</p>
      </div>
      <div class="overview-card">
        <h4>Emails Scheduled</h4>
        <p>32</p>
      </div>
      <div class="overview-card">
        <h4>SMS Scheduled</h4>
        <p>14</p>
      </div>
      <div class="overview-card">
        <h4>Conversion Rate</h4>
        <p>12%</p>
      </div>
    </section>

    <section class="marketing-list-table">
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" /></th>
            <th>Campaign Name</th>
            <th>Category</th>
            <th>Status</th>
            <th>Start Date</th>
            <th>Leads Generated</th>
            <th>Email/SMS Sent</th>
            <th>Conversion</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox" /></td>
            <td><a href="#" class="campaign-link">Diwali Offers</a></td>
            <td>Email Blast</td>
            <td><span class="status active">Active</span></td>
            <td>Oct 15, 2025</td>
            <td>46</td>
            <td>300/120</td>
            <td>9%</td>
            <td>
              <button class="btn edit" onclick="openMarketingModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td><input type="checkbox" /></td>
            <td><a href="#" class="campaign-link">Trading Webinar</a></td>
            <td>Lead Magnet</td>
            <td><span class="status completed">Completed</span></td>
            <td>Oct 2, 2025</td>
            <td>81</td>
            <td>210/60</td>
            <td>14%</td>
            <td>
              <button class="btn edit" onclick="openMarketingModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="marketing-pagination">
        <button class="btn pagination-prev" disabled>Prev</button>
        <span>1</span>
        <button class="btn pagination-next">Next</button>
        <select>
          <option>25 per page</option>
          <option>50 per page</option>
          <option>100 per page</option>
        </select>
      </div>
    </section>
    <?php include 'marketing-add.php'; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function openMarketingModal() {
  document.getElementById("marketingModal").style.display = "block";
}
function closeMarketingModal() {
  document.getElementById("marketingModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("marketingModal");
  if (event.target === modal) { modal.style.display = "none"; }
}
</script>
