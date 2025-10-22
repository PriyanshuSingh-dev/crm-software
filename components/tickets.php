<?php
include '../includes/header.php';
?>

<div class="layout">
  <?php include '../sidebar.php'; ?>

  <main class="main-content">
    <section class="tickets-header">
      <h1>Tickets</h1>
      <div class="ticket-actions">
        <button class="btn import-btn"><i class="fas fa-upload"></i> Import</button>
        <!-- <button class="btn export-btn"><i class="fas fa-download"></i> Export</button> -->
        <button class="btn add-btn" onclick="openTicketModal()"><i class="fas fa-ticket-alt"></i> Create Ticket</button>
      </div>
      <div class="ticket-filters">
        <select class="filter-select">
          <option>All Pipelines</option>
          <option>Support Pipeline</option>
        </select>
        <select class="filter-select">
          <option>All Tickets</option>
        </select>
        <input type="text" class="search-input" placeholder="Search ID, name, or desc..." />
        <button class="btn filter-btn"><i class="fas fa-filter"></i> Advanced Filters</button>
      </div>
    </section>

    <section class="tickets-list-table">
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" /></th>
            <th>Ticket Name</th>
            <th>Pipeline</th>
            <th>Ticket Status</th>
            <th>Create Date</th>
            <th>Priority</th>
            <th>Ticket Owner</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox" /></td>
            <td><a href="#" class="ticket-link">My ticket</a></td>
            <td>Support Pipeline</td>
            <td>New (Support Pipeline)</td>
            <td>Today at 5:18 PM</td>
            <td><span class="priority high">High</span></td>
            <td>Admin</td>
            <td>
              <button class="btn edit" onclick="openTicketModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="tickets-pagination">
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
    <?php include 'tickets-add.php'; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function openTicketModal() {
  document.getElementById("ticketModal").style.display = "block";
}
function closeTicketModal() {
  document.getElementById("ticketModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("ticketModal");
  if (event.target === modal) { modal.style.display = "none"; }
}
</script>
