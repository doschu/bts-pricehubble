<?php
/**
 * Plugin Name: REI Steuer Immobilienbewertung
 * Plugin URI: https://btssteuer6739.live-website.com
 * Description: Immobilienbewertungs-Formular mit Sternebewertungssystem - React App Integration
 * Version: 1.0.0
 * Author: BTS Steuer
 * Author URI: https://btssteuer6739.live-website.com
 * Text Domain: rei-steuer-app
 */

if (!defined('ABSPATH')) {
    exit;
}

class REI_Steuer_App {
    
    /**
     * Plugin initialisieren
     */
    public static function init() {
        // Shortcode registrieren
        add_shortcode('rei_immobilienbewertung', array(__CLASS__, 'render_app'));
        
        // Assets enqueue
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_assets'));
    }
    
    /**
     * Assets laden
     */
    public static function enqueue_assets() {
        // Nur laden, wenn der Shortcode auf der Seite ist
        global $post;
        if (is_a($post, 'WP_Post') && has_shortcode($post->post_content, 'rei_immobilienbewertung')) {
            $plugin_url = plugin_dir_url(__FILE__);
            
            // CSS laden
            $css_files = glob(plugin_dir_path(__FILE__) . 'assets/assets/*.css');
            if (!empty($css_files)) {
                foreach ($css_files as $css_file) {
                    $css_filename = basename($css_file);
                    wp_enqueue_style(
                        'rei-steuer-app-' . md5($css_filename),
                        $plugin_url . 'assets/assets/' . $css_filename,
                        array(),
                        '1.0.0'
                    );
                }
            }
            
            // JavaScript laden
            $js_files = glob(plugin_dir_path(__FILE__) . 'assets/assets/*.js');
            if (!empty($js_files)) {
                foreach ($js_files as $js_file) {
                    $js_filename = basename($js_file);
                    wp_enqueue_script(
                        'rei-steuer-app-' . md5($js_filename),
                        $plugin_url . 'assets/assets/' . $js_filename,
                        array(),
                        '1.0.0',
                        true
                    );
                }
            }
        }
    }
    
    /**
     * React App rendern
     */
    public static function render_app($atts) {
        // Shortcode-Attribute
        $atts = shortcode_atts(array(
            'width' => '100%',
            'height' => 'auto',
        ), $atts, 'rei_immobilienbewertung');
        
        // HTML-Inhalt aus index.html lesen
        $html_file = plugin_dir_path(__FILE__) . 'assets/index.html';
        
        if (!file_exists($html_file)) {
            return '<p style="color: red;">Fehler: React App konnte nicht geladen werden.</p>';
        }
        
        $html_content = file_get_contents($html_file);
        
        // Pfade anpassen
        $plugin_url = plugin_dir_url(__FILE__) . 'assets/';
        $html_content = str_replace('href="/assets/', 'href="' . $plugin_url . 'assets/', $html_content);
        $html_content = str_replace('src="/assets/', 'src="' . $plugin_url . 'assets/', $html_content);
        $html_content = str_replace('href="/', 'href="' . $plugin_url, $html_content);
        $html_content = str_replace('src="/', 'src="' . $plugin_url, $html_content);
        
        // Nur den Body-Inhalt extrahieren
        preg_match('/<body[^>]*>(.*?)<\/body>/is', $html_content, $matches);
        $body_content = isset($matches[1]) ? $matches[1] : '';
        
        // Wrapper mit Styling
        $output = '<div class="rei-steuer-app-wrapper" style="width: ' . esc_attr($atts['width']) . '; height: ' . esc_attr($atts['height']) . ';">';
        $output .= $body_content;
        $output .= '</div>';
        
        // Inline-Styles für bessere Integration
        $output .= '<style>
            .rei-steuer-app-wrapper {
                margin: 0 auto;
                padding: 20px 0;
            }
            .rei-steuer-app-wrapper #root {
                width: 100%;
                max-width: 1200px;
                margin: 0 auto;
            }
        </style>';
        
        return $output;
    }
}

// Plugin initialisieren
add_action('plugins_loaded', array('REI_Steuer_App', 'init'));
