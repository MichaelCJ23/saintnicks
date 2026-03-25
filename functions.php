<?php
/**
 * saintnicks functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package saintnicks
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function saintnicks_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on saintnicks, use a find and replace
		* to change 'saintnicks' to the name of your theme in all the template files.
		*/

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'saintnicks' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'saintnicks_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Image sizes
	add_image_size('sd', 851, false); // TABLET
	add_image_size('hd', 1278, false); // HD
	add_image_size('fhd', 1918, false); // FULL HD

	// Add streamlined image sizes with retina versions for mobile and desktop
	add_image_size('sm', 768, false); // Small (sm)
	//add_image_size('sm_retina', 1536, false); // Small Retina (sm) 2x
	add_image_size('md', 992, false); // Medium (md)
	//add_image_size('md_retina', 1984, false); // Medium Retina (md) 2x
	add_image_size('lg', 1200, false); // Large (lg)
	add_image_size('lg_retina', 1920, false); // Large Retina (lg) 2x

	add_image_size('articleSD', 853, 256, true); // TABLET
	add_image_size('articleHD', 1280, 384, true); // HD
	add_image_size('articleFHD', 1920, 576, true); // FHD

	add_image_size('squareSD', 853, 853, true); // TABLET
	

}
add_action( 'after_setup_theme', 'saintnicks_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function saintnicks_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'saintnicks_content_width', 640 );
}
add_action( 'after_setup_theme', 'saintnicks_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function saintnicks_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'saintnicks' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'saintnicks' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'saintnicks_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function saintnicks_scripts() {
	
	// SLICK CSS
	wp_register_style('slick', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css', false);
    wp_enqueue_style('slick');

	//AOS CSS
	wp_register_style('aos', 'https://unpkg.com/aos@2.3.1/dist/aos.css', false, '2.3.1', 'all');
    wp_enqueue_style('aos');

	//MODAL CSS
	// wp_register_style('modal', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css', false, '2.3.1');
	// wp_enqueue_style('modal');

	//BOOTSTRAP CSS
	// wp_register_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', false, '5.3.3');
	// wp_enqueue_style('bootstrap');

	// MAIN CSS
	wp_register_style('styles', get_template_directory_uri() . '/style.css', array(), '2.0', false);
    wp_enqueue_style('styles');

	// JQUERY
	wp_deregister_script('jquery');

    wp_register_script('jquery', 'https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js', array(), '3.6.0', false);
    wp_enqueue_script('jquery');

	// LOZAD JS
	wp_register_script('lozad_js', 'https://cdn.jsdelivr.net/npm/lozad/dist/lozad.min.js', array(), '1.16.0', true);
    wp_enqueue_script('lozad_js');

	// SLICK JS
	wp_register_script('slick_js', 'https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js', array('jquery'), '1.9.0', true);
    wp_enqueue_script('slick_js');

	//LIGHTBOX JS
	wp_register_script('lightbox_js', 'https://cdnjs.cloudflare.com/ajax/libs/fslightbox/3.3.1/index.min.js', array(), '3.3.1', true);
	wp_enqueue_script('lightbox_js');

	if(is_page('547') || is_page('3201')){
		//SNAZZY MAPS JS
		wp_register_script('snazzy_js', 'https://maps.googleapis.com/maps/api/js?key=AIzaSyD9VsgwF1phnkb8qjv_upNjWmqJ85MrJCA', array(), true);
		wp_enqueue_script('snazzy_js'); 

		//SNAZZY JS
		wp_register_script('snazzy', get_template_directory_uri() . '/js/snazzy-maps.js', array('jquery','snazzy_js'), false, true);
		wp_enqueue_script('snazzy');
	}

	if(is_page('923')) {
		//RELLAX PARALLAX
		wp_register_script('rellax_js', 'https://cdnjs.cloudflare.com/ajax/libs/rellax/1.12.1/rellax.min.js', array(), true);
		wp_enqueue_script('rellax_js'); 
	}

	// MODAL JS
	wp_register_script('modal_js', 'https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js', array('jquery'), true);
    wp_enqueue_script('modal_js');

	//SCROLLCLASS JS
	wp_register_script('scrollClass_js', 'https://cdn.jsdelivr.net/npm/jquery-scrollclass@1.0.1/dist/scrollClass.min.js', array('jquery'), true);
    wp_enqueue_script('scrollClass_js');

	//SCROLLYVIDEO JS
	wp_register_script('scrollyVideo_js', 'https://cdn.jsdelivr.net/npm/scrolly-video@latest/dist/scrolly-video.js', array('jquery'), true);
    wp_enqueue_script('scrollyVideo_js');

	//GSAP JS
	wp_register_script('gsap_js', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/gsap.min.js', array('jquery'), true);
    wp_enqueue_script('gsap_js');

	//GSAP JS
	wp_register_script('scrollTrigger_js', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.3/ScrollTrigger.min.js', array('jquery'), true);
    wp_enqueue_script('scrollTrigger_js');

	//ADD TO ANY - SOCIAL SHARE
	wp_register_script('socialshare_js', 'https://static.addtoany.com/menu/page.js', array(), false, true);
    wp_enqueue_script('socialshare_js');

	//TYPE IT
	wp_register_script('typeit_js', 'https://unpkg.com/typeit@8.7.0/dist/index.umd.js', array(), false, true);
    wp_enqueue_script('typeit_js');

	//AOS JS
	wp_register_script('aos_js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array('jquery'), '2.3.1', false);
	wp_enqueue_script('aos_js');

	//LOTTIE PLAYER JS
	wp_register_script('lottie_player_js', 'https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js', array(), false, false);
	wp_enqueue_script('lottie_player_js');

	//WAYPOINT JS
	wp_register_script('waypoint_js', 'https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.js', array('jquery'), false, false);
	wp_enqueue_script('waypoint_js');

	//COUNT UP
	wp_register_script('countup_js', 'https://cdnjs.cloudflare.com/ajax/libs/countup.js/1.9.3/countUp.js', array('jquery'), false, false);
	wp_enqueue_script('countup_js');

	//BOOTSTRAP
	wp_register_script('bootstrap_js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array('jquery'), false, false);
	wp_enqueue_script('bootstrap_js');

	//VERGE3D
	// wp_register_script('verge3d', get_template_directory_uri() . '/node_modules/verge3d/build/v3d.js', array(), false, false);
	// wp_enqueue_script('verge3d');

	// //THREEJS
	// wp_register_script('gltf_loader', 'https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js', array(), false, false);
	// wp_enqueue_script('gltf_loader');


	wp_register_script(
        'textfit', 
        'https://cdnjs.cloudflare.com/ajax/libs/textfit/2.4.0/textFit.min.js', 
        array('jquery'), // Declare jQuery as a dependency
        '1.2.0', 
        true // Load in the footer
    );
    wp_enqueue_script('textfit');

	
	
	// ALL SCRIPTS
	wp_register_script(
		'all-scripts',
		get_template_directory_uri() . '/js/scripts.min.js',
		array('jquery','slick_js','lozad_js'),
		filemtime( get_template_directory() . '/js/scripts.min.js' ), // version based on file's last modified time
		true
	);
	wp_enqueue_script('all-scripts');
	

}
add_action( 'wp_enqueue_scripts', 'saintnicks_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Hide posts default
 */
add_action( 'admin_menu', 'remove_default_post_type' );

function remove_default_post_type() {
    remove_menu_page( 'edit.php' );
}

add_action( 'admin_bar_menu', 'remove_default_post_type_menu_bar', 999 );

function remove_default_post_type_menu_bar( $wp_admin_bar ) {
    $wp_admin_bar->remove_node( 'new-post' );
}

function remove_add_new_post_href_in_admin_bar() {
    ?>
    <script type="text/javascript">
        function remove_add_new_post_href_in_admin_bar() {
            var add_new = document.getElementById('wp-admin-bar-new-content');
            if(!add_new) return;
            var add_new_a = add_new.getElementsByTagName('a')[0];
            if(add_new_a) add_new_a.setAttribute('href','#!');
        }
        remove_add_new_post_href_in_admin_bar();
    </script>
    <?php
}
add_action( 'admin_footer', 'remove_add_new_post_href_in_admin_bar' );


function remove_frontend_post_href(){
    if( is_user_logged_in() ) {
        add_action( 'wp_footer', 'remove_add_new_post_href_in_admin_bar' );
    }
}
add_action( 'init', 'remove_frontend_post_href' );

add_action( 'wp_dashboard_setup', 'remove_draft_widget', 999 );

function remove_draft_widget(){
    remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
}

 /**
 * Stop wordpress guessing url
 */
add_filter( 'do_redirect_guess_404_permalink', 'stop_redirect_guess');

function stop_redirect_guess() {
  return false;
}

/*
* COMMENTS
* Remove comments in its entirety
*/

// Removes from admin menu
add_action( 'admin_menu', 'pk_remove_admin_menus' );
function pk_remove_admin_menus() {
	remove_menu_page( 'edit-comments.php' );
}

// Removes from post and pages
add_action('init', 'pk_remove_comment_support', 100);
function pk_remove_comment_support() {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'page', 'comments' );
}

// Removes from admin bar
add_action( 'wp_before_admin_bar_render', 'pk_remove_comments_admin_bar' );
function pk_remove_comments_admin_bar() {
	global $wp_admin_bar;
	$wp_admin_bar->remove_menu('comments');
}

// flush bug on dev
remove_action( 'shutdown', 'wp_ob_end_flush_all', 1 );


// Debug info
function debug($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

// Options page - wrapped in init hook to avoid translation loading warning
function saintnicks_acf_options_page() {
	if( function_exists('acf_add_options_page') ) {
		acf_add_options_page(array(
			'page_title' 	=> 'Theme General Settings',
			'menu_title'	=> 'Theme Settings',
			'menu_slug' 	=> 'theme-general-settings',
			'capability'	=> 'edit_posts',
			'redirect'		=> false
		));
	}
}
add_action('init', 'saintnicks_acf_options_page', 10);



function my_load_more_scripts() {
	if ( is_post_type_archive('insights') ) {
		global $wp_query; 
	
		// In most cases it is already included on the page and this line can be removed
		//wp_enqueue_script('jquery');
	
		// register our main script but do not enqueue it yet
		wp_register_script( 'my_loadmore', get_stylesheet_directory_uri() . '/js/loadmore.js', array('jquery') );
	
		// now the most interesting part
		// we have to pass parameters to myloadmore.js script but we can get the parameters values only in PHP
		// you can define variables directly in your HTML but I decided that the most proper way is wp_localize_script()
		wp_localize_script( 'my_loadmore', 'loadmore_params', array(
			'ajaxurl' => site_url() . '/wp-admin/admin-ajax.php', // WordPress AJAX
			'posts' => json_encode( $wp_query->query_vars ), // everything about your loop is here
			'current_page' => get_query_var( 'paged' ) ? get_query_var('paged') : 1,
			'max_page' => $wp_query->max_num_pages
		) );
	
		wp_enqueue_script( 'my_loadmore' );
	}
}
add_action( 'wp_enqueue_scripts', 'my_load_more_scripts' );


function loadmore_ajax_handler(){

	$paged = $_POST['page'] + 1;

	$args = array(
        'paged' => $paged,
        'post_type' => 'insights',
        'posts_per_page' => 8,
        'post_status' => 'publish'
    );
 
	// it is always better to use WP_Query but not here
	query_posts( $args );
 
	if( have_posts() ) :
 
		// run the loop
		while( have_posts() ): the_post();
			// look into your theme code how the posts are inserted, but you can use your own HTML of course
			// do you remember? - my example is adapted for Twenty Seventeen theme
			get_template_part( 'template-parts/insights-card', get_post_format() );
			// for the test purposes comment the line above and uncomment the below one
			// the_title();
 
 
		endwhile;
 
	endif;
	die; // here we exit the script and even no wp_reset_query() required!
}
add_action('wp_ajax_loadmore', 'loadmore_ajax_handler'); // wp_ajax_{action}
add_action('wp_ajax_nopriv_loadmore', 'loadmore_ajax_handler'); // wp_ajax_nopriv_{action}



function my_load_more_scriptsProjects() {
	if ( is_post_type_archive('work') ) {
		global $wp_query; 
	
		// In most cases it is already included on the page and this line can be removed
		//wp_enqueue_script('jquery');
	
		// register our main script but do not enqueue it yet
		wp_register_script( 'my_loadmoreProjects', get_stylesheet_directory_uri() . '/js/loadmore-projects.js', array('jquery') );
	
		// now the most interesting part
		// we have to pass parameters to myloadmore.js script but we can get the parameters values only in PHP
		// you can define variables directly in your HTML but I decided that the most proper way is wp_localize_script()
		wp_localize_script( 'my_loadmoreProjects', 'loadmore_paramsProjects', array(
			'ajaxurl' => site_url() . '/wp-admin/admin-ajax.php', // WordPress AJAX
			'posts' => json_encode( $wp_query->query_vars ), // everything about your loop is here
			'current_page' => get_query_var( 'paged' ) ? get_query_var('paged') : 1,
			'max_page' => $wp_query->max_num_pages
		) );
	
		wp_enqueue_script( 'my_loadmoreProjects' );
	}
}
add_action( 'wp_enqueue_scripts', 'my_load_more_scriptsProjects' );


function loadmore_ajax_handlerProjects(){
	// prepare our arguments for the query
	$args = json_decode( stripslashes( $_POST['query'] ), true );
	$args['paged'] = $_POST['page'] + 1; // we need next page to be loaded
	$args['post_status'] = 'publish';
 
	// it is always better to use WP_Query but not here
	query_posts( $args );
 
	if( have_posts() ) :
 
		// run the loop
		while( have_posts() ): the_post();
			// look into your theme code how the posts are inserted, but you can use your own HTML of course
			// do you remember? - my example is adapted for Twenty Seventeen theme
			get_template_part( 'template-parts/project-preview', get_post_format() );
			// for the test purposes comment the line above and uncomment the below one
			// the_title();
		endwhile;
 
	endif;
	die; // here we exit the script and even no wp_reset_query() required!
}
add_action('wp_ajax_loadmoreProjects', 'loadmore_ajax_handlerProjects'); // wp_ajax_{action}
add_action('wp_ajax_nopriv_loadmoreProjects', 'loadmore_ajax_handlerProjects'); // wp_ajax_nopriv_{action}




function add_additional_class_on_a($atts, $item, $args)
{
    if ($args->add_a_class) {
        $atts['class'] = $args->add_a_class;
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'add_additional_class_on_a', 10, 3);



function add_additional_class_on_li($classes, $item, $args)
{
    if ($args->add_li_class) {
        $classes[] = $args->add_li_class;
    }
    return $classes;
}
add_filter('nav_menu_css_class', 'add_additional_class_on_li', 1, 3);


function special_nav_class ($classes, $item) {
  if (in_array('current-menu-item', $classes) ){
    $classes[] = 'current ';
  }
  return $classes;
}
add_filter('nav_menu_css_class' , 'special_nav_class' , 10 , 2);


// remove p tags from CF7
add_filter('wpcf7_autop_or_not', '__return_false');

// Custom filter to replace CF7 submit input with button-with-arrow markup
add_filter('wpcf7_form_elements', function($content) {
    // Match the submit input
    $pattern = '/<input([^>]+type=["\']submit["\'][^>]*)>/i';
    // Replace with button markup
    $content = preg_replace_callback($pattern, function($matches) {
        // Extract attributes
        $attrs = $matches[1];
        // Get value (button text)
        if (preg_match('/value=["\']([^"\']+)["\']/', $attrs, $valMatch)) {
            $value = $valMatch[1];
        } else {
            $value = 'Submit';
        }
        // Get id and class
        $id = '';
        $class = 'button-with-arrow';
        $arrowClass = 'arrow -white';
        if (preg_match('/id=["\']([^"\']+)["\']/', $attrs, $idMatch)) {
            $id = 'id="' . $idMatch[1] . '"';
        }
        if (preg_match('/class=["\']([^"\']+)["\']/', $attrs, $classMatch)) {
            $class = 'button-with-arrow ' . $classMatch[1];
            if (strpos($classMatch[1], '-black') !== false) {
                $arrowClass = 'arrow -black';
            }
        }
        // Compose button
        return '<button type="submit" ' . $id . ' class="' . $class . '"><div class="' . $arrowClass . '"></div><p class="headline">' . esc_html($value) . '</p></button>';
    }, $content);
    return $content;
});


function my_toolbars( $toolbars )
{
    // Uncomment to view format of $toolbars
    /*
    echo '< pre >';
        print_r($toolbars);
    echo '< /pre >';
    die;
    */

    // Add a new toolbar called "Very Simple"
    // - this toolbar has only 1 row of buttons
    $toolbars['Caption'] = array();
	$toolbars['Caption'][1] = array('link', 'alignleft', 'aligncenter', 'alignright' );

	    if ( isset( $toolbars['Full'][1] ) ) {
        // Remove 'formatselect' and 'styleselect' if they exist
        $full = array_diff( $toolbars['Full'][1], array( 'formatselect', 'styleselect' ) );
        
        // Reinsert them in the desired order at the beginning
        array_unshift( $full, 'formatselect', 'styleselect' );

        // Save back to the Full toolbar
        $toolbars['Full'][1] = $full;
    }


    // remove the 'Basic' toolbar completely
    // unset( $toolbars['Basic' ] );

    // return $toolbars - IMPORTANT!
    return $toolbars;
}
add_filter( 'acf/fields/wysiwyg/toolbars' , 'my_toolbars'  );

function my_custom_block_formats( $init ) {
    // Add Subhead as a <p> with class "subhead"
    $style_formats = array(
        array(
            'title'    => 'Subhead',
            'block'    => 'p',
            'classes'  => 'heading -heading-small pb-20px',
            'wrapper'  => false,
        ),
    );

    $init['style_formats'] = json_encode( $style_formats );

    return $init;
}
add_filter( 'tiny_mce_before_init', 'my_custom_block_formats' );


// Get previous and next posts
function wpb_posts_nav(){
    $next_post = get_next_post();
    $prev_post = get_previous_post();
     
    if ( $next_post || $prev_post ) : ?>
     
        <div class="wpb-posts-nav">
            <div>
                <?php if ( ! empty( $prev_post ) ) : ?>                
					<?php include(locate_template('/partials/project-more-projects.php')); ?>
                <?php endif; ?>
            </div>
            <div>
                <?php if ( ! empty( $next_post ) ) : ?>
                    <a href="<?php echo get_permalink( $next_post ); ?>">
						<?php include(locate_template('/partials/project-more-projects.php')); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div> <!-- .wpb-posts-nav -->
     
    <?php endif;
}

// ALLOW GOOGLE MAP ACCESS IN ACF
function my_acf_google_map_api( $api ){
    $api['key'] = 'AIzaSyBCXIF-B8Q8kQRaaaap5xISt1I8caOLggY';
    return $api;
    
}

add_filter('acf/fields/google_map/api', 'my_acf_google_map_api');



function allow_glb_file_uploads( $mime_types ) {
	$mime_types['glb'] = 'application/octet-stream'; // Adding .glb file type with a more generic MIME type
	return $mime_types;
}
add_filter( 'upload_mimes', 'allow_glb_file_uploads' );



function add_first_menu_item($items, $args) {
	// debug('what');
	// debug($args);
    if ($args->name == 'Footer') {
        // Create a new item
        $new_item = new stdClass();
        $new_item->ID = -1; // Negative ID to avoid conflicts
		$new_item->db_id = $new_item->ID; // Set db_id to match the ID
		$new_item->object_id = -1; // Match this with the ID above
		$new_item->menu_item_parent = 0; // No parent item
        $new_item->url = ''; // No URL, as it's not a link
        $new_item->title = 'Saintnicks ' . date('Y') . ' &copy;'; // Dynamic title
        $new_item->menu_order = 0; // Ensure it's the first item
		$new_item->type = 'custom'; // Set the type property
		$new_item->object = 'custom'; // Set the object property
		$new_item->target = ''; // Set target as empty
		$new_item->xfn = ''; // Set xfn as empty
		$new_item->type_label = 'Custom'; // Set type_label as 'Custom'
        $new_item->classes = array('custom-content'); // Add your custom class here

        // Prepend the new item to the menu items array
        array_unshift($items, $new_item);
    }

    return $items;
}

add_filter('wp_get_nav_menu_items', 'add_first_menu_item', 10, 2);


class Custom_Walker_Nav_Menu extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        if ($item->ID == -1) { // Check if the item is your custom item
            $output .= '<span class="site-footer__bottom-item heading -heading-small fw-300 text-white text-decoration-none mb-2 mb-md-0">' . $item->title . '</span>';
        } else {
            parent::start_el($output, $item, $depth, $args, $id); // Default behavior for other items
        }
    }
}

function my_theme_enqueue_scripts() {
    wp_enqueue_script('ajax-filter', get_template_directory_uri() . '/js/ajax-work.js', array('jquery'), null, true);
    wp_localize_script('ajax-filter', 'ajaxfilter', array('ajaxurl' => admin_url('admin-ajax.php')));
}
add_action('wp_enqueue_scripts', 'my_theme_enqueue_scripts');

function filter_function(){

	
    $args = array(
        'post_type' => 'work',
	'post_status'    => 'publish', // This ensures only published posts are retrieved
        'service' => $_POST['service'],
        'posts_per_page' => -1
    );

	//debug($_POST);
	//debug($args);

    $query = new WP_Query($args);

    if($query->have_posts()) :
        while($query->have_posts()): $query->the_post();
		?>
			<?php include(locate_template('/template-parts/project-preview.php')); ?>
		<?php
        endwhile;
		?>
		<?php include(locate_template('/partials/loader.php')); ?>
		<?php
        wp_reset_postdata();
    else : ?>
		<section class="w-100 p-50px text-center">
			<h4 class="w-100 heading -heading-large"><?php echo 'No work found'; ?></h4>
		</section>
		<?php include(locate_template('/partials/loader.php')); ?>
	<?php
    endif;

    die();
}

add_action('wp_ajax_my_filter', 'filter_function'); 
add_action('wp_ajax_nopriv_my_filter', 'filter_function');

function generateUniqueCode() {
	// Generate a unique ID
	$uniqueId = uniqid();

	// Take the last 3 digits of the unique ID
	$code = substr($uniqueId, -3);

	return $code;
}

function handle_form_submission_and_load_content() {
    // Check if the form was submitted and if the session cookie is set
    if (isset($_COOKIE['form_submitted']) && $_COOKIE['form_submitted'] == 'true') {
        // This cookie indicates that the form was submitted during this session       
            // Respond with the exclusive content
			//echo 'content loaded';
            include(locate_template('template-parts/restricted-content.php'));
        } else {
            echo '<p>No file uploaded. Please try again.</p>';
        }

    wp_die(); // Properly terminate the AJAX request
}

// Register the AJAX handler for logged-in and non-logged-in users
add_action('wp_ajax_load_hidden_content', 'handle_form_submission_and_load_content');  // For logged-in users
add_action('wp_ajax_nopriv_load_hidden_content', 'handle_form_submission_and_load_content'); // For non-logged-in users

function ceo_single_page_published_and_draft_posts( $query ) {
    if( is_single() && !is_singular('insights') ) {
        $query->set('post_status', 'publish,draft');
    }
}
add_action('pre_get_posts', 'ceo_single_page_published_and_draft_posts');


function saintnicks_load_textdomain() {
	load_theme_textdomain( 'saintnicks', get_template_directory() . '/languages' );
}
add_action( 'init', 'saintnicks_load_textdomain', 20 );
