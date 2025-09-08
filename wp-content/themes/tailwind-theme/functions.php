<?php


function tailwind_theme_enqueue_styles() {
    wp_enqueue_style(
        'tailwindcss',
        get_template_directory_uri() . '/src/output.css',
        array(),
        filemtime(get_template_directory() . '/src/output.css')
    );
}
add_action('wp_enqueue_scripts', 'tailwind_theme_enqueue_styles');

// Register Portfolio CPT
function create_portfolio_cpt() {
    $labels = array(
        'name' => 'Portfolios',
        'singular_name' => 'Portfolio',
        'menu_name' => 'Portfolio',
        'add_new' => 'Add New',
    );

    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'projects'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'show_in_rest' => true,
    );

    register_post_type('portfolio', $args);

    // Register custom taxonomy
    $taxonomy_labels = array(
        'name' => 'Portfolio Types',
        'singular_name' => 'Portfolio Type',
        'menu_name' => 'Portfolio Types',
        'all_items' => 'All Types',
        'add_new_item' => 'Add New Type',
        'edit_item' => 'Edit Type',
    );

    register_taxonomy('portfolio_type', 'portfolio', array(
        'labels' => $taxonomy_labels,
        'hierarchical' => true,
        'show_ui' => true,
        'show_in_rest' => true,
        'rewrite' => array('slug' => 'portfolio-type'),
    ));
}
add_action('init', 'create_portfolio_cpt');

// let ACF appear in REST API
add_filter('acf/rest_api/field_settings/show_in_rest', '__return_true');
add_filter('acf/rest_api/field_data/show_in_rest', '__return_true');


add_theme_support('post-thumbnails');

// customizes the HTML output of Contact Form 7
add_filter('wpcf7_form_elements', function($content){
    $content = str_replace('wpcf7-text', 'wpcf7-text p-3 rounded-xl border border-gray-300 focus:border-pink-400 focus:ring focus:ring-pink-200 w-full', $content);
    $content = str_replace('wpcf7-email', 'wpcf7-email p-3 rounded-xl border border-gray-300 focus:border-pink-400 focus:ring focus:ring-pink-200 w-full', $content);
    $content = str_replace('wpcf7-textarea wpcf7-form-control', 'wpcf7-textarea wpcf7-form-control p-3 rounded-xl border border-gray-300 focus:border-pink-400 focus:ring focus:ring-pink-200 w-full', $content);
    $content = str_replace('wpcf7-submit', 'wpcf7-submit bg-[#FF80AA] text-white font-bold py-3 px-6 rounded-xl hover:bg-pink-500 transition cursor-pointer', $content);
    return $content;
});

// Enable REST API filter by taxonomy for portfolio
function filter_portfolio_by_taxonomy( $args, $request ) {
    $tax_query = array();

    if ( ! empty( $request['portfolio_type'] ) ) {
        $tax_query[] = array(
            'taxonomy' => 'portfolio_type',
            'field'    => 'term_id',
            'terms'    => $request['portfolio_type'],
        );
    }

    if ( $tax_query ) {
        $args['tax_query'] = $tax_query;
    }

    return $args;
}
add_filter( 'rest_portfolio_query', 'filter_portfolio_by_taxonomy', 10, 2 );
