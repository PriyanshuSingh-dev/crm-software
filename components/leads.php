<?php include '../includes/header.php'; ?>

<div class="layout">
  <?php include '../sidebar.php'; ?>

  <main class="main-content">
    <section class="leads-header">
      <h1>Leads</h1>
      <div class="leads-actions">
        <button class="btn add-btn" onclick="openLeadModal()"><i class="fas fa-lightbulb"></i> Add Lead</button>
        <button class="btn import-btn"><i class="fas fa-upload"></i> Import Leads</button>
        <button class="btn export-btn"><i class="fas fa-download"></i> Export</button>
      </div>
      <div class="leads-filters">
        <input type="text" class="search-input" placeholder="Search lead name/email..." />
        <select class="filter-select">
          <option>Status</option>
          <option>New</option>
          <option>Qualified</option>
          <option>Converted</option>
          <option>Lost</option>
        </select>
        <select class="filter-select">
          <option>Source</option>
          <option>Website</option>
          <option>Email</option>
          <option>Referral</option>
          <option>Ad Campaign</option>
        </select>
        <select class="filter-select">
          <option>Assigned To</option>
          <option>Unassigned</option>
          <option>Admin</option>
        </select>
        <button class="btn filter-btn"><i class="fas fa-filter"></i> Advanced Filters</button>
      </div>
    </section>

    <section class="leads-overview">
      <div class="overview-card">
        <h4>New Leads</h4>
        <p>21</p>
      </div>
      <div class="overview-card">
        <h4>Qualified</h4>
        <p>12</p>
      </div>
      <div class="overview-card">
        <h4>Converted</h4>
        <p>3</p>
      </div>
      <div class="overview-card">
        <h4>Lost</h4>
        <p>5</p>
      </div>
      <div class="overview-card">
        <h4>Conversion Rate</h4>
        <p>11%</p>
      </div>
    </section>

    <section class="leads-list-table">
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" /></th>
            <th>Name</th>
            <th>Email</th>
            <th>Source</th>
            <th>Status</th>
            <th>Assigned To</th>
            <th>Created Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox" /></td>
            <td><a href="#" class="lead-link">Sumeet Arora</a></td>
            <td>sumeet@example.com</td>
            <td>Website</td>
            <td><span class="status new">New</span></td>
            <td>Admin</td>
            <td>Oct 21, 2025</td>
            <td>
              <button class="btn edit" onclick="openLeadModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
          <tr>
            <td><input type="checkbox" /></td>
            <td><a href="#" class="lead-link">Riya Sharma</a></td>
            <td>riya@email.com</td>
            <td>Email</td>
            <td><span class="status converted">Converted</span></td>
            <td>Admin</td>
            <td>Oct 19, 2025</td>
            <td>
              <button class="btn edit" onclick="openLeadModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="leads-pagination">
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
    <?php include 'leads-add.php'; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function openLeadModal() {
  document.getElementById("leadModal").style.display = "block";
}
function closeLeadModal() {
  document.getElementById("leadModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("leadModal");
  if (event.target === modal) { modal.style.display = "none"; }
}
</script>
