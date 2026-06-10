<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Our Story ✦</div>
    <h1>ABOUT THE <span>REUNION</span></h1>
    <p>Twenty years since we walked across the stage. Here's why this reunion is different.</p>
    <div class="red-line"></div>
  </div>

  <!-- The Story -->
  <section style="padding:80px 40px">
    <div style="max-width:800px;margin:0 auto">
      <h2 style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.5rem);margin-bottom:32px;line-height:1.1">
        IN 2007 WE WERE JUST GETTING <span style="color:var(--cardinal-red)">STARTED.</span>
      </h2>

      <?php
      $paragraphs = [
        "We were freshmen in 2003, figuring out what it meant to be a Raider. We shuffled through hallways, showed up at Friday night games, sat through classes that shaped us more than we realized. We were a group of young people becoming something — becoming ourselves.",
        "By senior year, we had a rhythm. We knew each other's names, faces, stories. We'd been through homecomings and heartbreaks, state championships and senior trips, late nights at each other's houses and early mornings before the bell rang. We built something real.",
        "On graduation day in 2007, we walked across that stage with diplomas in hand and the whole world ahead of us. Some of us went to college across the country. Some stayed close to home. Some went into the military. Some went to work. Some went after dreams we hadn't told anyone about yet.",
        "Twenty years later, we've lived entire lives. Careers. Families. Losses. Wins. Reinventions. Some of us look exactly the same. Most of us don't — and that's a good thing.",
        "The Class of 2007 Reunion is a weekend to reconnect, to celebrate who we've become, to remember those we've lost, and to create a few new memories together. Not just a party. A homecoming.",
      ];
      foreach ( $paragraphs as $p ) : ?>
        <p style="color:var(--silver);font-size:1.05rem;line-height:1.9;margin-bottom:24px"><?php echo esc_html( $p ); ?></p>
      <?php endforeach; ?>

      <blockquote style="border-left:3px solid var(--cardinal-red);padding-left:24px;margin:40px 0">
        <p style="font-family:var(--font-display);font-size:clamp(1.4rem,3vw,2rem);line-height:1.3;color:var(--off-white)">
          "Once a Raider, Always a Raider."<br>
          <span style="color:var(--cardinal-red);font-size:.7em">— Cardinal Ritter Class of 2007</span>
        </p>
      </blockquote>
    </div>
  </section>

  <!-- Timeline -->
  <section style="background:var(--charcoal);padding:80px 40px;border-top:1px solid rgba(255,255,255,.04);border-bottom:1px solid rgba(255,255,255,.04)">
    <div style="max-width:900px;margin:0 auto">
      <h2 class="section-title" style="margin-bottom:60px">
        THE <span style="color:var(--cardinal-red)">TIMELINE</span>
      </h2>

      <div class="about-timeline">
        <div class="timeline-spine"></div>
        <?php
        $milestones = [
          [ '2003', 'We became Raiders',        'Freshman year. New school. New city. Finding our people.' ],
          [ '2004', 'Finding our groove',       'Sophomore year. Sports, friendships, drama — all of it.' ],
          [ '2005', 'Junior year hustle',       'Homecoming, ACTs, college visits. Growing up fast.' ],
          [ '2006', 'Senior year begins',       "Last first day. We knew it, even if we pretended we didn't." ],
          [ '2007', 'We walked across the stage','Cardinal Ritter Class of 2007. Diplomas in hand. Futures ahead.' ],
          [ '2027', 'We come back home',        'Twenty years later. Same Raiders. More stories. One reunion.' ],
        ];
        foreach ( $milestones as $i => [ $year, $label, $desc ] ) :
          $side      = $i % 2 === 0 ? 'left' : 'right';
          $is_2027   = $year === '2027';
          $dot_style = $is_2027 ? 'background:var(--cardinal-red);box-shadow:0 0 12px rgba(200,16,46,.5)' : 'background:var(--charcoal)';
        ?>
          <div class="timeline-item timeline-<?php echo $side; ?>">
            <div class="timeline-dot" style="<?php echo $dot_style; ?>"></div>
            <div class="timeline-card">
              <div style="font-family:var(--font-display);font-size:2rem;color:var(--cardinal-red);line-height:1;margin-bottom:4px"><?php echo esc_html( $year ); ?></div>
              <div style="font-weight:600;font-size:.95rem;margin-bottom:6px"><?php echo esc_html( $label ); ?></div>
              <p style="color:var(--silver);font-size:.85rem;line-height:1.6"><?php echo esc_html( $desc ); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section style="padding:80px 40px;text-align:center">
    <h2 style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.5rem);margin-bottom:20px">
      READY TO <span style="color:var(--cardinal-red)">COME HOME?</span>
    </h2>
    <p style="color:var(--silver);font-size:1rem;margin-bottom:40px;max-width:500px;margin-left:auto;margin-right:auto;line-height:1.7">
      Register for the reunion, submit your info for the class directory, and let us know you're coming.
    </p>
    <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
      <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red">Register Now &rarr;</a>
      <a href="<?php echo esc_url( home_url( '/weekend' ) ); ?>" class="btn btn-outline">Reunion Schedule</a>
    </div>
  </section>

</main>
<?php get_footer(); ?>
