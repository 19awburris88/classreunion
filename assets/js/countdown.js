(function () {
  var REUNION_DATE = new Date('2027-07-19T18:00:00');

  function getTimeLeft() {
    var diff = REUNION_DATE - Date.now();
    if (diff <= 0) return { days: 0, hours: 0, minutes: 0, seconds: 0 };
    return {
      days:    Math.floor(diff / 86400000),
      hours:   Math.floor((diff / 3600000) % 24),
      minutes: Math.floor((diff / 60000) % 60),
      seconds: Math.floor((diff / 1000) % 60),
    };
  }

  function pad(n) {
    return String(n).padStart(2, '0');
  }

  function buildCountdown(container) {
    if (!container) return;
    var units  = ['days', 'hours', 'minutes', 'seconds'];
    var labels = ['Days', 'Hours', 'Min', 'Sec'];

    container.innerHTML = '';
    container.className = 'countdown-wrap';

    var els = {};
    units.forEach(function (unit, i) {
      var wrap = document.createElement('div');
      wrap.className = 'countdown-unit';

      var box = document.createElement('div');
      box.className = 'countdown-box';
      box.textContent = '00';

      var label = document.createElement('span');
      label.className = 'countdown-label';
      label.textContent = labels[i];

      wrap.appendChild(box);
      wrap.appendChild(label);
      container.appendChild(wrap);
      els[unit] = box;
    });

    return els;
  }

  function init() {
    var containers = document.querySelectorAll('#countdown-large, .countdown-wrap[data-countdown]');
    if (!containers.length) {
      var el = document.getElementById('countdown-large');
      if (!el) return;
      containers = [el];
    }

    containers.forEach(function (container) {
      var els = buildCountdown(container);
      if (!els) return;

      function tick() {
        var t = getTimeLeft();
        els.days.textContent    = pad(t.days);
        els.hours.textContent   = pad(t.hours);
        els.minutes.textContent = pad(t.minutes);
        els.seconds.textContent = pad(t.seconds);
      }

      tick();
      setInterval(tick, 1000);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
