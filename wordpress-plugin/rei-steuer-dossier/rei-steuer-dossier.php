<?php
/**
 * Plugin Name: REI Steuer Dossier
 * Plugin URI: https://www.rei-steuer.de
 * Description: Verwaltet Immobilien-Dossiers mit Qualitätsbewertungen und stellt eine REST API für die React-Frontend-Integration bereit.
 * Version: 1.0.0
 * Author: BTS Steuer
 * Author URI: https://btssteuer6739.live-website.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: rei-steuer-dossier
 * Domain Path: /languages
 */

// Verhindere direkten Zugriff
if (!defined('ABSPATH')) {
    exit;
}

// Plugin-Konstanten definieren
define('REI_STEUER_DOSSIER_VERSION', '1.0.0');
define('REI_STEUER_DOSSIER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('REI_STEUER_DOSSIER_PLUGIN_URL', plugin_dir_url(__FILE__));

// Haupt-Plugin-Klasse
class REI_Steuer_Dossier {
    
    /**
     * Singleton-Instanz
     */
    private static $instance = null;
    
    /**
     * Singleton-Instanz abrufen
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Konstruktor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->init_hooks();
    }
    
    /**
     * Abhängigkeiten laden
     */
    private function load_dependencies() {
        require_once REI_STEUER_DOSSIER_PLUGIN_DIR . 'includes/class-post-type.php';
        require_once REI_STEUER_DOSSIER_PLUGIN_DIR . 'includes/class-rest-api.php';
        require_once REI_STEUER_DOSSIER_PLUGIN_DIR . 'includes/class-email.php';
    }
    
    /**
     * Hooks initialisieren
     */
    private function init_hooks() {
        add_action('init', array($this, 'load_textdomain'));
        add_action('init', array('REI_Steuer_Post_Type', 'register'));
        add_action('rest_api_init', array('REI_Steuer_REST_API', 'register_routes'));
        
        // Aktivierungs-Hook
        register_activation_hook(__FILE__, array($this, 'activate'));
        
        // Deaktivierungs-Hook
        register_deactivation_hook(__FILE__, array($this, 'deactivate'));
    }
    
    /**
     * Textdomain laden
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'rei-steuer-dossier',
            false,
            dirname(plugin_basename(__FILE__)) . '/languages'
        );
    }
    
    /**
     * Plugin-Aktivierung
     */
    public function activate() {
        // Custom Post Type registrieren
        REI_Steuer_Post_Type::register();
        
        // Permalinks neu schreiben
        flush_rewrite_rules();
        
        // Standardoptionen setzen
        if (!get_option('rei_steuer_dossier_email')) {
            update_option('rei_steuer_dossier_email', get_option('admin_email'));
        }
    }
    
    /**
     * Plugin-Deaktivierung
     */
    public function deactivate() {
        // Permalinks neu schreiben
        flush_rewrite_rules();
    }
}

// Plugin initialisieren
function rei_steuer_dossier_init() {
    return REI_Steuer_Dossier::get_instance();
}

// Plugin starten
rei_steuer_dossier_init();
