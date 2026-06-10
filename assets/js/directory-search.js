(function () {
  function init() {
    var searchInput = document.getElementById('dir-search');
    var filterBtns  = document.querySelectorAll('.dir-filter-btn');
    var cards       = document.querySelectorAll('.dir-card');
    var countEl     = document.getElementById('dir-count');
    var emptyEl     = document.getElementById('dir-empty');
    var grid        = document.getElementById('dir-grid');

    if (!searchInput || !cards.length) return;

    var activeFilter = 'All';
    var searchQuery  = '';

    function updateCount(visible) {
      if (countEl) {
        countEl.textContent = visible + ' classmate' + (visible !== 1 ? 's' : '') + ' found';
      }
    }

    function applyFilters() {
      var visible = 0;
      cards.forEach(function (card) {
        var nameMatch = !searchQuery || card.dataset.name.includes(searchQuery);
        var cityMatch = !searchQuery || card.dataset.city.includes(searchQuery);
        var occMatch  = !searchQuery || card.dataset.occupation.includes(searchQuery);
        var textMatch = nameMatch || cityMatch || occMatch;

        var stateMatch = activeFilter === 'All' || card.dataset.state === activeFilter;

        if (textMatch && stateMatch) {
          card.style.display = '';
          visible++;
        } else {
          card.style.display = 'none';
        }
      });

      updateCount(visible);

      if (emptyEl) {
        emptyEl.style.display = visible === 0 ? '' : 'none';
      }
      if (grid) {
        grid.style.display = visible === 0 ? 'none' : '';
      }
    }

    searchInput.addEventListener('input', function () {
      searchQuery = this.value.toLowerCase().trim();
      applyFilters();
    });

    filterBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        filterBtns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        activeFilter = btn.dataset.filter;
        applyFilters();
      });
    });

    // Initial count
    updateCount(cards.length);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
