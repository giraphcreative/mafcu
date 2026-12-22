<?php


// include the main.js script in the header on the front-end.
function p_scripts() {
	wp_enqueue_script( 'main-js', get_stylesheet_directory_uri() . '/js/main.js', array( 'jquery' ), false, true );
}
add_action( 'wp_enqueue_scripts', 'p_scripts' );


// register a couple nav menus
register_nav_menus( array(
	'main-menu' => 'Main'
) );


// register a generic sidebar.
register_sidebar( array(
	'id' => 'sidebar-generic',
	'name'=> 'General Sidebar',
    'before_widget' => '<div class="widget %2$s">',
    'after_widget' => '</div>',
    'before_title' => '<div class="widget-title"><h4>',
    'after_title' => '</h4></div>',
) );


// set excerpt to short word count.
function custom_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'custom_excerpt_length', 999 );


// add super and subscript to the editor
function my_mce_buttons_2( $buttons ) {	
	$buttons[] = 'superscript';
	$buttons[] = 'subscript';

	return $buttons;
}
add_filter( 'mce_buttons_2', 'my_mce_buttons_2' );


// add excerpt support for pages
add_post_type_support( 'page', 'excerpt' );


/**
 * Join posts and postmeta tables
 */
function custom_search_join( $join ) {
    global $wpdb;
    if ( is_search() && ! is_admin() ) {
        $join .= " LEFT JOIN {$wpdb->postmeta} ON {$wpdb->posts}.ID = {$wpdb->postmeta}.post_id ";
    }
    return $join;
}
add_filter( 'posts_join', 'custom_search_join' );

/**
 * Modify the search query with posts_where
 */
function custom_search_where( $where ) {
    global $wpdb;
    if ( is_search() && ! is_admin() ) {
        $where = preg_replace(
            "/\(\s*{$wpdb->posts}.post_title\s+LIKE\s*(\'[^\']+\')\s*\)/",
            "({$wpdb->posts}.post_title LIKE $1) OR ({$wpdb->postmeta}.meta_value LIKE $1)",
            $where
        );
    }
    return $where;
}
add_filter( 'posts_where', 'custom_search_where' );

/**
 * Prevent duplicate search results
 */
function custom_search_distinct( $where ) {
    if ( is_search() && ! is_admin() ) {
        return "DISTINCT";
    }
    return $where;
}
add_filter( 'posts_distinct', 'custom_search_distinct' );