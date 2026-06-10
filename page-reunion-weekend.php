<?php get_header(); ?>
<main style="padding-top:var(--nav-height)">

  <div class="page-header">
    <div class="badge badge-red" style="margin-bottom:20px">✦ Save the Date ✦</div>
    <h1>REUNION <span>WEEKEND</span></h1>
    <p>July 18–20, 2027 · Indianapolis, Indiana</p>
    <div class="red-line"></div>
  </div>

  <!-- Countdown repeat -->
  <section style="background:var(--charcoal);padding:48px 40px;text-align:center;border-bottom:1px solid rgba(255,255,255,.04)">
    <div style="font-size:.8rem;color:var(--silver);letter-spacing:.2em;text-transform:uppercase;margin-bottom:20px">COUNTING DOWN TO REUNION NIGHT</div>
    <div id="countdown-large" class="countdown-wrap"></div>
  </section>
  <script src="<?php echo esc_url( get_template_directory_uri() . '/assets/js/countdown.js' ); ?>"></script>

  <!-- Schedule -->
  <section class="section">
    <h2 class="section-title" style="margin-bottom:12px">THE <span style="color:var(--cardinal-red)">SCHEDULE</span></h2>
    <p class="section-sub" style="margin-bottom:60px">Three days. Endless memories.</p>

    <?php
    $schedule = [
      [
        'day'  => 'Friday',
        'date' => 'July 18, 2027',
        'events' => [
          [ '6:00 PM',  'Welcome Mixer',      'TBD Venue, Indianapolis', 'Reconnect, grab a drink, and get the weekend started right. Casual dress.' ],
          [ '8:00 PM',  'Late Night Hangout', 'Same Venue',              'Keep the energy going. Old playlists, old friends.' ],
        ],
      ],
      [
        'day'  => 'Saturday',
        'date' => 'July 19, 2027',
        'events' => [
          [ '10:00 AM', 'Campus Tour',         'Cardinal Ritter High School', 'Walk the halls again. See what\'s changed. Remember what hasn\'t.' ],
          [ '12:00 PM', 'Cookout &amp; Family Time', 'TBD Park',          'Families welcome. Kids, food, music, and memories.' ],
          [ '7:00 PM',  'Class Reunion Gala',  'TBD Ballroom',            'The main event. Dress to impress. Dinner, dancing, awards, and the class slide show.' ],
          [ '10:00 PM', 'After-Party',         'TBD',                     "For the real ones who aren't ready for the night to end." ],
        ],
      ],
      [
        'day'  => 'Sunday',
        'date' => 'July 20, 2027',
        'events' => [
          [ '10:00 AM', 'Sunday Brunch', 'TBD Restaurant',          'Relaxed, low-key, recovery mode. Final goodbyes and last laughs.' ],
          [ '12:00 PM', 'Farewell',      'See You in 5 Years',       'Until next time, Raiders.' ],
        ],
      ],
    ];

    foreach ( $schedule as $day_block ) : ?>
      <div class="schedule-day">
        <div class="schedule-day-header">
          <div style="font-family:var(--font-display);font-size:2.5rem;color:var(--cardinal-red)"><?php echo esc_html( $day_block['day'] ); ?></div>
          <div style="color:var(--silver);font-size:.9rem;margin-top:2px"><?php echo esc_html( $day_block['date'] ); ?></div>
        </div>
        <div class="schedule-events">
          <?php foreach ( $day_block['events'] as [ $time, $title, $location, $desc ] ) : ?>
            <div class="schedule-event card" style="padding:24px 28px">
              <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap">
                <div style="min-width:90px;font-family:var(--font-display);font-size:1.1rem;color:var(--cardinal-red)"><?php echo esc_html( $time ); ?></div>
                <div style="flex:1">
                  <div style="font-weight:700;font-size:1rem;margin-bottom:4px"><?php echo $title; ?></div>
                  <div style="display:flex;align-items:center;gap:5px;color:var(--silver);font-size:.82rem;margin-bottom:8px">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="var(--cardinal-red)"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                    <?php echo esc_html( $location ); ?>
                  </div>
                  <p style="color:var(--silver);font-size:.85rem;line-height:1.6"><?php echo esc_html( $desc ); ?></p>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- Hotel / Logistics placeholder -->
  <section style="background:var(--charcoal);padding:60px 40px;border-top:1px solid rgba(255,255,255,.04)">
    <div style="max-width:900px;margin:0 auto;text-align:center">
      <h2 class="section-title" style="margin-bottom:12px">LOGISTICS &amp; <span style="color:var(--cardinal-red)">TRAVEL</span></h2>
      <p class="section-sub" style="margin-bottom:40px">Details on hotels, parking, and transportation coming soon.</p>
      <div class="grid-3">
        <?php
        $info = [
          [ '🏨', 'Hotel Block',    'A group rate block will be reserved at a nearby hotel. Details coming soon.' ],
          [ '✈️', 'Indianapolis',   'IND airport is ~20 min from downtown. Rideshares and rentals available.' ],
          [ '📅', 'RSVP Deadline',  'Register by June 1, 2027 to guarantee your spot at all events.' ],
        ];
        foreach ( $info as [ $icon, $label, $desc ] ) : ?>
          <div class="card" style="padding:28px;text-align:center">
            <div style="font-size:2rem;margin-bottom:12px"><?php echo $icon; ?></div>
            <div style="font-family:var(--font-display);font-size:1.3rem;margin-bottom:8px"><?php echo esc_html( $label ); ?></div>
            <p style="color:var(--silver);font-size:.88rem;line-height:1.6"><?php echo esc_html( $desc ); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section style="padding:60px 40px;text-align:center">
    <h2 style="font-family:var(--font-display);font-size:clamp(2rem,5vw,3.5rem);margin-bottom:16px">READY TO <span style="color:var(--cardinal-red)">COMMIT?</span></h2>
    <p style="color:var(--silver);font-size:1rem;margin-bottom:36px;max-width:500px;margin-left:auto;margin-right:auto;line-height:1.7">Lock in your spot now. This is the one weekend you don't want to miss.</p>
    <a href="<?php echo esc_url( home_url( '/submit' ) ); ?>" class="btn btn-red" style="font-size:1rem;padding:16px 40px">Register for the Reunion &rarr;</a>
  </section>

</main>
<?php get_footer(); ?>
