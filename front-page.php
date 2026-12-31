<?php
get_header();

$dishes = array_values( pushp_dishes() );
$rows = array( 'Popular Recipes' => $dishes, 'Quick and Easy' => array_reverse( $dishes ) );
?>
<section class="video">
  <video autoplay muted loop playsinline>
    <source src="<?php echo pushp_img( 'video.mp4' ); ?>" type="video/mp4">
  </video>
  <button type="button" class="sound">Turn sound on</button>
  <div class="intro wrap">
  <h1>Explore Our Recipes!</h1>
  <p>Make your everyday dishes extraordinary with Pushp masale.</p>
</div>
</section>
<main class="wrap">

  <div class="tools" id="recipes">
    <button type="button" class="pill"><?php echo pushp_icon( 'sort' ); ?>Sort</button>
    <button type="button" class="pill"><?php echo pushp_icon( 'filter' ); ?>Filters</button>
    <form class="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
      <input type="search" name="s" placeholder="What do you like to eat?" aria-label="Search recipes">
      <button type="submit" aria-label="Search"><?php echo pushp_icon( 'search' ); ?></button>
    </form>
  </div>

  <div class="cats">
    <?php foreach ( array( 'Breakfast', 'Lunch', 'Dinner', 'Snacks', 'Special' ) as $cat ) : ?>
      <button type="button" aria-pressed="false"><?php echo esc_html( $cat ); ?></button>
    <?php endforeach; ?>
  </div>

  <?php foreach ( $rows as $title => $list ) : ?>
    <section class="row reveal">
      <div class="rowhead">
        <h2><?php echo esc_html( $title ); ?></h2>
        <button type="button" data-dir="-1" aria-label="Previous">&#8249;</button>
        <button type="button" data-dir="1" aria-label="Next">&#8250;</button>
      </div>
      <div class="track">
      <?php foreach ( $list as $d ) : ?>
        <article class="card" data-meal="<?php echo esc_attr( $d['meal'] ); ?>">
          <?php if ( $d['image'] ) : ?>
            <img class="thumb" src="<?php echo pushp_img( $d['image'] ); ?>" alt="<?php echo esc_attr( $d['name'] ); ?>">
          <?php else : ?>
            <div class="thumb"></div>
          <?php endif; ?>
          <h3><?php echo esc_html( $d['name'] ); ?></h3>
          <ul>
            <li><?php echo pushp_icon( 'clock' ); ?><span><b>Time:</b> <?php echo esc_html( $d['time'] ); ?></span></li>
            <li><?php echo pushp_icon( 'pot' ); ?><span><b>Mode:</b> <?php echo esc_html( $d['mode'] ); ?></span></li>
            <li><?php echo pushp_icon( 'bowl' ); ?><span><b>Meal:</b> <?php echo esc_html( $d['meal'] ); ?></span></li>
          </ul>
        <a class="go" href="<?php echo pushp_recipe_url( $d['slug'] ); ?>" aria-label="<?php echo esc_attr( $d['name'] ); ?> recipe"></a>
        </article>
      <?php endforeach; ?>
      </div>
    </section>
  <?php endforeach; ?>

  <section class="row reviews reveal" id="reviews">
    <div class="rowhead">
      <h2>Reviews</h2>
      <button type="button" data-dir="-1" aria-label="Previous">&#8249;</button>
      <button type="button" data-dir="1" aria-label="Next">&#8250;</button>
    </div>
    <div class="track">
      <?php
      /* Har review: product image (assets folder), text, naam. Asli reviews yahan daalein. */
      $text = 'Absolutely loved Pushp Masale! The aroma and taste instantly elevate any dish. The packaging is premium, and you can actually feel the freshness of the spices. Highly recommend for anyone who loves authentic Indian flavours.';
      $one = array( 'product.png', $text, 'Sanjana Rithal' );
      foreach ( array( $one, $one, $one, $one ) as $r ) : ?>
        <blockquote class="review">
          <img src="<?php echo pushp_img( $r[0] ); ?>" alt="Pushp product">
          <div>
            <p><?php echo esc_html( $r[1] ); ?></p>
            <cite><?php echo esc_html( $r[2] ); ?></cite>
          </div>
        </blockquote>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
