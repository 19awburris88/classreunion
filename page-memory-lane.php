<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Walk the Halls ✦</div>
    <h1>MEMORY <span>LANE</span></h1>
    <p>Sports, prom, homecoming, graduation — it all lives here.</p>
    <div class="red-line"></div>
  </div>

  <!-- Category filters -->
  <?php
  $categories = [ 'All', 'Sports', 'Homecoming', 'Prom', 'Spirit Week', 'Senior Trip', 'Graduation' ];
  ?>
  <div style="background:var(--charcoal);padding:20px 40px;border-bottom:1px solid rgba(255,255,255,.04);position:sticky;top:var(--nav-height);z-index:100">
    <div style="max-width:1200px;margin:0 auto;display:flex;gap:8px;flex-wrap:wrap">
      <?php foreach ( $categories as $cat ) : ?>
        <button class="memory-filter-btn<?php echo $cat === 'All' ? ' active' : ''; ?>" data-category="<?php echo esc_attr( $cat ); ?>">
          <?php echo esc_html( $cat ); ?>
        </button>
      <?php endforeach; ?>
    </div>
  </div>

  <section class="section">
    <?php
    $memories = get_posts( [
        'post_type'      => 'memory',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ] );
    ?>

    <?php if ( $memories ) : ?>
      <div class="grid-3" id="memory-grid">
        <?php foreach ( $memories as $memory ) :
          $category = get_post_meta( $memory->ID, '_memory_category', true );
          $caption  = get_post_meta( $memory->ID, '_memory_caption', true );
          $gradient = get_post_meta( $memory->ID, '_memory_gradient', true ) ?: 'linear-gradient(135deg, #C8102E 0%, #111 100%)';
          $photo    = get_the_post_thumbnail_url( $memory->ID, 'large' );
        ?>
          <div class="card memory-card" data-category="<?php echo esc_attr( $category ); ?>">
            <div class="memory-thumb" style="<?php echo $photo ? '' : "background:{$gradient}"; ?>">
              <?php if ( $photo ) : ?>
                <img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $memory->post_title ); ?>" style="width:100%;height:100%;object-fit:cover">
              <?php else : ?>
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:1.2rem;color:rgba(255,255,255,.3)">
                  <?php echo esc_html( $category ); ?>
                </div>
              <?php endif; ?>
              <div class="memory-thumb-overlay"></div>
              <div class="memory-category-badge"><?php echo esc_html( $category ); ?></div>
            </div>
            <div style="padding:16px 20px">
              <div style="font-weight:700;font-size:1rem;margin-bottom:4px"><?php echo esc_html( $memory->post_title ); ?></div>
              <?php if ( $caption ) : ?>
                <p style="color:var(--silver);font-size:.85rem;line-height:1.5"><?php echo esc_html( $caption ); ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div style="text-align:center;padding:80px 20px;color:var(--silver)">
        <div style="font-size:3rem;margin-bottom:16px">🏆</div>
        <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">No memories yet</h3>
        <p>Submit your photos to start building the memory bank!</p>
        <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red" style="margin-top:24px">Submit a Memory</a>
      </div>
    <?php endif; ?>
  </section>

  <div style="background:var(--charcoal);padding:60px 40px;text-align:center;border-top:1px solid rgba(255,255,255,.04)">
    <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">GOT PHOTOS?</h3>
    <p style="color:var(--silver);margin-bottom:28px;font-size:.95rem">Share your best memories from our Ritter years.</p>
    <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red">Submit Photos &rarr;</a>
  </div>

  <script>
  (function () {
    var btns   = document.querySelectorAll('.memory-filter-btn');
    var cards  = document.querySelectorAll('.memory-card');
    btns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        btns.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');
        var cat = btn.dataset.category;
        cards.forEach(function (card) {
          card.style.display = (cat === 'All' || card.dataset.category === cat) ? '' : 'none';
        });
      });
    });
  })();
  </script>

</main>
<?php get_footer(); ?>
