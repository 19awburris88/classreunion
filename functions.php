<?php
defined( 'ABSPATH' ) || exit;

/* ──────────────────────────────────────────────
   Theme Setup
────────────────────────────────────────────── */
function ritter_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ] );

    register_nav_menus( [
        'primary' => __( 'Primary Navigation', 'ritter-reunion' ),
        'footer'  => __( 'Footer Navigation', 'ritter-reunion' ),
    ] );
}
add_action( 'after_setup_theme', 'ritter_setup' );

/* ──────────────────────────────────────────────
   Enqueue Assets
────────────────────────────────────────────── */
function ritter_enqueue_assets() {
    $ver = wp_get_theme()->get( 'Version' );

    // Google Fonts
    wp_enqueue_style(
        'ritter-fonts',
        'https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Inter:wght@400;500;600;700&display=swap',
        [],
        null
    );

    // Design system CSS
    wp_enqueue_style( 'ritter-theme', get_template_directory_uri() . '/assets/css/theme.css', [ 'ritter-fonts' ], $ver );

    // Navbar JS
    wp_enqueue_script( 'ritter-nav', get_template_directory_uri() . '/assets/js/nav.js', [], $ver, true );

    // Countdown (only on front page)
    if ( is_front_page() ) {
        wp_enqueue_script( 'ritter-countdown', get_template_directory_uri() . '/assets/js/countdown.js', [], $ver, true );
    }

    // Music player (site-wide)
    wp_enqueue_script( 'ritter-music', get_template_directory_uri() . '/assets/js/music-player.js', [], $ver, true );

    // Directory search (only on directory page)
    if ( is_page( 'directory' ) ) {
        wp_enqueue_script( 'ritter-directory', get_template_directory_uri() . '/assets/js/directory-search.js', [], $ver, true );
    }
}
add_action( 'wp_enqueue_scripts', 'ritter_enqueue_assets' );

