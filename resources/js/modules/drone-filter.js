/**
 * Filter tab kategori di daftar produk beranda (#drone-cat-tabs → .drone-row).
 * Diekspos ke window karena dipanggil dari atribut onclick tombol tab.
 */
window.filterDrones = function filterDrones(btn) {
  const cat = (btn.dataset.cat || '').trim();
  const isAll = btn.dataset.all === '1' || cat.toLowerCase() === 'semua';
  
  // Update active class
  document.querySelectorAll('.drone-tab').forEach(t => t.classList.remove('active'));
  btn.classList.add('active');

  // Filter grid cards
  const rows = document.querySelectorAll('.drone-row');
  let visible = 0;
  rows.forEach(row => {
    const rcat = (row.dataset.cat || '').trim();
    const match = isAll || (rcat.toLowerCase() === cat.toLowerCase());
    row.style.display = match ? '' : 'none';
    if (match) {
      row.classList.add('aos-init', 'aos-animate');
      visible++;
    }
  });
  const emptyEl = document.getElementById('drone-empty');
  if (emptyEl) {
    emptyEl.style.display = (visible === 0) ? '' : 'none';
  }
};
