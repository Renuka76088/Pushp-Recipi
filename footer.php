<footer class="foot" id="contact">
  <img class="flogo" src="<?php echo pushp_img( 'logo.png' ); ?>" alt="Pushp Brand">
  <h2>Show Some Love on:</h2>
  <div class="social">
    <a href="#" aria-label="Instagram"><img data-nozoom src="<?php echo pushp_img( 'instagram.png' ); ?>" alt=""></a>
    <a href="#" aria-label="Facebook"><img data-nozoom src="<?php echo pushp_img( 'facebook.png' ); ?>" alt=""></a>
    <a href="#" aria-label="X"><img data-nozoom src="<?php echo pushp_img( 'x.png' ); ?>" alt=""></a>
  </div>
  <h3>Never Miss A Recipe!</h3>
  <p>Join thousands of subscribers and get our best recipes delivered each week!</p>
  <div class="sub">
    <form onsubmit="return false">
      <input type="email" placeholder="Your Email Address" aria-label="Email">
      <button type="submit">Subscribe</button>
    </form>
  </div>
</footer>
<script>
var vid = document.querySelector('.video video'), snd = document.querySelector('.sound');
if (snd) snd.onclick = function () {
  vid.muted = !vid.muted; vid.play();
  snd.textContent = vid.muted ? 'Turn sound on' : 'Turn sound off';
};
document.querySelectorAll('.row').forEach(function (row) {
  var t = row.querySelector('.track');
  row.querySelectorAll('[data-dir]').forEach(function (b) {
    b.onclick = function () { t.scrollBy({ left: b.dataset.dir * t.clientWidth * 0.9, behavior: 'smooth' }); };
  });
});
document.querySelectorAll('.cats button').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var on = btn.getAttribute('aria-pressed') !== 'true';
    document.querySelectorAll('.cats button').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); });
    btn.setAttribute('aria-pressed', on);
    document.querySelectorAll('.card').forEach(function (c) {
      c.hidden = on && c.dataset.meal !== btn.textContent.trim();
    });
    document.querySelectorAll('.track').forEach(function (t) { t.scrollLeft = 0; });
  });
});
if ('IntersectionObserver' in window) {
  var io = new IntersectionObserver(function (list) {
    list.forEach(function (e) { if (e.isIntersecting) { e.target.classList.remove('wait'); io.unobserve(e.target); } });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('wait'); io.observe(el); });
}
</script>
<script>
(function () {
  var lb = document.createElement('dialog'), big = new Image();
  lb.className = 'zoom'; lb.appendChild(big); document.body.appendChild(lb);
  lb.onclick = function () { lb.close(); };
  document.addEventListener('click', function (e) {
    var t = e.target;
    if (t.closest('.hero2') && !t.closest('a,button')) t = document.querySelector('.hero2 > img');
    if (!t || t.tagName !== 'IMG' || t === big || t.hasAttribute('data-nozoom') || t.closest('a,button')) return;
    big.src = t.src; big.alt = t.alt; lb.showModal();
  });
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
