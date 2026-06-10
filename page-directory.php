<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Class of 2007 ✦</div>
    <h1>CLASS <span>DIRECTORY</span></h1>
    <p>Classmates who have registered for the reunion. Find old friends, see where life took everyone.</p>
    <div class="red-line"></div>
  </div>

  <!-- Filters bar -->
  <div class="directory-filters">
    <div style="max-width:1200px;margin:0 auto;display:flex;gap:12px;flex-wrap:wrap;align-items:center">
      <div style="flex:1 1 280px">
        <input
          id="dir-search"
          type="search"
          placeholder="Search by name, city, or occupation..."
          class="dir-search-input"
          aria-label="Search classmates"
        >
      </div>
      <div id="dir-filters" style="display:flex;gap:8px;flex-wrap:wrap">
        <button class="dir-filter-btn active" data-filter="All">All</button>
        <?php
        // Pull distinct cities from classmate meta for filter buttons
        $args = [ 'post_type' => 'classmate', 'posts_per_page' => -1, 'fields' => 'ids' ];
        $ids  = get_posts( $args );
        $states = [];
        foreach ( $ids as $id ) {
            $city = get_post_meta( $id, '_classmate_city', true );
            if ( $city && strpos( $city, ',' ) !== false ) {
                $state = trim( explode( ',', $city )[1] );
                if ( $state ) $states[] = $state;
            }
        }
        $states = array_unique( $states );
        sort( $states );
        foreach ( array_slice( $states, 0, 5 ) as $state ) : ?>
          <button class="dir-filter-btn" data-filter="<?php echo esc_attr( $state ); ?>"><?php echo esc_html( $state ); ?></button>
        <?php endforeach; ?>
      </div>
      <span id="dir-count" style="color:var(--silver);font-size:.82rem;margin-left:auto"></span>
    </div>
  </div>

  <!-- Grid -->
  <section class="section">
    <?php
    $classmates = get_posts( [
        'post_type'      => 'classmate',
        'posts_per_page' => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ] );
    ?>

    <?php if ( $classmates ) : ?>
      <div class="grid-3" id="dir-grid">
        <?php foreach ( $classmates as $person ) :
          $city        = get_post_meta( $person->ID, '_classmate_city', true );
          $occupation  = get_post_meta( $person->ID, '_classmate_occupation', true );
          $family      = get_post_meta( $person->ID, '_classmate_family', true );
          $maiden      = get_post_meta( $person->ID, '_classmate_maiden_name', true );
          $fun_fact    = get_post_meta( $person->ID, '_classmate_fun_fact', true );
          $linkedin    = get_post_meta( $person->ID, '_classmate_linkedin', true );
          $instagram   = get_post_meta( $person->ID, '_classmate_instagram', true );
          $initials    = get_post_meta( $person->ID, '_classmate_initials', true );
          $color       = get_post_meta( $person->ID, '_classmate_color', true ) ?: '#C8102E';
          $photo_url   = get_the_post_thumbnail_url( $person->ID, 'medium' );
          $state       = ( strpos( $city, ',' ) !== false ) ? trim( explode( ',', $city )[1] ) : '';
        ?>
          <div class="card dir-card" style="padding:24px;height:100%" data-name="<?php echo esc_attr( strtolower( $person->post_title ) ); ?>" data-city="<?php echo esc_attr( strtolower( $city ) ); ?>" data-occupation="<?php echo esc_attr( strtolower( $occupation ) ); ?>" data-state="<?php echo esc_attr( $state ); ?>">
            <div style="display:flex;gap:16px;align-items:flex-start;margin-bottom:16px">
              <?php echo ritter_avatar( $initials, $color, $photo_url ); ?>
              <div style="flex:1;min-width:0">
                <div style="font-weight:700;font-size:1rem;margin-bottom:2px"><?php echo esc_html( $person->post_title ); ?></div>
                <?php if ( $maiden ) : ?>
                  <div style="color:var(--silver);font-size:.78rem;margin-bottom:4px">née <?php echo esc_html( $maiden ); ?></div>
                <?php endif; ?>
                <?php if ( $city ) : ?>
                  <div style="display:flex;align-items:center;gap:5px;color:var(--silver);font-size:.82rem">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="var(--cardinal-red)"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <?php echo esc_html( $city ); ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:16px">
              <?php if ( $occupation ) : ?>
                <div style="display:flex;align-items:flex-start;gap:8px;font-size:.85rem">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="var(--cardinal-red)" style="margin-top:2px;flex-shrink:0"><path d="M20 6h-2.18c.07-.44.18-.86.18-1a3 3 0 0 0-6 0c0 .14.11.56.18 1H10c-1.1 0-2 .9-2 2v11c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm-7-1c0-.55.45-1 1-1s1 .45 1 1-.45 1-1 1-1-.45-1-1z"/></svg>
                  <span style="color:var(--silver);line-height:1.4"><?php echo esc_html( $occupation ); ?></span>
                </div>
              <?php endif; ?>
              <?php if ( $family ) : ?>
                <div style="display:flex;align-items:flex-start;gap:8px;font-size:.85rem">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="var(--cardinal-red)" style="margin-top:2px;flex-shrink:0"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                  <span style="color:var(--silver)"><?php echo esc_html( $family ); ?></span>
                </div>
              <?php endif; ?>
            </div>

            <?php if ( $fun_fact ) : ?>
              <div style="background:rgba(200,16,46,.06);border:1px solid rgba(200,16,46,.15);border-radius:6px;padding:8px 12px;font-size:.8rem;color:var(--silver);font-style:italic;margin-bottom:16px;line-height:1.4">
                "<?php echo esc_html( $fun_fact ); ?>"
              </div>
            <?php endif; ?>

            <?php if ( $linkedin || $instagram ) : ?>
              <div style="display:flex;gap:8px">
                <?php if ( $linkedin ) : ?>
                  <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener noreferrer" class="social-link linkedin">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    LinkedIn
                  </a>
                <?php endif; ?>
                <?php if ( $instagram ) : ?>
                  <a href="<?php echo esc_url( $instagram ); ?>" target="_blank" rel="noopener noreferrer" class="social-link instagram">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    Instagram
                  </a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <div id="dir-empty" style="display:none;text-align:center;padding:80px 20px;color:var(--silver)">
        <div style="font-size:3rem;margin-bottom:16px">🔍</div>
        <h3 style="font-family:var(--font-display);font-size:1.5rem;margin-bottom:8px">No results found</h3>
        <p>Try a different search or filter.</p>
      </div>

    <?php else : ?>
      <div style="text-align:center;padding:80px 20px;color:var(--silver)">
        <div style="font-size:3rem;margin-bottom:16px">🎓</div>
        <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">No classmates yet</h3>
        <p>Be the first to register and appear in the directory!</p>
        <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red" style="margin-top:24px">Register Now</a>
      </div>
    <?php endif; ?>
  </section>

  <!-- CTA -->
  <div style="background:var(--charcoal);padding:60px 40px;text-align:center;border-top:1px solid rgba(255,255,255,.04)">
    <h3 style="font-family:var(--font-display);font-size:2rem;margin-bottom:12px">DON'T SEE YOURSELF?</h3>
    <p style="color:var(--silver);margin-bottom:28px;font-size:.95rem">Register for the reunion and add yourself to the directory.</p>
    <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red">Add Your Info &rarr;</a>
  </div>

</main>
<?php get_footer(); ?>
