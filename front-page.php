<?php get_header(); ?>
<main>

  <!-- HERO -->
  <section class="home-hero">
    <div class="hero-bg-gradient"></div>
    <div class="hero-grid-texture"></div>

    <div class="hero-mascot-right">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/pirate-logo.png' ); ?>" alt="">
    </div>
    <div class="hero-mascot-left">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/pirate-logo.png' ); ?>" alt="">
    </div>

    <div class="hero-content">
      <div class="badge badge-red" style="margin-bottom:24px">✦ Once a Raider, Always a Raider ✦</div>
      <h1 class="hero-title-1">CARDINAL</h1>
      <h1 class="hero-title-2">RITTER</h1>
      <div class="hero-divider"></div>
      <h2 class="hero-class">CLASS OF 2007</h2>
      <h2 class="hero-reunion">20 YEAR REUNION</h2>
      <div class="hero-date">— July 18–20, 2027 · Indianapolis, Indiana —</div>
      <div id="countdown-large" class="countdown-wrap"></div>
      <p class="hero-tagline">20 Years. Hundreds of Stories. One Raider Family.</p>
      <div class="hero-ctas">
        <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red" style="font-size:1rem;padding:16px 40px;">RSVP Now &rarr;</a>
        <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn-outline" style="font-size:1rem;padding:16px 40px;">Learn More</a>
      </div>
    </div>

    <div class="scroll-indicator">
      <span>Scroll</span>
      <div class="scroll-line"></div>
    </div>
  </section>

  <!-- STATS -->
  <section class="home-stats">
    <div class="stats-grid">
      <?php
      $stats = [
        [ '400+', 'Classmates' ],
        [ '20',   'Years' ],
        [ '3',    'Days' ],
        [ '1',    'Raider Family' ],
      ];
      foreach ( $stats as [ $val, $label ] ) : ?>
        <div class="stat-item">
          <div class="stat-value"><?php echo esc_html( $val ); ?></div>
          <div class="stat-label"><?php echo esc_html( $label ); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ABOUT PREVIEW -->
  <section style="padding:80px 40px;max-width:900px;margin:0 auto;text-align:center">
    <h2 style="font-family:var(--font-display);font-size:clamp(2rem,6vw,4rem);margin-bottom:24px;line-height:1.05">
      IN 2007 WE WALKED ACROSS THE STAGE.<br>
      <span style="color:var(--cardinal-red)">TWENTY YEARS LATER</span>, WE'RE COMING BACK.
    </h2>
    <p style="color:var(--silver);font-size:1.05rem;line-height:1.8;max-width:700px;margin:0 auto 32px">
      We were the Class of 2007 — Cardinals, Raiders, family. We came up together,
      graduated together, and went out into the world. Twenty years later, we're
      reconnecting to celebrate, remember those we've lost, and create new memories.
    </p>
    <a href="<?php echo esc_url( home_url( '/about' ) ); ?>" class="btn btn-ghost">Read the Full Story</a>
  </section>

  <!-- TIME CAPSULE -->
  <section class="time-capsule-section">
    <div class="section" style="text-align:center">
      <div class="badge badge-gold" style="margin-bottom:16px">✦ 2007 Time Capsule ✦</div>
      <h2 class="section-title">WHEN WE <span style="color:var(--cardinal-red)">GRADUATED</span></h2>
      <p class="section-sub">Remember what the world looked like back then?</p>
      <div class="time-capsule-grid">
        <?php
        $capsule = [
          [ '⛽', 'Gas Price',      '$2.80/gal' ],
          [ '📵', 'iPhone',         'Not Released Yet' ],
          [ '🕷️', '#1 Movie',       'Spider-Man 3' ],
          [ '🎵', '#1 Song',        'Umbrella — Rihanna' ],
          [ '📘', 'Facebook',       'College Students Only' ],
          [ '🐦', 'Twitter',        'Just Launched' ],
          [ '▶️', 'YouTube',        'Only 2 Years Old' ],
          [ '🏠', 'Average Home',   '$247,000' ],
        ];
        foreach ( $capsule as [ $icon, $label, $value ] ) : ?>
          <div class="capsule-card card" style="padding:24px;text-align:center">
            <div style="font-size:2rem;margin-bottom:8px"><?php echo $icon; ?></div>
            <div style="font-size:0.7rem;color:var(--silver);letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px"><?php echo esc_html( $label ); ?></div>
            <div style="font-family:var(--font-display);font-size:1.1rem;color:var(--off-white)"><?php echo esc_html( $value ); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- EXPLORE SECTIONS GRID -->
  <section style="padding:80px 40px;background:var(--raider-black)">
    <div style="max-width:1100px;margin:0 auto">
      <h2 class="section-title">EXPLORE THE SITE</h2>
      <p class="section-sub">Everything you need to reconnect with your Ritter family.</p>
      <div class="explore-grid">
        <?php
        $sections = [
          [ '/directory',       '🎓', 'Class Directory',   'Find your classmates, see where everyone landed.' ],
          [ '/then-and-now',    '📸', 'Then &amp; Now',    'Senior photo meets 20 years later. The glow-ups are real.' ],
          [ '/roll-call',       '🗺️', 'Raider Roll Call',  "Live map of where Raiders are now. We're everywhere." ],
          [ '/memory-lane',     '🏆', 'Memory Lane',       'Sports, prom, homecoming, graduation — it all lives here.' ],
          [ '/hall-of-raiders', '⭐', 'Hall of Raiders',   'Celebrating classmates doing extraordinary things.' ],
          [ '/superlatives',    '🗳️', 'Senior Superlatives','Most Likely to Succeed? Class Clown? Vote again in 2027.' ],
        ];
        foreach ( $sections as [ $path, $emoji, $label, $desc ] ) : ?>
          <a href="<?php echo esc_url( home_url( $path ) ); ?>" class="explore-card card" style="padding:28px;display:block">
            <div style="font-size:2rem;margin-bottom:14px"><?php echo $emoji; ?></div>
            <div style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:8px;color:var(--off-white)"><?php echo $label; ?></div>
            <p style="color:var(--silver);font-size:.9rem;line-height:1.6"><?php echo esc_html( $desc ); ?></p>
            <div style="margin-top:20px;color:var(--cardinal-red);font-size:.8rem;font-weight:600;letter-spacing:.06em">Explore &rarr;</div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA BANNER -->
  <section class="cta-banner">
    <h2 style="font-family:var(--font-display);font-size:clamp(2rem,6vw,4rem);color:#fff;margin-bottom:16px">ARE YOU COMING?</h2>
    <p style="color:rgba(255,255,255,.85);font-size:1.1rem;margin-bottom:40px;max-width:500px;margin-left:auto;margin-right:auto">
      Register now. Tell us who you are, where you've been, and submit your photos.
      Let's make this a reunion to remember.
    </p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
      <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn" style="background:#fff;color:var(--cardinal-red);font-weight:700;font-size:1rem;padding:16px 40px">Register for Reunion &rarr;</a>
      <a href="<?php echo esc_url( home_url( '/directory' ) ); ?>" class="btn" style="background:transparent;color:#fff;border:2px solid rgba(255,255,255,.6);font-size:1rem;padding:16px 40px">Find Classmates</a>
    </div>
  </section>

</main>
<?php get_footer(); ?>
