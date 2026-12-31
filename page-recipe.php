<?php
get_header();
$all  = pushp_dishes();
$keys = array_keys( $all );
$key  = isset( $_GET['dish'] ) ? sanitize_title( wp_unslash( $_GET['dish'] ) ) : '';
if ( ! isset( $all[ $key ] ) ) { $key = $keys[0]; }
$d = $all[ $key ];
$i = array_search( $key, $keys, true );
$n = count( $keys );
?>
<?php
$icons = array( 'gobi'=>'&#129382;', 'paneer'=>'&#129472;', 'onion'=>'&#129477;', 'tomato'=>'&#127813;', 'Chilli'=>'&#127798;', 'Masala'=>'&#129474;', 'ginger'=>'&#129476;', 'oil'=>'&#127862;' );
$mins  = array( 3, 5, 5, 2, 10, 2 );
?>
<section class="hero2">
  <?php if ( $d['image'] ) : ?><img src="<?php echo pushp_img( $d['image'] ); ?>" alt="<?php echo esc_attr( $d['name'] ); ?>"><?php endif; ?>
  <div class="wrap">
    <span class="tag">Pushp ki Rasoi</span>
    <h1><?php echo esc_html( $d['name'] ); ?> Recipe</h1>
    <p><?php echo esc_html( $d['desc'] ); ?></p>
    <a class="btn" href="#cook">Start Cooking</a>
    <a class="btn" href="#video">&#9654; Video</a>
    <button type="button" class="save btn">&#9825; Save</button>
  </div>
