<?php
/**
 * REST API Endpoints für Dossiers
 */

if (!defined('ABSPATH')) {
    exit;
}

class REI_Steuer_REST_API {
    
    /**
     * REST-Routen registrieren
     */
    public static function register_routes() {
        register_rest_route('rei-steuer/v1', '/dossier', array(
            'methods' => 'POST',
            'callback' => array(__CLASS__, 'create_dossier'),
            'permission_callback' => '__return_true', // Öffentlich zugänglich
        ));
        
        register_rest_route('rei-steuer/v1', '/dossier/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array(__CLASS__, 'get_dossier'),
            'permission_callback' => '__return_true',
        ));
    }
    
    /**
     * Dossier erstellen
     */
    public static function create_dossier($request) {
        $params = $request->get_json_params();
        
        // Validierung
        if (empty($params['address'])) {
            return new WP_Error('missing_address', 'Adresse ist erforderlich', array('status' => 400));
        }
        
        if (empty($params['propertyType'])) {
            return new WP_Error('missing_property_type', 'Immobilientyp ist erforderlich', array('status' => 400));
        }
        
        // Post erstellen
        $post_data = array(
            'post_type' => 'rei_dossier',
            'post_title' => !empty($params['title']) ? $params['title'] : 'Dossier - ' . $params['address'],
            'post_status' => 'publish',
            'post_author' => 1, // Admin-Benutzer
        );
        
        $post_id = wp_insert_post($post_data);
        
        if (is_wp_error($post_id)) {
            return new WP_Error('creation_failed', 'Dossier konnte nicht erstellt werden', array('status' => 500));
        }
        
        // Meta-Felder speichern
        $meta_fields = array(
            'address' => $params['address'] ?? '',
            'latitude' => $params['latitude'] ?? '',
            'longitude' => $params['longitude'] ?? '',
            'property_type' => $params['propertyType'] ?? '',
            'subtype' => $params['subtype'] ?? '',
            'deal_type' => $params['dealType'] ?? 'sale',
            'building_year' => $params['buildingYear'] ?? '',
            'renovation_year' => $params['renovationYear'] ?? '',
            'net_living_area' => $params['netLivingArea'] ?? '',
            'energy_label' => $params['energyLabel'] ?? '',
            'floor_number' => $params['floorNumber'] ?? '',
            'number_of_floors' => $params['numberOfFloors'] ?? '',
            'number_of_rooms' => $params['numberOfRooms'] ?? '',
            'number_of_bathrooms' => $params['numberOfBathrooms'] ?? '',
            'balcony_terrace_area' => $params['balconyTerraceArea'] ?? '',
            'garden_area' => $params['gardenArea'] ?? '',
            'garage_spaces' => $params['garageSpaces'] ?? '',
            'outdoor_parking_spaces' => $params['outdoorParkingSpaces'] ?? '',
            'heating_type' => $params['heatingType'] ?? '',
            'is_new_building' => isset($params['isNewBuilding']) ? (int)$params['isNewBuilding'] : 0,
            'has_lift' => isset($params['hasLift']) ? (int)$params['hasLift'] : 0,
            'asking_price' => $params['askingPrice'] ?? '',
            'virtual_tour_link' => $params['virtualTourLink'] ?? '',
            'description' => $params['description'] ?? '',
        );
        
        // Qualitätsbewertungen speichern
        if (isset($params['qualityRatings'])) {
            $quality_ratings = $params['qualityRatings'];
            
            if (isset($quality_ratings['kitchen'])) {
                $meta_fields['kitchen_quality'] = $quality_ratings['kitchen']['quality'] ?? 0;
                $meta_fields['kitchen_condition'] = $quality_ratings['kitchen']['condition'] ?? 0;
            }
            
            if (isset($quality_ratings['bathroom'])) {
                $meta_fields['bathroom_quality'] = $quality_ratings['bathroom']['quality'] ?? 0;
                $meta_fields['bathroom_condition'] = $quality_ratings['bathroom']['condition'] ?? 0;
            }
            
            if (isset($quality_ratings['floor'])) {
                $meta_fields['floor_quality'] = $quality_ratings['floor']['quality'] ?? 0;
                $meta_fields['floor_condition'] = $quality_ratings['floor']['condition'] ?? 0;
            }
            
            if (isset($quality_ratings['windows'])) {
                $meta_fields['windows_quality'] = $quality_ratings['windows']['quality'] ?? 0;
                $meta_fields['windows_condition'] = $quality_ratings['windows']['condition'] ?? 0;
            }
        }
        
        // Alle Meta-Felder speichern
        foreach ($meta_fields as $key => $value) {
            update_post_meta($post_id, '_rei_' . $key, sanitize_text_field($value));
        }
        
        // E-Mail senden
        $email_sent = REI_Steuer_Email::send_dossier_notification($post_id);
        
        // Dossier-Daten abrufen
        $dossier = self::get_dossier_data($post_id);
        
        // Erfolgreiche Antwort
        return new WP_REST_Response(array(
            'id' => $post_id,
            'message' => 'Dossier erfolgreich erstellt und E-Mail versendet',
            'emailSent' => $email_sent,
            'dossier' => $dossier,
        ), 201);
    }
    
    /**
     * Dossier abrufen
     */
    public static function get_dossier($request) {
        $post_id = $request['id'];
        
        $post = get_post($post_id);
        
        if (!$post || $post->post_type !== 'rei_dossier') {
            return new WP_Error('not_found', 'Dossier nicht gefunden', array('status' => 404));
        }
        
        $dossier = self::get_dossier_data($post_id);
        
        return new WP_REST_Response($dossier, 200);
    }
    
    /**
     * Dossier-Daten zusammenstellen
     */
    private static function get_dossier_data($post_id) {
        $post = get_post($post_id);
        
        $data = array(
            'id' => $post_id,
            'title' => $post->post_title,
            'createdAt' => $post->post_date,
            'address' => get_post_meta($post_id, '_rei_address', true),
            'latitude' => get_post_meta($post_id, '_rei_latitude', true),
            'longitude' => get_post_meta($post_id, '_rei_longitude', true),
            'propertyType' => get_post_meta($post_id, '_rei_property_type', true),
            'subtype' => get_post_meta($post_id, '_rei_subtype', true),
            'dealType' => get_post_meta($post_id, '_rei_deal_type', true),
            'buildingYear' => get_post_meta($post_id, '_rei_building_year', true),
            'renovationYear' => get_post_meta($post_id, '_rei_renovation_year', true),
            'netLivingArea' => get_post_meta($post_id, '_rei_net_living_area', true),
            'energyLabel' => get_post_meta($post_id, '_rei_energy_label', true),
            'floorNumber' => get_post_meta($post_id, '_rei_floor_number', true),
            'numberOfFloors' => get_post_meta($post_id, '_rei_number_of_floors', true),
            'numberOfRooms' => get_post_meta($post_id, '_rei_number_of_rooms', true),
            'numberOfBathrooms' => get_post_meta($post_id, '_rei_number_of_bathrooms', true),
            'balconyTerraceArea' => get_post_meta($post_id, '_rei_balcony_terrace_area', true),
            'gardenArea' => get_post_meta($post_id, '_rei_garden_area', true),
            'garageSpaces' => get_post_meta($post_id, '_rei_garage_spaces', true),
            'outdoorParkingSpaces' => get_post_meta($post_id, '_rei_outdoor_parking_spaces', true),
            'heatingType' => get_post_meta($post_id, '_rei_heating_type', true),
            'isNewBuilding' => (bool)get_post_meta($post_id, '_rei_is_new_building', true),
            'hasLift' => (bool)get_post_meta($post_id, '_rei_has_lift', true),
            'askingPrice' => get_post_meta($post_id, '_rei_asking_price', true),
            'virtualTourLink' => get_post_meta($post_id, '_rei_virtual_tour_link', true),
            'description' => get_post_meta($post_id, '_rei_description', true),
            'qualityRatings' => array(
                'kitchen' => array(
                    'quality' => (int)get_post_meta($post_id, '_rei_kitchen_quality', true),
                    'condition' => (int)get_post_meta($post_id, '_rei_kitchen_condition', true),
                ),
                'bathroom' => array(
                    'quality' => (int)get_post_meta($post_id, '_rei_bathroom_quality', true),
                    'condition' => (int)get_post_meta($post_id, '_rei_bathroom_condition', true),
                ),
                'floor' => array(
                    'quality' => (int)get_post_meta($post_id, '_rei_floor_quality', true),
                    'condition' => (int)get_post_meta($post_id, '_rei_floor_condition', true),
                ),
                'windows' => array(
                    'quality' => (int)get_post_meta($post_id, '_rei_windows_quality', true),
                    'condition' => (int)get_post_meta($post_id, '_rei_windows_condition', true),
                ),
            ),
        );
        
        return $data;
    }
}
