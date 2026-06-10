(function () {
  function init() {
    var btn   = document.getElementById('music-toggle');
    var panel = document.getElementById('music-panel');
    if (!btn || !panel) return;

    btn.addEventListener('click', function () {
      var isOpen = !panel.hidden;
      if (isOpen) {
        panel.hidden = true;
        btn.classList.remove('open');
        btn.title = 'Open 2007 playlist';
        btn.setAttribute('aria-label', 'Open Raider Soundtrack');
      } else {
        panel.hidden = false;
        btn.classList.add('open');
        btn.title = 'Close player';
        btn.setAttribute('aria-label', 'Close Raider Soundtrack');
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
