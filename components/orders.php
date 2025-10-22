<?php include '../includes/header.php'; ?>

<div class="layout">
  <?php include '../sidebar.php'; ?>

  <main class="main-content">
    <section class="orders-header">
      <h1>Orders</h1>
      <div class="order-actions">
        <button class="btn import-btn"><i class="fas fa-upload"></i> Import</button>
        <button class="btn export-btn"><i class="fas fa-download"></i> Export</button>
        <button class="btn add-btn" onclick="openOrderModal()"><i class="fas fa-plus"></i> Create Order</button>
      </div>
      <div class="order-filters">
        <select class="filter-select">
          <option>All Pipelines</option>
        </select>
        <input type="text" class="search-input" placeholder="Search orders" />
        <button class="btn filter-btn"><i class="fas fa-filter"></i> Advanced Filters</button>
      </div>
    </section>

    <section class="orders-list-table">
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" /></th>
            <th>Name</th>
            <th>Stage</th>
            <th>Order — Contacts</th>
            <th>Source Store</th>
            <th>Total Price</th>
            <th>Created Date</th>
            <th>Order — Line Items</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox" /></td>
            <td><a href="#" class="order-link">New Order</a></td>
            <td>Open (Order Pipeline)</td>
            <td><a href="#" class="contact-link">Maria Johnson (Sample)</a></td>
            <td>--</td>
            <td>--</td>
            <td>Today at 5:18 PM</td>
            <td>--</td>
            <td>
              <button class="btn edit" onclick="openOrderModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="orders-pagination">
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
    <?php include 'orders-add.php'; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function openOrderModal() {
  document.getElementById("orderModal").style.display = "block";
}
function closeOrderModal() {
  document.getElementById("orderModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("orderModal");
  if (event.target === modal) { modal.style.display = "none"; }
}
</script>
