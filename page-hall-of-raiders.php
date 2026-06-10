<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-gold" style="margin-bottom:20px">✦ Class of 2007 ✦</div>
    <h1>HALL OF <span>RAIDERS</span></h1>
    <p>Celebrating classmates who are doing extraordinary things twenty years later.</p>
    <div class="red-line"></div>
  </div>

  <section class="section">
    <?php
    $honorees = get_posts( [
        'post_type'      => 'hall_raider',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ] );
    ?>

    <?php if ( $honorees ) : ?>
      <div class="grid-3">
        <?php foreach ( $honorees as $honoree ) :
          $category    = get_post_meta( $honoree->ID, '_hall_raider_category', true );
          $tagline     = get_post_meta( $honoree->ID, '_hall_raider_tagline', true );
          $description = get_post_meta( $honoree->ID, '_hall_raider_description', true );
          $initials    = get_post_meta( $honoree->ID, '_hall_raider_initials', true );
          $color       = get_post_meta( $honoree->ID, '_hall_raider_color', true ) ?: '#C8102E';
          $photo       = get_the_post_thumbnail_url( $honoree->ID, 'medium' );
        ?>
          <div class="card" style="padding:28px">
            <div style="display:flex;gap:16px;align-items:center;margin-bottom:16px">
              <?php echo ritter_avatar( $initials, $color, $photo ); ?>
              <div>
                <div style="font-weight:700;font-size:1rem"><?php echo esc_html( $honoree->post_title ); ?></div>
                <?php if ( $category ) : ?>
                  <div class="badge badge-gold" style="margin-top:6px"><?php echo esc_html( $category ); ?></div>
                <?php endif; ?>
              </div>
            </div>
            <?php if ( $tagline ) : ?>
              <div style="font-style:italic;color:var(--off-white);font-size:.9rem;margin-bottom:10px;line-height:1.4">"<?php echo esc_html( $tagline ); ?>"</div>
            <?php endif; ?>
            <?php if ( $description ) : ?>
              <p style="color:var(--silver);font-size:.85rem;line-height:1.6"><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align:center;padding:80px 20px;color:var(--silver)">
        <div style="font-size:3rem;margin-bottom:16px">⭐</div>
        <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">No honorees yet</h3>
        <p>Know a classmate doing extraordinary things? Nominate them!</p>
        <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red" style="margin-top:24px">Nominate Someone</a>
      </div>
    <?php endif; ?>
  </section>

  <div style="background:var(--charcoal);padding:60px 40px;text-align:center;border-top:1px solid rgba(255,255,255,.04)">
    <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">KNOW SOMEONE WHO DESERVES A SPOT?</h3>
    <p style="color:var(--silver);margin-bottom:28px;font-size:.95rem">Nominate a classmate who's making waves.</p>
    <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red">Nominate a Raider &rarr;</a>
  </div>

</main>
<?php get_footer(); ?>