/* ──────────────────────────────────────────────
   Custom Post Types
────────────────────────────────────────────── */
function ritter_register_cpts() {

    // Classmate — used by Directory, Roll Call, Then & Now
    register_post_type( 'classmate', [
        'labels' => [
            'name'               => 'Classmates',
            'singular_name'      => 'Classmate',
            'add_new_item'       => 'Add New Classmate',
            'edit_item'          => 'Edit Classmate',
            'all_items'          => 'All Classmates',
            'search_items'       => 'Search Classmates',
            'not_found'          => 'No classmates found.',
        ],
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-groups',
        'supports'           => [ 'title', 'thumbnail', 'editor' ],
        'has_archive'        => false,
        'rewrite'            => [ 'slug' => 'classmates' ],
    ] );

    // Memorial — used by In Memoriam
    register_post_type( 'memorial', [
        'labels' => [
            'name'          => 'In Memoriam',
            'singular_name' => 'Memorial',
            'add_new_item'  => 'Add Memorial Entry',
            'edit_item'     => 'Edit Memorial Entry',
            'all_items'     => 'All Memorial Entries',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-heart',
        'supports'     => [ 'title', 'thumbnail', 'editor' ],
        'has_archive'  => false,
        'rewrite'      => [ 'slug' => 'memorial' ],
    ] );

    // Hall of Raiders
    register_post_type( 'hall_raider', [
        'labels' => [
            'name'          => 'Hall of Raiders',
            'singular_name' => 'Hall of Raider',
            'add_new_item'  => 'Add Hall Entry',
            'edit_item'     => 'Edit Hall Entry',
            'all_items'     => 'All Hall Entries',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-star-filled',
        'supports'     => [ 'title', 'thumbnail', 'editor' ],
        'has_archive'  => false,
        'rewrite'      => [ 'slug' => 'hall-of-raiders' ],
    ] );

    // Superlatives
    register_post_type( 'superlative', [
        'labels' => [
            'name'          => 'Superlatives',
            'singular_name' => 'Superlative',
            'add_new_item'  => 'Add Superlative',
            'edit_item'     => 'Edit Superlative',
            'all_items'     => 'All Superlatives',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-awards',
        'supports'     => [ 'title' ],
        'has_archive'  => false,
        'rewrite'      => [ 'slug' => 'superlatives' ],
    ] );

    // Memory — used by Memory Lane
    register_post_type( 'memory', [
        'labels' => [
            'name'          => 'Memories',
            'singular_name' => 'Memory',
            'add_new_item'  => 'Add Memory',
            'edit_item'     => 'Edit Memory',
            'all_items'     => 'All Memories',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'menu_icon'    => 'dashicons-camera',
        'supports'     => [ 'title', 'thumbnail' ],
        'has_archive'  => false,
        'rewrite'      => [ 'slug' => 'memories' ],
    ] );
}
add_action( 'init', 'ritter_register_cpts' );

/* ──────────────────────────────────────────────
   Meta Boxes
────────────────────────────────────────────── */
function ritter_add_meta_boxes() {
    add_meta_box( 'classmate_meta', 'Classmate Details', 'ritter_classmate_meta_cb', 'classmate', 'normal', 'high' );
    add_meta_box( 'memorial_meta', 'Memorial Details', 'ritter_memorial_meta_cb', 'memorial', 'normal', 'high' );
    add_meta_box( 'hall_raider_meta', 'Hall of Raiders Details', 'ritter_hall_raider_meta_cb', 'hall_raider', 'normal', 'high' );
    add_meta_box( 'superlative_meta', 'Superlative Details', 'ritter_superlative_meta_cb', 'superlative', 'normal', 'high' );
    add_meta_box( 'memory_meta', 'Memory Details', 'ritter_memory_meta_cb', 'memory', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'ritter_add_meta_boxes' );

function ritter_meta_field( $label, $name, $value, $type = 'text' ) {
    $val = esc_attr( $value );
    if ( $type === 'textarea' ) {
        echo "<p><label><strong>{$label}</strong><br><textarea name=\"{$name}\" rows=\"3\" style=\"width:100%\">{$val}</textarea></label></p>";
    } else {
        echo "<p><label><strong>{$label}</strong><br><input type=\"{$type}\" name=\"{$name}\" value=\"{$val}\" style=\"width:100%\"></label></p>";
    }
}

function ritter_classmate_meta_cb( $post ) {
    wp_nonce_field( 'ritter_classmate_save', 'ritter_classmate_nonce' );
    $fields = [
        [ 'City / State',     'classmate_city',         'text' ],
        [ 'Occupation',       'classmate_occupation',   'text' ],
        [ 'Family Status',    'classmate_family',       'text' ],
        [ 'Maiden Name',      'classmate_maiden_name',  'text' ],
        [ 'Fun Fact',         'classmate_fun_fact',     'text' ],
        [ 'LinkedIn URL',     'classmate_linkedin',     'url' ],
        [ 'Instagram URL',    'classmate_instagram',    'url' ],
        [ 'Initials (e.g. AB)', 'classmate_initials',  'text' ],
        [ 'Avatar Color (hex)', 'classmate_color',      'text' ],
    ];
    foreach ( $fields as [ $label, $key, $type ] ) {
        ritter_meta_field( $label, $key, get_post_meta( $post->ID, "_{$key}", true ), $type );
    }
    // Then/Now photo IDs
    ritter_meta_field( 'Then Photo (Attachment ID)', 'classmate_then_photo', get_post_meta( $post->ID, '_classmate_then_photo', true ) );
    ritter_meta_field( 'Now Photo (Attachment ID)',  'classmate_now_photo',  get_post_meta( $post->ID, '_classmate_now_photo', true ) );
}

function ritter_memorial_meta_cb( $post ) {
    wp_nonce_field( 'ritter_memorial_save', 'ritter_memorial_nonce' );
    ritter_meta_field( 'Graduation Year', 'memorial_grad_year', get_post_meta( $post->ID, '_memorial_grad_year', true ) );
    ritter_meta_field( 'Tribute / Bio', 'memorial_tribute', get_post_meta( $post->ID, '_memorial_tribute', true ), 'textarea' );
}

function ritter_hall_raider_meta_cb( $post ) {
    wp_nonce_field( 'ritter_hall_save', 'ritter_hall_nonce' );
    ritter_meta_field( 'Category (e.g. Technology)', 'hall_raider_category',    get_post_meta( $post->ID, '_hall_raider_category', true ) );
    ritter_meta_field( 'Tagline',                    'hall_raider_tagline',     get_post_meta( $post->ID, '_hall_raider_tagline', true ) );
    ritter_meta_field( 'Description',                'hall_raider_description', get_post_meta( $post->ID, '_hall_raider_description', true ), 'textarea' );
    ritter_meta_field( 'Initials (e.g. AB)',         'hall_raider_initials',    get_post_meta( $post->ID, '_hall_raider_initials', true ) );
    ritter_meta_field( 'Avatar Color (hex)',          'hall_raider_color',       get_post_meta( $post->ID, '_hall_raider_color', true ) );
}

function ritter_superlative_meta_cb( $post ) {
    wp_nonce_field( 'ritter_superlative_save', 'ritter_superlative_nonce' );
    ritter_meta_field( 'Icon (emoji)',    'superlative_icon',        get_post_meta( $post->ID, '_superlative_icon', true ) );
    ritter_meta_field( 'Description',    'superlative_description', get_post_meta( $post->ID, '_superlative_description', true ) );
    ritter_meta_field( 'Winner Name',    'superlative_winner',      get_post_meta( $post->ID, '_superlative_winner', true ) );
}

function ritter_memory_meta_cb( $post ) {
    wp_nonce_field( 'ritter_memory_save', 'ritter_memory_nonce' );
    $categories = [ 'Sports', 'Homecoming', 'Prom', 'Spirit Week', 'Senior Trip', 'Graduation' ];
    $current    = get_post_meta( $post->ID, '_memory_category', true );
    echo '<p><label><strong>Category</strong><br><select name="memory_category" style="width:100%">';
    foreach ( $categories as $cat ) {
        $sel = selected( $current, $cat, false );
        echo "<option value=\"{$cat}\" {$sel}>{$cat}</option>";
    }
    echo '</select></label></p>';
    ritter_meta_field( 'Caption', 'memory_caption', get_post_meta( $post->ID, '_memory_caption', true ) );
    ritter_meta_field( 'CSS Gradient (optional)', 'memory_gradient', get_post_meta( $post->ID, '_memory_gradient', true ) );
}

/* ──────────────────────────────────────────────
   Save Meta
────────────────────────────────────────────── */
function ritter_save_meta( $post_id ) {
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $post_type = get_post_type( $post_id );

    $maps = [
        'classmate'  => [ 'nonce' => 'ritter_classmate_nonce', 'action' => 'ritter_classmate_save', 'keys' => [
            'classmate_city', 'classmate_occupation', 'classmate_family', 'classmate_maiden_name',
            'classmate_fun_fact', 'classmate_linkedin', 'classmate_instagram',
            'classmate_initials', 'classmate_color', 'classmate_then_photo', 'classmate_now_photo',
        ]],
        'memorial'   => [ 'nonce' => 'ritter_memorial_nonce', 'action' => 'ritter_memorial_save', 'keys' => [
            'memorial_grad_year', 'memorial_tribute',
        ]],
        'hall_raider' => [ 'nonce' => 'ritter_hall_nonce', 'action' => 'ritter_hall_save', 'keys' => [
            'hall_raider_category', 'hall_raider_tagline', 'hall_raider_description', 'hall_raider_initials', 'hall_raider_color',
        ]],
        'superlative' => [ 'nonce' => 'ritter_superlative_nonce', 'action' => 'ritter_superlative_save', 'keys' => [
            'superlative_icon', 'superlative_description', 'superlative_winner',
        ]],
        'memory' => [ 'nonce' => 'ritter_memory_nonce', 'action' => 'ritter_memory_save', 'keys' => [
            'memory_category', 'memory_caption', 'memory_gradient',
        ]],
    ];

    if ( ! isset( $maps[ $post_type ] ) ) return;
    $map = $maps[ $post_type ];

    if ( ! isset( $_POST[ $map['nonce'] ] ) || ! wp_verify_nonce( $_POST[ $map['nonce'] ], $map['action'] ) ) return;

    foreach ( $map['keys'] as $key ) {
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, "_{$key}", sanitize_text_field( $_POST[ $key ] ) );
        }
    }
}
add_action( 'save_post', 'ritter_save_meta' );

/* ──────────────────────────────────────────────
   Helper: get_classmate_meta
────────────────────────────────────────────── */
function ritter_get_classmate( $post_id ) {
    $meta_keys = [
        'city', 'occupation', 'family', 'maiden_name',
        'fun_fact', 'linkedin', 'instagram',
        'initials', 'color', 'then_photo', 'now_photo',
    ];
    $data = [ 'id' => $post_id, 'name' => get_the_title( $post_id ) ];
    foreach ( $meta_keys as $key ) {
        $data[ $key ] = get_post_meta( $post_id, "_classmate_{$key}", true );
    }
    $data['photo_url'] = get_the_post_thumbnail_url( $post_id, 'medium' );
    return $data;
}

/* ──────────────────────────────────────────────
   Helper: avatar initials block
────────────────────────────────────────────── */
function ritter_avatar( $initials, $color, $photo_url = '' ) {
    if ( $photo_url ) {
        return "<img src=\"" . esc_url( $photo_url ) . "\" alt=\"\" class=\"avatar\" style=\"object-fit:cover;\">";
    }
    $bg  = esc_attr( $color ?: '#C8102E' );
    $ini = esc_html( $initials ?: '?' );
    return "<div class=\"avatar\" style=\"background:{$bg}\">{$ini}</div>";
}

/* ──────────────────────────────────────────────
   Flush rewrite rules on activation
────────────────────────────────────────────── */
function ritter_activation() {
    ritter_register_cpts();
    flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ritter_activation' );
