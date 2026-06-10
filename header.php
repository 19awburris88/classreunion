<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav id="site-nav" aria-label="Primary navigation">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-brand" aria-label="Home">
    <div class="nav-logo-circle">
      <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/pirate-logo.png' ); ?>" alt="Raiders" class="nav-logo-img">
    </div>
    <div class="nav-brand-text">
      <span class="nav-brand-name">RITTER <span class="red">'07</span></span>
      <span class="nav-brand-sub">20 Year Reunion</span>
    </div>
  </a>

  <div class="desktop-nav" role="navigation">
    <?php
    wp_nav_menu( [
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'nav-links',
        'link_before'    => '',
        'link_after'     => '',
        'fallback_cb'    => 'ritter_fallback_nav',
    ] );
    ?>
  </div>

  <div class="nav-actions">
    <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'submit' ) ) ); ?>" class="btn btn-red nav-register">Register</a>
    <button id="nav-toggle" class="hamburger" aria-label="Toggle menu" aria-expanded="false">
      <span class="hamburger-icon">&#9776;</span>
      <span class="hamburger-close">&#10005;</span>
    </button>
  </div>

  <div id="mobile-menu" class="mobile-menu" hidden>
    <?php
    wp_nav_menu( [
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'mobile-nav-links',
        'fallback_cb'    => 'ritter_fallback_nav',
    ] );
    ?>
    <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'submit' ) ) ); ?>" class="btn btn-red" style="margin-top:24px;text-align:center;justify-content:center;display:flex;">
      Register for Reunion
    </a>
  </div>
</nav>
<?php
function ritter_fallback_nav() {
    $pages = [
        [ '/about',           'About' ],
        [ '/directory',       'Directory' ],
        [ '/then-and-now',    'Then & Now' ],
        [ '/memory-lane',     'Memory Lane' ],
        [ '/roll-call',       'Roll Call' ],
        [ '/hall-of-raiders', 'Hall of Raiders' ],
        [ '/weekend',         'Weekend' ],
        [ '/in-memoriam',     'In Memoriam' ],
    ];
    echo '<ul class="nav-links">';
    foreach ( $pages as [ $path, $label ] ) {
        $url    = esc_url( home_url( $path ) );
        $active = ( isset( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], $path ) !== false ) ? ' class="current-menu-item"' : '';
        echo "<li{$active}><a href=\"{$url}\">{$label}</a></li>";
    }
    echo '</ul>';
}
