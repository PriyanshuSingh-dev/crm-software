<?php include '../includes/header.php'; ?>

<div class="layout">
  <?php include '../sidebar.php'; ?>

  <main class="main-content">
    <section class="tasks-header">
      <h1>Tasks</h1>
      <div class="task-actions">
        <button class="btn import-btn"><i class="fas fa-upload"></i> Import</button>
        <button class="btn add-btn" onclick="openTaskModal()"><i class="fas fa-plus"></i> Create Task</button>
      </div>
      <!-- <div class="tasks-sync-banner">
        Want to see your tasks on your Google or Outlook calendar? <a href="#">Go to settings</a>
      </div> -->
      <div class="task-filters">
        <select class="filter-select">
          <option>Assigned to</option>
        </select>
        <select class="filter-select">
          <option>Task type</option>
          <option>Call</option>
          <option>Email</option>
        </select>
        <select class="filter-select">
          <option>Due date</option>
        </select>
        <select class="filter-select">
          <option>Queue</option>
        </select>
        <button class="btn filter-btn"><i class="fas fa-filter"></i> Advanced Filters</button>
        <input type="text" class="search-input" placeholder="Search task title and note..." />
      </div>
    </section>

    <section class="tasks-list-table">
      <table>
        <thead>
          <tr>
            <th><input type="checkbox" /></th>
            <th>Status</th>
            <th>Title</th>
            <th>Associated Contact</th>
            <th>Associated Company</th>
            <th>Last Contacted</th>
            <th>Last Engagement</th>
            <th>Task Type</th>
            <th>Due Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><input type="checkbox" /></td>
            <td><span class="status new">New</span></td>
            <td><a href="#" class="task-link">My Task</a></td>
            <td>--</td>
            <td>--</td>
            <td>--</td>
            <td>--</td>
            <td>Call</td>
            <td>October 24, 2025</td>
            <td>
              <button class="btn edit" onclick="openTaskModal()"><i class="fas fa-edit"></i></button>
              <button class="btn delete"><i class="fas fa-trash"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
      <div class="tasks-pagination">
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
    <?php include 'tasks-add.php'; ?>
  </main>
</div>

<?php include '../includes/footer.php'; ?>

<script>
function openTaskModal() {
  document.getElementById("taskModal").style.display = "block";
}
function closeTaskModal() {
  document.getElementById("taskModal").style.display = "none";
}
window.onclick = function(event) {
  var modal = document.getElementById("taskModal");
  if (event.target === modal) { modal.style.display = "none"; }
}
</script>
