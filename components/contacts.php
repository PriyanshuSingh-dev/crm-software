<?php 
include '../includes/header.php'; 
?>

<div class="layout">
  <?php include '../sidebar.php'; ?>

  <main class="main-content">
    <section class="contacts-header">
      <h1>Contacts</h1>
      <div class="contact-actions">
        <button class="btn import-btn"><i class="fas fa-upload"></i> Import</button>
        <button class="btn export-btn"><i class="fas fa-download"></i> Export</button>
        <button class="btn add-btn" onclick="openContactModal()"><i class="fas fa-user-plus"></i> Add New Contact</button>
      </div>
      <div class="contact-filters">
        <input type="text" class="search-input" placeholder="Search name, phone, email..." />
        <select class="filter-select">
          <option>All Contacts</option>
          <option>My Contacts</option>
          <option>Unassigned Contacts</option>
        </select>
        <button class="btn filter-btn"><i class="fas fa-filter"></i> Advanced Filters</button>
      </div>
    </section>
    
    <?php include 'contacts-list.php'; ?>
    <?php include 'contacts-add.php'; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function openContactModal() {
  document.getElementById("contactModal").style.display = "block";
}
function closeContactModal() {
  document.getElementById("contactModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("contactModal");
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
