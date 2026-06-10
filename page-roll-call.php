<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Where Are We Now ✦</div>
    <h1>RAIDER <span>ROLL CALL</span></h1>
    <p>Raiders are everywhere. See where your classmates have landed.</p>
    <div class="red-line"></div>
  </div>

  <!-- Stats bar -->
  <?php
  $count = wp_count_posts( 'classmate' )->publish;
  $cities_raw = [];
  $ids = get_posts( [ 'post_type' => 'classmate', 'posts_per_page' => -1, 'fields' => 'ids' ] );
  foreach ( $ids as $id ) {
      $city = get_post_meta( $id, '_classmate_city', true );
      if ( $city ) $cities_raw[] = $city;
  }
  $unique_cities = count( array_unique( $cities_raw ) );
  ?>
  <section style="background:var(--cardinal-red);padding:32px 40px">
    <div style="max-width:900px;margin:0 auto;display:grid;grid-template-columns:repeat(3,1fr);gap:24px;text-align:center">
      <div>
        <div style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.5rem);color:#fff"><?php echo esc_html( $count ); ?>+</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;margin-top:4px">Raiders Registered</div>
      </div>
      <div>
        <div style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.5rem);color:#fff"><?php echo esc_html( $unique_cities ); ?>+</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;margin-top:4px">Cities</div>
      </div>
      <div>
        <div style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.5rem);color:#fff">1</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;margin-top:4px">Raider Family</div>
      </div>
    </div>
  </section>

  <!-- Map placeholder -->
  <section style="padding:60px 40px;max-width:1200px;margin:0 auto">
    <h2 class="section-title" style="margin-bottom:12px">WHERE WE <span style="color:var(--cardinal-red)">LANDED</span></h2>
    <p class="section-sub" style="margin-bottom:40px">From Indianapolis to L.A. — Raiders are everywhere.</p>
    <div style="background:var(--charcoal);border:1px solid rgba(255,255,255,.06);border-radius:12px;height:400px;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:16px">
      <div style="font-size:3rem">🗺️</div>
      <div style="font-family:var(--font-display);font-size:1.5rem;color:var(--silver)">Interactive Map</div>
      <p style="color:var(--silver);font-size:.9rem;text-align:center;max-width:400px;line-height:1.5">
        Embed a Mapbox or Google Maps widget here, using the classmate city data to place markers.
      </p>
    </div>
  </section>

  <!-- Classmate list -->
  <section class="section" style="padding-top:0">
    <h2 class="section-title" style="margin-bottom:12px">THE <span style="color:var(--cardinal-red)">ROSTER</span></h2>
    <p class="section-sub" style="margin-bottom:40px">Everyone who's checked in.</p>

    <?php
    $classmates = get_posts( [
        'post_type'      => 'classmate',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ] );
    ?>

    <?php if ( $classmates ) : ?>
      <div class="grid-4">
        <?php foreach ( $classmates as $person ) :
          $initials = get_post_meta( $person->ID, '_classmate_initials', true );
          $color    = get_post_meta( $person->ID, '_classmate_color', true ) ?: '#C8102E';
          $city     = get_post_meta( $person->ID, '_classmate_city', true );
          $photo    = get_the_post_thumbnail_url( $person->ID, 'thumbnail' );
        ?>
          <div class="card" style="padding:20px;text-align:center">
            <div style="display:flex;justify-content:center;margin-bottom:12px">
              <?php echo ritter_avatar( $initials, $color, $photo ); ?>
            </div>
            <div style="font-weight:700;font-size:.9rem;margin-bottom:4px"><?php echo esc_html( $person->post_title ); ?></div>
            <?php if ( $city ) : ?>
              <div style="color:var(--silver);font-size:.78rem"><?php echo esc_html( $city ); ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align:center;padding:60px 20px;color:var(--silver)">
        <div style="font-size:3rem;margin-bottom:16px">🗺️</div>
        <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">No classmates registered yet</h3>
        <p>Be the first to check in!</p>
        <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red" style="margin-top:24px">Register Now</a>
      </div>
    <?php endif; ?>
  </section>

  <div style="background:var(--charcoal);padding:60px 40px;text-align:center;border-top:1px solid rgba(255,255,255,.04)">
    <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">NOT ON THE MAP YET?</h3>
    <p style="color:var(--silver);margin-bottom:28px;font-size:.95rem">Register and put your pin on the board.</p>
    <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red">Add Yourself &rarr;</a>
  </div>

</main>
<?php get_footer(); ?>
