<?php

function hgblu_theme_support()
{
  add_theme_support('custom-logo');
  add_theme_support('post-thumbnails');
  add_theme_support('title-tag');
  //we gotta understand if we gon keep only this code for the menu or also add the positions
  add_theme_support('menus');
}

add_action('after_setup_theme', 'hgblu_theme_support');

function giacomobogiani_enqueue_assets() {
    // Rimuovi la barra di amministrazione nella versione frontend
    show_admin_bar(false);
    
    // Stili
    wp_enqueue_style('giacomobogiani-style', get_stylesheet_uri(), array(), filemtime(get_template_directory() . '/style.css'));
    wp_enqueue_style('bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css', array(), '1.13.1');
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Michroma&display=swap', array(), null);
    
    // Scripts
    wp_enqueue_script('jquery');
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array('jquery'), '11.0.0', true);
    
    // Carica il menu.js con dipendenza da jQuery
    wp_enqueue_script(
        'giacomobogiani-menu', 
        get_template_directory_uri() . '/assets/js/menu.js', 
        array('jquery'), 
        filemtime(get_template_directory() . '/assets/js/menu.js'), 
        true
    );
    
    // Aggiungi dati localizzati se necessario
    wp_localize_script('giacomobogiani-menu', 'wpData', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'template_url' => get_template_directory_uri()
    ));
}
add_action('wp_enqueue_scripts', 'giacomobogiani_enqueue_assets');

// Rimuovi le funzioni duplicate
remove_action('wp_enqueue_scripts', 'theme_enqueue_styles');
remove_action('wp_enqueue_scripts', 'theme_enqueue_scripts');

//allows svgs uploads
function cc_mime_types($mimes)
{
  $mimes['svg'] = 'image/svg+xml';
  return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');

//disables gutenberg
add_filter('use_block_editor_for_post', '__return_false', 10);

//remove block library css & comment reply box
add_action('wp_enqueue_scripts', function () {
  wp_dequeue_style('wp_block_library');
  wp_dequeue_script('comment-reply');
});

//remove wp emojis
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

//disable wp rest api
add_filter('json_enabled', '__return_false');
add_filter('json_jsonp_enabled', '__return_false');

//avoids wp to automatically install their new theme every year
define('CORE_UPGRADE_SKIP_NEW_BUNDLED', true);

// Remove XML-RPC in WordPress
add_filter('xmlrpc_enabled', '__return_false');

function hgblu_menus()
{
  $locations = array(
    'primary' => 'Primary Menu'
  );

  register_nav_menus($locations);
}

add_action('init', 'hgblu_menus');

function register_my_menus()
{
  register_nav_menus(
    array(
      'fullscreen-menu' => __('Menu Full Screen', 'text_domain')
    )
  );
}
add_action('init', 'register_my_menus');


// Caricamento degli stili
function theme_enqueue_styles() {
    // Stile principale
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/style.css', array(), '1.0.0');
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css');
    
    // Font personalizzati
    wp_enqueue_style('font-share', 'https://api.fontshare.com/v2/css?f[]=switzer@100,101,200,201,300,301,400,401,500,501,600,601,700,701,800,801,900,901,1,2&display=swap');
    
    // Fancybox
    wp_enqueue_style('fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css');
}
add_action('wp_enqueue_scripts', 'theme_enqueue_styles');
function giacomo_enqueue_main_style() {
    // Carica il CSS principale del tema
    wp_enqueue_style(
        'giacomo-main-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array(),
        filemtime(get_template_directory() . '/assets/css/style.css')
    );
}
add_action('wp_enqueue_scripts', 'giacomo_enqueue_main_style');
// Caricamento degli script
function theme_enqueue_scripts() {
    // jQuery (se necessario)
    wp_enqueue_script('jquery');
    
    // Script personalizzati
wp_enqueue_script('main-js', get_template_directory_uri() . '/src/js/main.js', array('jquery'), '1.0.0', true);    
    // Fancybox
    wp_enqueue_script('fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js', array('jquery'), '6.0', true);
}
add_action('wp_enqueue_scripts', 'theme_enqueue_scripts');
?>