</section>
<main class="recipe">
  <section class="box info" id="card">
    <div>
      <?php if ( $d['image'] ) : ?><img src="<?php echo pushp_img( $d['image'] ); ?>" alt=""><?php else : ?><div class="thumb"></div><?php endif; ?>
      <div class="acts"><button type="button" class="main" onclick="window.print()">Print Recipe</button></div>
    </div>
    <div>
      <h2><?php echo esc_html( $d['name'] ); ?></h2>
      <p><?php echo esc_html( $d['desc'] ); ?></p>
      <p>Author <b>Pushp Kitchen</b><br>Course <b><?php echo esc_html( $d['meal'] ); ?></b><br>Cuisine <b>Indian</b><br>Difficulty <b><?php echo esc_html( $d['mode'] ); ?></b><br>Servings <b>4</b></p>
    </div>
    <div class="times"><div>Prep<b>10 mins</b></div><div>Cook<b>15 mins</b></div><div>Rest<b>5 mins</b></div><div>Total<b><?php echo esc_html( $d['time'] ); ?></b></div></div>
  </section>

  <section class="box">
    <div class="scale">Servings: <button type="button" class="on" data-x="1">1x</button><button type="button" data-x="2">2x</button><button type="button" data-x="3">3x</button></div>
    <h2>Ingredients</h2>
    <?php foreach ( $d['ingredients'] as $group => $items ) : ?>
      <h3><?php echo esc_html( $group ); ?></h3>
      <div class="ings">
        <?php foreach ( $items as $x ) :
          $ic = '&#127807;';
          foreach ( $icons as $word => $icon ) { if ( false !== strpos( $x[2], $word ) ) { $ic = $icon; break; } } ?>
          <button type="button" class="ing"><i><?php echo $ic; ?></i><span><b data-q="<?php echo esc_attr( $x[0] ); ?>"><?php echo esc_html( $x[0] ); ?></b> <?php echo esc_html( $x[1] . ' ' . $x[2] ); ?></span></button>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </section>

  <section class="box method">
    <h2>Kaise Banayein</h2>
    <ol class="how">
      <?php foreach ( $d['steps'] as $s ) : ?><li><strong><?php echo esc_html( $s[0] ); ?></strong><p><?php echo esc_html( $s[1] ); ?></p></li><?php endforeach; ?>
    </ol>
  </section>

  <section class="cook" id="cook">
    <div class="stage">
      <div class="bars"><?php foreach ( $d['steps'] as $s ) : ?><button type="button" aria-label="Step"></button><?php endforeach; ?></div>
      <b class="big"></b>
    </div>
    <div class="steptext">
      <h2>Cooking Mode</h2>
      <?php foreach ( $d['steps'] as $k => $s ) : $t = isset( $mins[ $k ] ) ? $mins[ $k ] : 5; ?>
        <div class="step" data-min="<?php echo (int) $t; ?>"<?php echo $k ? ' hidden' : ''; ?>>
          <h3>Step <?php echo $k + 1; ?>: <?php echo esc_html( $s[0] ); ?></h3>
          <p><?php echo esc_html( $s[1] ); ?></p>
        </div>
      <?php endforeach; ?>
      <p><button type="button" class="btn timer">&#9654; Start timer</button></p>
      <p><button type="button" class="nav" data-go="-1">&larr; Back</button> <button type="button" class="nav" data-go="1">Next &rarr;</button></p>
    </div>
  </section>

  <section class="thali-box reveal" data-dish="<?php echo esc_attr( $key ); ?>">
    <header><h2>Apni Pushp Thali Banayein</h2><p>Side se Pushp masale chuniye, wo seedhe aapki thali me sajenge.</p></header>
    <div class="shelf">
      <?php foreach ( array( array('Chilli Powder','p1.jpg','#c4141a'), array('Paneer Masala','p2.jpg','#d9822b'), array('Rajma Masala','p3.jpg','#9c3d1f'), array('Garam Masala','p4.jpg','#4a2a1a'), array('Achar Masala','product.png','#d2451e'), array('Cumin Powder','cumin.jpg','#8a6a34') ) as $m ) : ?>
        <button type="button" data-n="<?php echo esc_attr( $m[0] ); ?>" data-img="<?php echo pushp_img( $m[1] ); ?>" data-c="<?php echo esc_attr( $m[2] ); ?>"><img src="<?php echo pushp_img( $m[1] ); ?>" alt=""><span><?php echo esc_html( $m[0] ); ?></span></button>
      <?php endforeach; ?>
    </div>
    <div>
      <div class="thali" aria-live="polite"><div class="centre">Pushp<br>Thali</div></div>
      <p class="msg" role="status"></p>
      <p class="dacts"><button type="button" data-a="save">Thali save karein</button><button type="button" data-a="share">WhatsApp par bhejein</button><button type="button" data-a="clear">Khali karein</button></p>
    </div>
  </section>

  <section class="box tips" id="tips">
    <h2>Tips for <?php echo esc_html( $d['name'] ); ?></h2>
    <?php
    /* Har dish ki apni tips yahan likhein (key = dish ka slug) */
    $dish_tips = array(
      'gobi-paneer' => array( 'Gobi ko namak wale garam paani me 3 minute hi blanch karein.', 'Fry kiya paneer paani me rakhein, soft rahega.', 'Tomato puree ko tel chhodne tak pakayein.', 'Gravy teekhi ho jaye to thodi malai mila dein.' ),
    );
    $page    = get_page_by_path( 'recipe' );
    $visitor = $page ? get_comments( array( 'post_id' => $page->ID, 'type' => 'pushp_tip', 'status' => 'approve', 'meta_key' => 'dish', 'meta_value' => $key ) ) : array();
    ?>
    <ul class="tiplist">
      <?php foreach ( $dish_tips[ $key ] ?? array() as $t ) : ?><li><?php echo esc_html( $t ); ?><cite>Pushp Kitchen</cite></li><?php endforeach; ?>
      <?php foreach ( $visitor as $c ) : ?><li><?php echo esc_html( $c->comment_content ); ?><cite><?php echo esc_html( $c->comment_author ); ?></cite></li><?php endforeach; ?>
    </ul>
    <h3>Aapki tip likhein</h3>
    <?php if ( isset( $_GET['tip'] ) ) : ?><p role="status"><b>Dhanyavaad! Approve hone ke baad aapki tip yahan dikhegi.</b></p><?php endif; ?>
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
      <input type="hidden" name="action" value="pushp_tip">
      <input type="hidden" name="dish" value="<?php echo esc_attr( $key ); ?>">
      <?php wp_nonce_field( 'pushp_tip' ); ?>
      <input type="text" name="website" class="sr" tabindex="-1" autocomplete="off" aria-hidden="true">
      <input type="text" name="tip_name" placeholder="Aapka naam" aria-label="Naam" maxlength="40" required>
      <textarea name="tip" rows="3" placeholder="Is recipe ke liye aapki tip..." aria-label="Tip" maxlength="400" required></textarea>
      <button type="submit" class="btn">Tip bhejein</button>
    </form>
  </section>

  <section class="box vid" id="video">
    <h2>Recipe Video</h2>
    <?php if ( $d['video'] ) : ?>
      <video controls playsinline preload="metadata" src="<?php echo pushp_img( $d['video'] ); ?>"></video>
    <?php else : ?>
      <p>Video coming soon.</p>
    <?php endif; ?>
  </section>

  <section class="box reveal">
    <h2>Products Used</h2>
    <div class="products">
      <?php foreach ( array( 'p1'=>'Chilli Powder', 'p2'=>'Paneer Masala', 'p3'=>'Rajma Masala', 'p4'=>'Garam Masala' ) as $f => $name ) : ?>
        <figure><img src="<?php echo pushp_img( $f . '.jpg' ); ?>" alt=""><figcaption><?php echo esc_html( $name ); ?></figcaption></figure>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="row reviews reveal">
    <div class="rowhead"><h2>Reviews</h2>
      <button type="button" data-dir="-1" aria-label="Previous">&#8249;</button>
      <button type="button" data-dir="1" aria-label="Next">&#8250;</button>
    </div>
    <div class="track">
      <?php for ( $r = 0; $r < 4; $r++ ) : ?>
        <blockquote class="review">
          <img src="<?php echo pushp_img( 'product.png' ); ?>" alt="Pushp Achar Masala">
          <div><p>Absolutely loved Pushp Masale! The aroma and taste instantly elevate any dish. The packaging is premium, and you can actually feel the freshness of the spices.</p><cite>Sanjana Rithal</cite></div>
        </blockquote>
      <?php endfor; ?>
    </div>
  </section>

  <div class="react">
    <h2>What&rsquo;s Your Reaction?</h2>
    <?php foreach ( array( '<i>&#128523;</i> Yummy', '<i>&#128525;</i> Love', '<i>&#128558;</i> Wow', '<i>&#128512;</i> Happy', '<i>&#128577;</i> Sad' ) as $e ) : ?>
      <button type="button"><?php echo $e; ?></button>
    <?php endforeach; ?>
  </div>

  <nav class="pn">
    <?php foreach ( array( '&larr; Previous' => ( $i + $n - 1 ) % $n, 'Next &rarr;' => ( $i + 1 ) % $n ) as $label => $j ) : ?>
      <a href="<?php echo pushp_recipe_url( $keys[ $j ] ); ?>"><small><?php echo $label; ?></small><?php echo esc_html( $all[ $keys[ $j ] ]['name'] ); ?></a>
    <?php endforeach; ?>
  </nav>

  <section class="like reveal">
    <h2>You may also like...</h2>
    <div class="grid">
      <?php for ( $k = 2; $k < 5; $k++ ) : $m = $all[ $keys[ ( $i + $k ) % $n ] ]; ?>
        <article class="card">
          <div class="thumb"></div>
          <h3><?php echo esc_html( $m['name'] ); ?></h3>
          <p><?php echo esc_html( $m['time'] . ' | ' . $m['mode'] ); ?></p>
          <a class="go" href="<?php echo pushp_recipe_url( $m['slug'] ); ?>" aria-label="<?php echo esc_attr( $m['name'] ); ?>"></a>
        </article>
      <?php endfor; ?>
    </div>
  </section>
