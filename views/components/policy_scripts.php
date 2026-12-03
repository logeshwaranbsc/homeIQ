<script>
document.addEventListener('DOMContentLoaded', function () {
  var progressBar = document.getElementById('hiqPolicyProgress');
  var tocLinks = Array.prototype.slice.call(document.querySelectorAll('.hiq-policy-toc-list a'));
  var sections = Array.prototype.slice.call(document.querySelectorAll('.hiq-policy-section[id]'));

  function updateProgress() {
    if (!progressBar) return;
    var scrollTop = window.scrollY || document.documentElement.scrollTop;
    var docHeight = document.documentElement.scrollHeight - window.innerHeight;
    var pct = docHeight > 0 ? Math.min(100, Math.max(0, (scrollTop / docHeight) * 100)) : 0;
    progressBar.style.width = pct + '%';
  }

  window.addEventListener('scroll', updateProgress, { passive: true });
  updateProgress();

  if ('IntersectionObserver' in window && sections.length && tocLinks.length) {
    var linkMap = {};
    tocLinks.forEach(function (link) {
      var hash = link.getAttribute('href');
      if (hash && hash.charAt(0) === '#') {
        linkMap[hash.slice(1)] = link;
      }
    });

    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          tocLinks.forEach(function (l) { l.classList.remove('is-active'); });
          var activeLink = linkMap[entry.target.id];
          if (activeLink) activeLink.classList.add('is-active');
        }
      });
    }, { rootMargin: '-18% 0px -70% 0px', threshold: 0 });

    sections.forEach(function (sec) { observer.observe(sec); });
  }
});
</script>
