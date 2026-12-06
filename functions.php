<?php
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'twentytwentyfive-child-style',
        get_stylesheet_uri(),
        array( 'twentytwentyfive-style' ),
        wp_get_theme()->get( 'Version' )
    );

    // Feuille de styles principale : assets/css/main.css
    $main_css = get_stylesheet_directory() . '/assets/css/main.css';
    wp_enqueue_style(
        'greenup-main',
        get_stylesheet_directory_uri() . '/assets/css/main.css',
        array( 'twentytwentyfive-child-style' ),
        file_exists( $main_css ) ? filemtime( $main_css ) : null
    );
} );