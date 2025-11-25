<?php
/**
 * Custom Post Type für Dossiers
 */

if (!defined('ABSPATH')) {
    exit;
}

class REI_Steuer_Post_Type {
    
    /**
     * Post Type registrieren
     */
    public static function register() {
        $labels = array(
            'name'                  => _x('Dossiers', 'Post Type General Name', 'rei-steuer-dossier'),
            'singular_name'         => _x('Dossier', 'Post Type Singular Name', 'rei-steuer-dossier'),
            'menu_name'             => __('Immobilien-Dossiers', 'rei-steuer-dossier'),
            'name_admin_bar'        => __('Dossier', 'rei-steuer-dossier'),
            'archives'              => __('Dossier-Archive', 'rei-steuer-dossier'),
            'attributes'            => __('Dossier-Attribute', 'rei-steuer-dossier'),
            'parent_item_colon'     => __('Übergeordnetes Dossier:', 'rei-steuer-dossier'),
            'all_items'             => __('Alle Dossiers', 'rei-steuer-dossier'),
            'add_new_item'          => __('Neues Dossier hinzufügen', 'rei-steuer-dossier'),
            'add_new'               => __('Neu hinzufügen', 'rei-steuer-dossier'),
            'new_item'              => __('Neues Dossier', 'rei-steuer-dossier'),
            'edit_item'             => __('Dossier bearbeiten', 'rei-steuer-dossier'),
            'update_item'           => __('Dossier aktualisieren', 'rei-steuer-dossier'),
            'view_item'             => __('Dossier ansehen', 'rei-steuer-dossier'),
            'view_items'            => __('Dossiers ansehen', 'rei-steuer-dossier'),
            'search_items'          => __('Dossiers durchsuchen', 'rei-steuer-dossier'),
            'not_found'             => __('Nicht gefunden', 'rei-steuer-dossier'),
            'not_found_in_trash'    => __('Nicht im Papierkorb gefunden', 'rei-steuer-dossier'),
        );
        
        $args = array(
            'label'                 => __('Dossier', 'rei-steuer-dossier'),
            'description'           => __('Immobilien-Bewertungs-Dossiers', 'rei-steuer-dossier'),
            'labels'                => $labels,
            'supports'              => array('title', 'custom-fields'),
            'hierarchical'          => false,
            'public'                => true,
            'show_ui'               => true,
            'show_in_menu'          => true,
            'menu_position'         => 5,
            'menu_icon'             => 'dashicons-building',
            'show_in_admin_bar'     => true,
            'show_in_nav_menus'     => false,
            'can_export'            => true,
            'has_archive'           => false,
            'exclude_from_search'   => true,
            'publicly_queryable'    => false,
            'capability_type'       => 'post',
            'show_in_rest'          => true,
            'rest_base'             => 'dossiers',
        );
        
        register_post_type('rei_dossier', $args);
        
        // Meta-Boxen hinzufügen
        add_action('add_meta_boxes', array(__CLASS__, 'add_meta_boxes'));
        add_action('save_post_rei_dossier', array(__CLASS__, 'save_meta_boxes'));
        
        // Admin-Spalten anpassen
        add_filter('manage_rei_dossier_posts_columns', array(__CLASS__, 'set_custom_columns'));
        add_action('manage_rei_dossier_posts_custom_column', array(__CLASS__, 'custom_column_content'), 10, 2);
    }
    
    /**
     * Meta-Boxen hinzufügen
     */
    public static function add_meta_boxes() {
        add_meta_box(
            'rei_dossier_details',
            __('Immobilien-Details', 'rei-steuer-dossier'),
            array(__CLASS__, 'render_details_meta_box'),
            'rei_dossier',
            'normal',
            'high'
        );
        
        add_meta_box(
            'rei_dossier_quality',
            __('Qualität und Zustand', 'rei-steuer-dossier'),
            array(__CLASS__, 'render_quality_meta_box'),
            'rei_dossier',
            'normal',
            'high'
        );
    }
    
