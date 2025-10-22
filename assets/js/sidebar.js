document.addEventListener('DOMContentLoaded', function() {
  const sidebar = document.getElementById('sidebarMenu');
  const hamburger = document.getElementById('sidebarToggle');
  let overlay = document.getElementById('sidebarOverlay');

  // Only create overlay if not present
  if (!overlay) {
    overlay = document.createElement('div');
    overlay.id = 'sidebarOverlay';
    overlay.style.display = 'none';
    overlay.style.position = 'fixed';
    overlay.style.top = '0';
    overlay.style.left = '0';
    overlay.style.width = '100vw';
    overlay.style.height = '100vh';
    overlay.style.background = 'rgba(0,0,0,0.4)';
    overlay.style.zIndex = '900';
    document.body.appendChild(overlay);
  }

  hamburger.addEventListener('click', function() {
    sidebar.classList.toggle('open');
    overlay.style.display = sidebar.classList.contains('open') ? 'block' : 'none';
  });

  overlay.addEventListener('click', function() {
    sidebar.classList.remove('open');
    overlay.style.display = 'none';
  });
});
