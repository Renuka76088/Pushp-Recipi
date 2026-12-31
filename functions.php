<?php
function pushp_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'pushp_setup' );

function pushp_assets() {
    wp_enqueue_style( 'pushp-fonts', 'https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;1,400;1,700&family=Poppins&display=swap', array(), null );
    wp_enqueue_style( 'pushp-style', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
}
add_action( 'wp_enqueue_scripts', 'pushp_assets' );

function pushp_img( $name ) {
    return esc_url( get_template_directory_uri() . '/assets/' . $name );
}

function pushp_icon( $name ) {
    $p = array(
        'clock'  => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l-3 2"/>',
        'pot'    => '<path d="M5 11h14v10H5zM3 14h2m14 0h2M4 11h16M9 2q2 2 0 5M12 2q2 2 0 5M15 2q2 2 0 5"/>',
        'bowl'   => '<path d="M2 12h20c-1 5-5 8-10 8S3 17 2 12zM5 12c1-7 13-7 14 0M9 10h1m4-1h1"/>',
        'sort'   => '<path d="M3 6h11M3 12h9M3 18h7M19 5v14m-3-3 3 3 3-3"/>',
        'filter' => '<path d="M3 6h18M3 12h18M3 18h18M15 3v6M8 9v6M14 15v6"/>',
        'search' => '<circle cx="10" cy="10" r="6"/><path d="m15 15 6 6"/>',
        'insta'  => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M17 7h.01"/>',
        'fb'     => '<path d="M14 22V10q0-4 4-3M9 13h8"/>',
        'x'      => '<path d="M4 4l12 16h4L8 4zM4 20 20 4"/>',
    );
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">' . $p[ $name ] . '</svg>';
}

/* Saari dishes yahin badlein (home + recipe page dono yahan se lete hain) */
function pushp_dishes() {
    $out = array();
    foreach ( array(
        array('Gobi Paneer','30 Mins','Easy','Dinner','gobi.jpg'), array('Paneer Butter Masala','30 Mins','Easy','Dinner'),
        array('Masala Poha','15 Mins','Easy','Breakfast'), array('Chole Bhature','45 Mins','Medium','Lunch'),
        array('Samosa','40 Mins','Medium','Snacks'), array('Veg Biryani','50 Mins','Medium','Lunch'),
        array('Aloo Paratha','25 Mins','Easy','Breakfast'), array('Shahi Paneer','40 Mins','Medium','Special'),
    ) as $r ) {
        $slug = strtolower( str_replace( ' ', '-', $r[0] ) );
        $out[ $slug ] = array( 'slug'=>$slug, 'name'=>$r[0], 'time'=>$r[1], 'mode'=>$r[2], 'meal'=>$r[3],
            'image'=>isset( $r[4] ) ? $r[4] : '', 'video'=>'', /* video: assets ki mp4 file */
            'ingredients'=>array_fill( 0, 6, 'Lorem Ipsum' ), 'steps'=>array_fill( 0, 6, 'Lorem Ipsum:' ) );
    }
    foreach ( $out as $k => $v ) {
        $out[$k]['desc'] = 'Lorem Ipsum: is recipe ka chhota sa description yahan likhein.';
        $out[$k]['ingredients'] = array( 'Main' => array_fill( 0, 6, array( 1, '', 'Lorem Ipsum' ) ) );
        $out[$k]['steps'] = array_fill( 0, 6, array( 'Lorem Ipsum', 'Step ki detail yahan likhein.' ) );
    }
    /* Sample recipe: apni asli quantity aur steps se check karein */
    $out['gobi-paneer']['desc'] = 'Soft paneer and fresh gobi cooked in a spicy onion tomato gravy with Pushp masale. Serve hot with roti or naan.';
    $out['gobi-paneer']['ingredients'] = array(
        'Vegetables' => array( array(2,'cups','gobi florets'), array(200,'g','paneer cubes'), array(1,'','onion, chopped'), array(2,'','tomatoes, pureed') ),
        'Masala' => array( array(2,'tsp','Pushp Paneer Masala'), array(1,'tsp','Pushp Chilli Powder'), array(1,'tbsp','ginger garlic paste'), array(2,'tbsp','oil') ),
    );
    $out['gobi-paneer']['steps'] = array(
        array('Prepare the gobi','Cut into florets and blanch in salted water for 3 minutes.'),
        array('Fry the paneer','Lightly fry the cubes till golden and keep aside.'),
        array('Make the base','Saute onion and ginger garlic paste, then add the tomato puree.'),
        array('Add the masala','Stir in the Pushp masale and cook till oil separates.'),
        array('Cook the gobi','Add gobi, cover and cook on low flame till tender.'),
        array('Finish','Mix in the paneer, simmer for 2 minutes and serve.'),
    );
    $out['gobi-paneer']['video'] = 'video.mp4'; /* abhi sample video */
    return $out;
}

function pushp_recipe_url( $slug ) {
    $page = get_page_by_path( 'recipe' );
    return esc_url( add_query_arg( 'dish', $slug, $page ? get_permalink( $page ) : home_url( '/recipe/' ) ) );
}

/* "Recipe" page apne aap ban jata hai */
function pushp_make_page() {
    if ( ! get_page_by_path( 'recipe' ) ) {
        wp_insert_post( array( 'post_title'=>'Recipe', 'post_name'=>'recipe', 'post_type'=>'page', 'post_status'=>'publish' ) );
    }
}
add_action( 'admin_init', 'pushp_make_page' );

/* Visitor ki tips: WordPress Comments me "Pending" aati hain, approve karne par dikhti hain */
function pushp_save_tip() {
    check_admin_referer( 'pushp_tip' );
    $dish = sanitize_title( wp_unslash( $_POST['dish'] ?? '' ) );
    $name = sanitize_text_field( wp_unslash( $_POST['tip_name'] ?? '' ) );
    $tip  = sanitize_textarea_field( wp_unslash( $_POST['tip'] ?? '' ) );
    $page = get_page_by_path( 'recipe' );
    if ( $page && $name && $tip && empty( $_POST['website'] ) && array_key_exists( $dish, pushp_dishes() ) ) {
        wp_insert_comment( array(
            'comment_post_ID' => $page->ID, 'comment_author' => $name, 'comment_content' => mb_substr( $tip, 0, 400 ),
            'comment_type' => 'pushp_tip', 'comment_approved' => 0, 'comment_meta' => array( 'dish' => $dish ),
        ) );
    }
    wp_safe_redirect( add_query_arg( 'tip', 'sent', wp_get_referer() ?: home_url( '/' ) ) . '#tips' );
    exit;
}
add_action( 'admin_post_pushp_tip', 'pushp_save_tip' );
add_action( 'admin_post_nopriv_pushp_tip', 'pushp_save_tip' );