</main>
<script>
(function () {
  var one = function (s) { return document.querySelectorAll(s); };
  one('.scale button').forEach(function (b) {
    b.onclick = function () {
      one('.scale button').forEach(function (o) { o.classList.toggle('on', o === b); });
      one('[data-q]').forEach(function (q) { q.textContent = q.dataset.q * b.dataset.x; });
    };
  });
  one('.react button').forEach(function (b) {
    b.onclick = function () {
      one('.react button').forEach(function (o) { o.classList.toggle('on', o === b); });
    };
  });
  one('.ing').forEach(function (b) { b.onclick = function () { b.classList.toggle('done'); }; });
  (function () {
    var box = document.querySelector('.thali-box'), th = box.querySelector('.thali'), msg = box.querySelector('.msg');
    var items = Array.from(box.querySelectorAll('.shelf button')), key = 'thali-' + box.dataset.dish, mine = [];
    function draw() {
      th.querySelectorAll('.bowl').forEach(function (b) { b.remove(); });
      items.forEach(function (i) { i.classList.toggle('on', mine.indexOf(i.dataset.n) > -1); });
      mine.forEach(function (n, k) {
        var i = items.find(function (x) { return x.dataset.n === n; });
        var a = (k / mine.length) * 2 * Math.PI - Math.PI / 2, b = document.createElement('button'), im = new Image(), s = document.createElement('span');
        b.type = 'button'; b.className = 'bowl'; b.title = n + ' hatayein';
        b.style.left = 50 + 33 * Math.cos(a) + '%'; b.style.top = 50 + 33 * Math.sin(a) + '%'; b.style.background = i.dataset.c;
        im.src = i.dataset.img; im.alt = ''; s.textContent = n; b.append(im, s);
        b.onclick = function () { mine.splice(k, 1); draw(); };
        th.appendChild(b);
      });
      msg.textContent = mine.length ? mine.length + ' masale aapki thali me hain.' : 'Thali khali hai, masala chuniye.';
    }
    items.forEach(function (i) {
      i.onclick = function () { var k = mine.indexOf(i.dataset.n); if (k > -1) mine.splice(k, 1); else mine.push(i.dataset.n); draw(); };
    });
    box.querySelectorAll('[data-a]').forEach(function (b) {
      b.onclick = function () {
        if (b.dataset.a === 'clear') { mine = []; draw(); return; }
        if (!mine.length) { msg.textContent = 'Pehle masale chuniye.'; return; }
        if (b.dataset.a === 'share') { window.open('https://wa.me/?text=' + encodeURIComponent('Meri Pushp Thali: ' + mine.join(', '))); return; }
        try { localStorage.setItem(key, JSON.stringify(mine)); msg.textContent = 'Thali is device par save ho gayi.'; } catch (e) { msg.textContent = 'Save nahi ho payi.'; }
      };
    });
    try { mine = (JSON.parse(localStorage.getItem(key)) || []).filter(function (n) { return items.some(function (i) { return i.dataset.n === n; }); }); } catch (e) { mine = []; }
    draw();
  })();
  var steps = one('.step'), bars = one('.bars button'), tb = document.querySelector('.timer'), cur = 0, tick;
  function go(n) {
    cur = (n + steps.length) % steps.length;
    steps.forEach(function (el, k) { el.hidden = k !== cur; bars[k].classList.toggle('on', k <= cur); });
    clearInterval(tick); tick = null;
    document.querySelector('.big').textContent = cur + 1;
    tb.textContent = '\u25B6 Start timer (' + steps[cur].dataset.min + ' min)';
  }
  one('[data-go]').forEach(function (b) { b.onclick = function () { go(cur + Number(b.dataset.go)); }; });
  bars.forEach(function (b, k) { b.onclick = function () { go(k); }; });
  tb.onclick = function () {
    if (tick) { go(cur); return; }
    var left = steps[cur].dataset.min * 60;
    tick = setInterval(function () {
      left--;
      tb.textContent = left > 0 ? Math.floor(left / 60) + ':' + ('0' + left % 60).slice(-2) + ' (stop)' : 'Time ho gaya!';
      if (left <= 0) clearInterval(tick);
    }, 1000);
  };
  var x0, st = document.querySelector('.stage');
  st.ontouchstart = function (e) { x0 = e.touches[0].clientX; };
  st.ontouchend = function (e) { var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) go(cur + (dx < 0 ? 1 : -1)); };
  go(0);
  var s = document.querySelector('.save'), key = 'saved-<?php echo esc_js( $key ); ?>';
  function show(on) { s.classList.toggle('on', on); s.textContent = on ? '\u2665 Saved' : '\u2661 Save'; }
  try { show(localStorage.getItem(key) === '1'); } catch (e) {}
  s.onclick = function () {
    var on = !s.classList.contains('on'); show(on);
    try { localStorage.setItem(key, on ? '1' : ''); } catch (e) {}
  };
})();
</script>
<?php get_footer(); ?>
