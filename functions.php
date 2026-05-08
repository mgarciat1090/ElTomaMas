<?php
/**
 * El Toma Más Theme Functions
 */

// Enqueue styles and scripts
function eltomamas_enqueue_assets()
{
    // Bootstrap CSS
    wp_enqueue_style(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
        array(),
        '5.3.2'
    );

    // Theme stylesheet
    wp_enqueue_style(
        'eltomamas-style',
        get_stylesheet_uri(),
        array('bootstrap'),
        wp_get_theme()->get('Version')
    );

    // Bootstrap JS Bundle (includes Popper)
    wp_enqueue_script(
        'bootstrap',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
        array(),
        '5.3.2',
        true
    );

    // Custom JavaScript
    wp_enqueue_script(
        'eltomamas-script',
        get_template_directory_uri() . '/js/main.js',
        array('jquery', 'gsap'),
        wp_get_theme()->get('Version'),
        true
    );
}
add_action('wp_enqueue_scripts', 'eltomamas_enqueue_assets');

// Theme setup
function eltomamas_theme_setup()
{
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'eltomamas'),
        'footer' => __('Footer Menu', 'eltomamas'),
    ));
}
add_action('after_setup_theme', 'eltomamas_theme_setup');

// Register widget areas
function eltomamas_widgets_init()
{
    register_sidebar(array(
        'name' => __('Sidebar', 'eltomamas'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here to appear in your sidebar.', 'eltomamas'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h2 class="widget-title">',
        'after_title' => '</h2>',
    ));
}
add_action('widgets_init', 'eltomamas_widgets_init');

// Custom navigation walker for Bootstrap 5
class Bootstrap_Nav_Walker extends Walker_Nav_Menu
{
    function start_lvl(&$output, $depth = 0, $args = null)
    {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"dropdown-menu\">\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'nav-item';

        if (in_array('menu-item-has-children', $classes)) {
            $classes[] = 'dropdown';
        }

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names . '>';

        $atts = array();
        $atts['title'] = !empty($item->attr_title) ? $item->attr_title : '';
        $atts['target'] = !empty($item->target) ? $item->target : '';
        $atts['rel'] = !empty($item->xfn) ? $item->xfn : '';
        $atts['href'] = !empty($item->url) ? $item->url : '';

        if (in_array('menu-item-has-children', $classes)) {
            $atts['class'] = 'nav-link dropdown-toggle';
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['role'] = 'button';
            $atts['aria-expanded'] = 'false';
        } else {
            $atts['class'] = 'nav-link';
        }

        $atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ('href' === $attr) ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

function mytheme_enqueue_fontawesome()
{
    wp_enqueue_style(
        'fontawesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_fontawesome');


function mytheme_enqueue_gsap()
{

    // GSAP core
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        array(),
        '3.12.5',
        true
    );

    // ScrollTrigger (si lo vas a usar)
    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        array('gsap'),
        '3.12.5',
        true
    );

}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_gsap');

function mytheme_enqueue_custom_scripts()
{

    wp_enqueue_script(
        'custom-animations',
        get_template_directory_uri() . '/js/animations.js',
        array('gsap'),
        '1.0.1',
        true
    );

}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_custom_scripts');


function mytheme_enqueue_menu_slider_scripts()
{

    wp_enqueue_script(
        'pagination-slider',
        get_template_directory_uri() . '/js/menu-slider.js',
        array('gsap'),
        '1.0.1',
        true
    );

}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_menu_slider_scripts');


function mytheme_enqueue_hero_animations_scripts()
{

    wp_enqueue_script(
        'hero-animations',
        get_template_directory_uri() . '/js/hero-animations.js',
        array('gsap', 'gsap-scrolltrigger'),
        '1.0.1',
        true
    );

    wp_localize_script('hero-animations', 'themeVars', array(
        'imagesUrl' => get_template_directory_uri() . '/assets/images/anim-imgs/',
        'imagesUrlLandscape' => get_template_directory_uri() . '/assets/images/anim-imgs-landscape/'
    ));

}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_hero_animations_scripts');

