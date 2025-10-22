<?php 
include '../includes/header.php'; 
?>

<div class="layout">
  <?php include '../sidebar.php'; ?>

  <main class="main-content">
    <section class="companies-header">
      <h1>Companies</h1>
      <div class="company-actions">
        <button class="btn import-btn"><i class="fas fa-upload"></i> Import</button>
        <button class="btn export-btn"><i class="fas fa-download"></i> Export</button>
        <button class="btn add-btn" onclick="openCompanyModal()"><i class="fas fa-building"></i> Add New Company</button>
      </div>
      <div class="company-filters">
        <input type="text" class="search-input" placeholder="Search name, phone, city..." />
        <select class="filter-select">
          <option>All Companies</option>
          <option>My Companies</option>
          <option>Unassigned</option>
        </select>
        <button class="btn filter-btn"><i class="fas fa-filter"></i> Advanced Filters</button>
      </div>
    </section>
    
    <section class="companies-list-table">
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" /></th>
            <th>Company Name</th>
            <th>Company Owner</th>
            <th>Create Date</th>
            <th>Phone Number</th>
            <th>Last Activity Date</th>
            <th>City</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox" /></td>
            <td><a href="#" class="company-link">HubSpot</a></td>
            <td>No owner</td>
            <td>Today at 10:27 AM</td>
            <td>--</td>
            <td>Today at 10:27 AM</td>
            <td>--</td>
            <td>
              <button class="btn edit" onclick="openCompanyModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="companies-pagination">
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
    <?php include 'companies-add.php'; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function openCompanyModal() {
  document.getElementById("companyModal").style.display = "block";
}
function closeCompanyModal() {
  document.getElementById("companyModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("companyModal");
  if (event.target === modal) { modal.style.display = "none"; }
}
</script>
