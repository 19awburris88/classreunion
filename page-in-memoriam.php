<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-silver" style="margin-bottom:20px">✦ In Memoriam ✦</div>
    <h1>IN <span>MEMORIAM</span></h1>
    <p>Honoring the classmates we've lost. Forever part of our Raider family.</p>
    <div class="red-line"></div>
  </div>

  <section class="section">
    <?php
    $memorials = get_posts( [
        'post_type'      => 'memorial',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ] );
    ?>

    <?php if ( $memorials ) : ?>
      <div class="grid-3">
        <?php foreach ( $memorials as $memorial ) :
          $tribute   = get_post_meta( $memorial->ID, '_memorial_tribute', true );
          $grad_year = get_post_meta( $memorial->ID, '_memorial_grad_year', true );
          $photo     = get_the_post_thumbnail_url( $memorial->ID, 'medium' );
        ?>
          <div class="card" style="padding:28px;text-align:center">
            <?php if ( $photo ) : ?>
              <img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $memorial->post_title ); ?>" style="width:100px;height:100px;border-radius:50%;object-fit:cover;margin:0 auto 20px;border:2px solid rgba(255,255,255,.1)">
            <?php else : ?>
              <div style="width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.06);border:2px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2.5rem">🕊️</div>
            <?php endif; ?>
            <h3 style="font-family:var(--font-display);font-size:1.6rem;margin-bottom:6px"><?php echo esc_html( $memorial->post_title ); ?></h3>
            <?php if ( $grad_year ) : ?>
              <div class="badge badge-silver" style="margin-bottom:16px">Class of <?php echo esc_html( $grad_year ); ?></div>
            <?php endif; ?>
            <?php if ( $tribute ) : ?>
              <p style="color:var(--silver);font-size:.9rem;line-height:1.7;font-style:italic"><?php echo esc_html( $tribute ); ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align:center;padding:80px 20px;color:var(--silver)">
        <div style="font-size:3rem;margin-bottom:20px">🕊️</div>
        <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">No entries yet</h3>
        <p style="max-width:500px;margin:0 auto;line-height:1.6">
          If you know of a classmate we've lost, please reach out so we can honor their memory here.
        </p>
        <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-outline" style="margin-top:28px">Submit a Memory</a>
      </div>
    <?php endif; ?>
  </section>

  <section style="background:var(--charcoal);padding:60px 40px;text-align:center;border-top:1px solid rgba(255,255,255,.04)">
    <div style="max-width:600px;margin:0 auto">
      <div style="font-size:2.5rem;margin-bottom:16px">🕊️</div>
      <h3 style="font-family:var(--font-display);font-size:1.8rem;margin-bottom:16px">KNOW SOMEONE WE SHOULD HONOR?</h3>
      <p style="color:var(--silver);font-size:.95rem;line-height:1.7;margin-bottom:28px">
        If a classmate has passed and you'd like them included here, please reach out. We want to make sure no one is forgotten.
      </p>
      <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-outline">Contact Us</a>
    </div>
  </section>

</main>
<?php get_footer(); ?>