    /**
     * Details Meta-Box rendern
     */
    public static function render_details_meta_box($post) {
        wp_nonce_field('rei_dossier_meta_box', 'rei_dossier_meta_box_nonce');
        
        $fields = array(
            'address' => 'Adresse',
            'property_type' => 'Immobilientyp',
            'subtype' => 'Untertyp',
            'deal_type' => 'Geschäftsart',
            'building_year' => 'Baujahr',
            'renovation_year' => 'Renovierungsjahr',
            'net_living_area' => 'Nettowohnfläche (m²)',
            'energy_label' => 'Energieeffizienzklasse',
            'floor_number' => 'Geschossnummer',
            'number_of_floors' => 'Anzahl Geschosse',
            'number_of_rooms' => 'Anzahl Zimmer',
            'number_of_bathrooms' => 'Anzahl Badezimmer',
            'balcony_terrace_area' => 'Balkon/Terrasse (m²)',
            'garden_area' => 'Gartenfläche (m²)',
            'garage_spaces' => 'Garagenplätze',
            'outdoor_parking_spaces' => 'Außenparkplätze',
            'heating_type' => 'Heizungstyp',
            'is_new_building' => 'Neubau',
            'has_lift' => 'Aufzug',
            'asking_price' => 'Angebotspreis (EUR)',
            'virtual_tour_link' => 'Virtueller Rundgang Link',
            'description' => 'Beschreibung',
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_rei_' . $key, true);
            $type = ($key === 'is_new_building' || $key === 'has_lift') ? 'checkbox' : 'text';
            
            echo '<tr>';
            echo '<th><label for="rei_' . $key . '">' . $label . '</label></th>';
            echo '<td>';
            
            if ($type === 'checkbox') {
                echo '<input type="checkbox" id="rei_' . $key . '" name="rei_' . $key . '" value="1" ' . checked($value, '1', false) . '>';
            } elseif ($key === 'description') {
                echo '<textarea id="rei_' . $key . '" name="rei_' . $key . '" rows="4" style="width:100%;">' . esc_textarea($value) . '</textarea>';
            } else {
                echo '<input type="text" id="rei_' . $key . '" name="rei_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;">';
            }
            
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Qualität Meta-Box rendern
     */
    public static function render_quality_meta_box($post) {
        $categories = array(
            'kitchen' => 'Küche',
            'bathroom' => 'Badezimmer',
            'floor' => 'Fußboden',
            'windows' => 'Fenster',
        );
        
        echo '<table class="form-table">';
        foreach ($categories as $key => $label) {
            $quality = get_post_meta($post->ID, '_rei_' . $key . '_quality', true);
            $condition = get_post_meta($post->ID, '_rei_' . $key . '_condition', true);
            
            echo '<tr>';
            echo '<th>' . $label . '</th>';
            echo '<td>';
            echo '<label>Qualität (1-4): <input type="number" name="rei_' . $key . '_quality" value="' . esc_attr($quality) . '" min="0" max="4" style="width:60px;"></label><br>';
            echo '<label>Zustand (1-3): <input type="number" name="rei_' . $key . '_condition" value="' . esc_attr($condition) . '" min="0" max="3" style="width:60px;"></label>';
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Meta-Boxen speichern
     */
    public static function save_meta_boxes($post_id) {
        // Nonce prüfen
        if (!isset($_POST['rei_dossier_meta_box_nonce']) || 
            !wp_verify_nonce($_POST['rei_dossier_meta_box_nonce'], 'rei_dossier_meta_box')) {
            return;
        }
        
        // Autosave prüfen
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        // Berechtigungen prüfen
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // Felder speichern
        $fields = array(
            'address', 'property_type', 'subtype', 'deal_type', 'building_year', 
            'renovation_year', 'net_living_area', 'energy_label', 'floor_number',
            'number_of_floors', 'number_of_rooms', 'number_of_bathrooms',
            'balcony_terrace_area', 'garden_area', 'garage_spaces', 
            'outdoor_parking_spaces', 'heating_type', 'is_new_building', 
            'has_lift', 'asking_price', 'virtual_tour_link', 'description',
            'kitchen_quality', 'kitchen_condition', 'bathroom_quality', 
            'bathroom_condition', 'floor_quality', 'floor_condition',
            'windows_quality', 'windows_condition',
        );
        
        foreach ($fields as $field) {
            if (isset($_POST['rei_' . $field])) {
                update_post_meta($post_id, '_rei_' . $field, sanitize_text_field($_POST['rei_' . $field]));
            } else {
                // Für Checkboxen
                update_post_meta($post_id, '_rei_' . $field, '0');
            }
        }
    }
    
    /**
     * Admin-Spalten definieren
     */
    public static function set_custom_columns($columns) {
        $new_columns = array(
            'cb' => $columns['cb'],
            'title' => $columns['title'],
            'address' => __('Adresse', 'rei-steuer-dossier'),
            'property_type' => __('Immobilientyp', 'rei-steuer-dossier'),
            'date' => $columns['date'],
        );
        return $new_columns;
    }
    
    /**
     * Admin-Spalten-Inhalt
     */
    public static function custom_column_content($column, $post_id) {
        switch ($column) {
            case 'address':
                echo esc_html(get_post_meta($post_id, '_rei_address', true));
                break;
            case 'property_type':
                echo esc_html(get_post_meta($post_id, '_rei_property_type', true));
                break;
        }
    }
}
