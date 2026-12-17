/* Cobra · selector de plataforma del reproductor en vivo. */
document.querySelectorAll('[data-reproductor]').forEach(function (r) {
  var marco = r.querySelector('iframe');
  r.querySelectorAll('[data-src]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (b.getAttribute('aria-pressed') === 'true') return;
      r.querySelectorAll('[data-src]').forEach(function (o) { o.setAttribute('aria-pressed', o === b ? 'true' : 'false'); });
      marco.src = b.getAttribute('data-src');
    });
  });
});
