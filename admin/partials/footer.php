</main>
<script>
(function(){
  var btn = document.getElementById('adminMobileToggle');
  var side = document.getElementById('adminSidebar');
  var back = document.getElementById('adminSidebarBackdrop');
  if (!btn || !side) return;
  function open(){ side.classList.add('is-open'); if(back) back.classList.add('is-open'); document.body.style.overflow='hidden'; }
  function close(){ side.classList.remove('is-open'); if(back) back.classList.remove('is-open'); document.body.style.overflow=''; }
  function toggle(){ side.classList.contains('is-open') ? close() : open(); }
  btn.addEventListener('click', toggle);
  if (back) back.addEventListener('click', close);
  side.querySelectorAll('a').forEach(function(a){ a.addEventListener('click', function(){ if (window.innerWidth <= 600) close(); }); });
})();
</script>
</body></html>
