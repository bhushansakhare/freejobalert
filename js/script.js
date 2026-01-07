
// OPEN PANEL ON CLICK
document.querySelectorAll('.category-item').forEach(item => {
  item.addEventListener('click', () => {
    const panelId = item.dataset.panel;
    // Close all panels first
    document.querySelectorAll('.overlay-panel').forEach(p => p.classList.remove('active'));
    // Open clicked panel
    document.getElementById(panelId).classList.add('active');
  });
});

// CLOSE PANEL
document.querySelectorAll('.close-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.parentElement.classList.remove('active');
  });
});
