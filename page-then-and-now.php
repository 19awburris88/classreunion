<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Then &amp; Now ✦</div>
    <h1>THEN <span>&amp; NOW</span></h1>
    <p>Senior photo meets 20 years later. The glow-ups are real.</p>
    <div class="red-line"></div>
  </div>

  <section class="section">
    <?php
    $classmates = get_posts( [
        'post_type'      => 'classmate',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'meta_query'     => [
            'relation' => 'OR',
            [ 'key' => '_classmate_then_photo', 'compare' => 'EXISTS' ],
            [ 'key' => '_classmate_now_photo',  'compare' => 'EXISTS' ],
        ],
    ] );
    ?>

    <?php if ( $classmates ) : ?>
      <div class="grid-3">
        <?php foreach ( $classmates as $person ) :
          $initials  = get_post_meta( $person->ID, '_classmate_initials', true );
          $color     = get_post_meta( $person->ID, '_classmate_color', true ) ?: '#C8102E';
          $city      = get_post_meta( $person->ID, '_classmate_city', true );
          $then_id   = get_post_meta( $person->ID, '_classmate_then_photo', true );
          $now_id    = get_post_meta( $person->ID, '_classmate_now_photo', true );
          $then_url  = $then_id ? wp_get_attachment_image_url( $then_id, 'medium' ) : '';
          $now_url   = $now_id  ? wp_get_attachment_image_url( $now_id, 'medium' )  : '';
        ?>
          <div class="card" style="overflow:hidden">
            <div class="tan-photos">
              <div class="tan-side">
                <?php if ( $then_url ) : ?>
                  <img src="<?php echo esc_url( $then_url ); ?>" alt="<?php echo esc_attr( $person->post_title ); ?> — Then" class="tan-img">
                <?php else : ?>
                  <div class="tan-placeholder" style="background:<?php echo esc_attr( $color ); ?>20">
                    <div style="font-family:var(--font-display);font-size:3rem;color:<?php echo esc_attr( $color ); ?>"><?php echo esc_html( $initials ?: '?' ); ?></div>
                  </div>
                <?php endif; ?>
                <div class="tan-label">THEN</div>
              </div>
              <div class="tan-side">
                <?php if ( $now_url ) : ?>
                  <img src="<?php echo esc_url( $now_url ); ?>" alt="<?php echo esc_attr( $person->post_title ); ?> — Now" class="tan-img">
                <?php else : ?>
                  <div class="tan-placeholder" style="background:<?php echo esc_attr( $color ); ?>20">
                    <div style="font-family:var(--font-display);font-size:3rem;color:<?php echo esc_attr( $color ); ?>"><?php echo esc_html( $initials ?: '?' ); ?></div>
                  </div>
                <?php endif; ?>
                <div class="tan-label">NOW</div>
              </div>
            </div>
            <div style="padding:16px 20px">
              <div style="font-weight:700;font-size:1rem"><?php echo esc_html( $person->post_title ); ?></div>
              <?php if ( $city ) : ?>
                <div style="color:var(--silver);font-size:.82rem;margin-top:4px"><?php echo esc_html( $city ); ?></div>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align:center;padding:80px 20px;color:var(--silver)">
        <div style="font-size:3rem;margin-bottom:16px">📸</div>
        <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">No photos yet</h3>
        <p>Submit your then &amp; now photos and appear here!</p>
        <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red" style="margin-top:24px">Submit Photos</a>
      </div>
    <?php endif; ?>
  </section>

  <div style="background:var(--charcoal);padding:60px 40px;text-align:center;border-top:1px solid rgba(255,255,255,.04)">
    <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">GOT A GLOW-UP TO SHARE?</h3>
    <p style="color:var(--silver);margin-bottom:28px;font-size:.95rem">Submit your senior photo and a current photo to be featured here.</p>
    <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red">Submit Your Photos &rarr;</a>
  </div>

</main>
<?php get_footer(); ?>
