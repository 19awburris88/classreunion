<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Vote 2027 ✦</div>
    <h1>SENIOR <span>SUPERLATIVES</span></h1>
    <p>Most Likely to Succeed? Class Clown? Time to vote again — 20 years later.</p>
    <div class="red-line"></div>
  </div>

  <section class="section">
    <?php
    $superlatives = get_posts( [
        'post_type'      => 'superlative',
        'posts_per_page' => -1,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ] );
    ?>

    <?php if ( $superlatives ) : ?>
      <div class="grid-3">
        <?php foreach ( $superlatives as $sup ) :
          $icon        = get_post_meta( $sup->ID, '_superlative_icon', true ) ?: '🏆';
          $description = get_post_meta( $sup->ID, '_superlative_description', true );
          $winner      = get_post_meta( $sup->ID, '_superlative_winner', true );
        ?>
          <div class="card" style="padding:28px;text-align:center">
            <div style="font-size:2.5rem;margin-bottom:12px"><?php echo $icon; ?></div>
            <h3 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:8px"><?php echo esc_html( $sup->post_title ); ?></h3>
            <?php if ( $description ) : ?>
              <p style="color:var(--silver);font-size:.85rem;margin-bottom:16px;line-height:1.5"><?php echo esc_html( $description ); ?></p>
            <?php endif; ?>
            <?php if ( $winner ) : ?>
              <div style="background:rgba(201,164,74,.1);border:1px solid rgba(201,164,74,.3);border-radius:8px;padding:10px 16px">
                <div style="font-size:.65rem;color:var(--gold);letter-spacing:.1em;text-transform:uppercase;margin-bottom:4px">Winner</div>
                <div style="font-weight:700;color:var(--gold)"><?php echo esc_html( $winner ); ?></div>
              </div>
            <?php else : ?>
              <div style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);border-radius:8px;padding:10px 16px">
                <div style="color:var(--silver);font-size:.82rem">Voting opens at the reunion</div>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <!-- Default superlatives if none added in WP yet -->
      <?php
      $defaults = [
        [ '🏆', 'Most Likely to Succeed',      'The one we all knew was going places' ],
        [ '😂', 'Class Clown',                 'Had the whole hallway in tears — the good kind' ],
        [ '👔', 'Best Dressed',               'Always fresh, always fly' ],
        [ '⚡', 'Most Athletic',               'Dominated every sport they touched' ],
        [ '🦋', 'Most Changed',               'The glow-up is REAL' ],
        [ '⭐', 'Most Likely to Be Famous',   "We're waiting for the album / movie / news segment" ],
      ];
      ?>
      <div class="grid-3">
        <?php foreach ( $defaults as [ $icon, $title, $desc ] ) : ?>
          <div class="card" style="padding:28px;text-align:center">
            <div style="font-size:2.5rem;margin-bottom:12px"><?php echo $icon; ?></div>
            <h3 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:8px"><?php echo esc_html( $title ); ?></h3>
            <p style="color:var(--silver);font-size:.85rem;margin-bottom:16px;line-height:1.5"><?php echo esc_html( $desc ); ?></p>
            <div style="background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.06);border-radius:8px;padding:10px 16px">
              <div style="color:var(--silver);font-size:.82rem">Voting opens at the reunion</div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <p style="text-align:center;color:var(--silver);font-size:.85rem;margin-top:32px">
        Add Superlative entries in the WordPress dashboard to populate this page and record winners.
      </p>
    <?php endif; ?>
  </section>

  <div style="background:var(--charcoal);padding:60px 40px;text-align:center;border-top:1px solid rgba(255,255,255,.04)">
    <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">WANT TO NOMINATE SOMEONE?</h3>
    <p style="color:var(--silver);margin-bottom:28px;font-size:.95rem">Submit your nomination and we'll tally them up at the reunion gala.</p>
    <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red">Submit a Nomination &rarr;</a>
  </div>

</main>
<?php get_footer(); ?>
