<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CRM Dashboard</title>

  <!-- External CSS for main styling -->
  <link rel="stylesheet" href="assets/css/style.css" />

  <!-- FontAwesome for icons -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    integrity="sha512-p0Pt6D0E7Ejxg2UhTZR6gCzU4jvEvs5D7AA93HrAq1OlYGBhtnSX3sd7O7dF0XKjtXvt2rWLMkYfgWh9rVFlBw=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  />
</head>
<body>
  <?php include 'includes/header.php'; ?>

  <div class="layout">
    <?php include 'sidebar.php'; ?>

 <main class="main-content">
  <!-- Dashboard Welcome -->
  <section class="welcome-section">
    <h1>Welcome, User!</h1>
    <p>Your CRM at a glance.</p>
  </section>

  <!-- Stats Cards -->
  <section class="stats-cards">
    <!-- As is: Contacts, Companies, Deals, Tickets -->
    ...
  </section>

  <!-- Shortcuts / Quick Actions -->
  <section class="quick-actions">
    <button class="action-btn"><i class="fas fa-user-plus"></i> Add New Contact</button>
    <button class="action-btn"><i class="fas fa-handshake"></i> Quick Deal Entry</button>
    <button class="action-btn"><i class="fas fa-ticket-alt"></i> Create Ticket</button>
    <button class="action-btn"><i class="fas fa-tasks"></i> Add Task</button>
  </section>

  <!-- Mini Analytics / Charts (placeholder for bar, pie etc.) -->
  <section class="mini-charts">
    <div class="chart-card">
  <h4>Deals by Stage</h4>
  <ul style="list-style: disc; padding-left: 1rem; text-align:left;">
    <li>New: 5</li>
    <li>Proposal: 2</li>
    <li>Won: 1</li>
    <li>Lost: 3</li>
  </ul>
</div>

   <div class="chart-card">
  <h4>Tickets by Status</h4>
  <ul style="list-style: disc; padding-left: 1rem; text-align:left;">
    <li>Open: 4</li>
    <li>In Progress: 2</li>
    <li>Resolved: 7</li>
    <li>Closed: 1</li>
  </ul>
</div>

    <div class="chart-card">
  <h4>Sales Funnel</h4>
  <ul style="list-style: disc; padding-left: 1rem; text-align:left;">
    <li>Leads: 10</li>
    <li>Qualified: 6</li>
    <li>Converted: 2</li>
    <li>Lost: 2</li>
  </ul>
</div>

  </section>

  <!-- To-Do & Reminders -->
  <section class="todo-reminders">
    <h2>Today's Tasks & Reminders</h2>
    <ul>
      <li>Follow up with "ABC Corp" at 11:00 AM</li>
      <li>Call scheduled: John Doe at 2:15 PM</li>
      <li>Weekly team review meeting at 4:00 PM</li>
    </ul>
  </section>

  <!-- Notifications Section -->
  <section class="notifications-sec">
    <h2>Notifications</h2>
    <ul>
      <li><span class="notif-dot"></span> New comment on ticket #125</li>
      <li><span class="notif-dot"></span> "XYZ Deal" deadline tomorrow</li>
      <li><span class="notif-dot"></span> App update available v2.5</li>
    </ul>
  </section>

  <!-- Latest Messages Preview -->
  <section class="messages-preview">
    <h2>Latest Messages</h2>
    <ul>
      <li>
        <strong>Amit S:</strong> Can you share the proposal file? <span class="time">2 min ago</span>
      </li>
      <li>
        <strong>Sneha:</strong> Received feedback from client. <span class="time">8 min ago</span>
      </li>
    </ul>
    <a class="view-all" href="components/messaging.php">View All Messages</a>
  </section>

  <!-- Team Performance Panel -->
  <section class="team-performance">
    <h2>Team Performance</h2>
    <div class="team-summary">
      <div>
        <span class="title">Top Performer</span>
        <strong>Rahul Mehra</strong>
        <span>6 deals closed</span>
      </div>
      <div>
        <span class="title">Tickets Resolved</span>
        <strong>18</strong>
      </div>
      <div>
        <span class="title">Tasks Completed (Week)</span>
        <strong>25</strong>
      </div>
    </div>
  </section>

  <!-- Existing Recent Activities Section -->
  <section class="recent-activities">
    ...
  </section>
</main>

  </div>

  <?php include 'includes/footer.php'; ?>

  <!-- Main JS -->
  <script src="assets/js/main.js"></script>
  <script>
var ctx = document.getElementById('dealsStageChart').getContext('2d');
var chart = new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['New', 'Proposal', 'Won', 'Lost'],
    datasets: [{
      data: [5,2,1,3],
      backgroundColor: ['#00adb5','#2196f3','#28a745','#dc3545']
    }]
  }
});
</script>
</body>
</html>
