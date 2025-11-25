<?php
/**
 * E-Mail-Funktionalität für Dossier-Benachrichtigungen
 */

if (!defined('ABSPATH')) {
    exit;
}

class REI_Steuer_Email {
    
    /**
     * Dossier-Benachrichtigung senden
     */
    public static function send_dossier_notification($post_id) {
        $post = get_post($post_id);
        
        if (!$post || $post->post_type !== 'rei_dossier') {
            return false;
        }
        
        // E-Mail-Empfänger
        $to = get_option('rei_steuer_dossier_email', get_option('admin_email'));
        
        // E-Mail-Betreff
        $subject = sprintf(
            __('Neues Immobilien-Dossier: %s', 'rei-steuer-dossier'),
            $post->post_title
        );
        
        // E-Mail-Inhalt erstellen
        $message = self::build_email_content($post_id);
        
        // E-Mail-Header
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        );
        
        // E-Mail senden
        $sent = wp_mail($to, $subject, $message, $headers);
        
        // Log bei Fehler
        if (!$sent) {
            error_log('REI Steuer Dossier: E-Mail konnte nicht gesendet werden für Post ID ' . $post_id);
        }
        
        return $sent;
    }
    
    /**
     * E-Mail-Inhalt erstellen
     */
    private static function build_email_content($post_id) {
        $post = get_post($post_id);
        
        // Daten abrufen
        $address = get_post_meta($post_id, '_rei_address', true);
        $property_type = get_post_meta($post_id, '_rei_property_type', true);
        $subtype = get_post_meta($post_id, '_rei_subtype', true);
        $deal_type = get_post_meta($post_id, '_rei_deal_type', true);
        $building_year = get_post_meta($post_id, '_rei_building_year', true);
        $renovation_year = get_post_meta($post_id, '_rei_renovation_year', true);
        $net_living_area = get_post_meta($post_id, '_rei_net_living_area', true);
        $number_of_rooms = get_post_meta($post_id, '_rei_number_of_rooms', true);
        $number_of_bathrooms = get_post_meta($post_id, '_rei_number_of_bathrooms', true);
        $asking_price = get_post_meta($post_id, '_rei_asking_price', true);
        
        // Qualitätsbewertungen
        $kitchen_quality = get_post_meta($post_id, '_rei_kitchen_quality', true);
        $kitchen_condition = get_post_meta($post_id, '_rei_kitchen_condition', true);
        $bathroom_quality = get_post_meta($post_id, '_rei_bathroom_quality', true);
        $bathroom_condition = get_post_meta($post_id, '_rei_bathroom_condition', true);
        $floor_quality = get_post_meta($post_id, '_rei_floor_quality', true);
        $floor_condition = get_post_meta($post_id, '_rei_floor_condition', true);
        $windows_quality = get_post_meta($post_id, '_rei_windows_quality', true);
        $windows_condition = get_post_meta($post_id, '_rei_windows_condition', true);
        
        // Beschreibungen für Qualitätsstufen
        $quality_labels = array(
            'kitchen' => array(
                1 => 'Einfach: Unteres Preissegment, klein nur Basisfunktionen',
                2 => 'Normal: Mittleres Preissegment, Standardgeräte',
                3 => 'Gehoben: Markengeräte, geräumige Ausführung',
                4 => 'Luxus: Exklusive Geräte, hochwertige Materialien, grosszügig',
            ),
            'bathroom' => array(
                1 => 'Günstige Ausstattung',
                2 => 'Standardausstattung, normales Material',
                3 => 'Hochwertiges Material / Ausstattung, hochwertige Fliesen',
                4 => 'Sehr geräumig, exklusives Material (z.B. Naturstein)',
            ),
            'floor' => array(
                1 => 'Einfach: Bodenbelag in unterem Preissegment (z.B. PVC, Teppich)',
                2 => 'Normal: Bodenbelag in mittlerem Preissegment (z.B. Laminat, Teppich)',
                3 => 'Gehoben: Parkett, Fliesen',
                4 => 'Luxus: Naturstein, aufwändiges Holzparkett',
            ),
            'windows' => array(
                1 => 'Einfach: Einfachverglasung',
                2 => 'Normal: Isolierverglasung',
                3 => 'Gehoben: Isolierverglasung, Sonnenschutz',
                4 => 'Luxus: Raumhohe Fenster, Hochsicherheitsglas',
            ),
        );
        
        $condition_labels = array(
            1 => 'Modernisierungsbedürftig',
            2 => 'Gut in Stand gehalten',
            3 => 'Neu / kürzlich modernisiert',
        );
        
        // HTML-E-Mail erstellen
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0066cc; color: white; padding: 20px; text-align: center; }
                .content { background-color: #f9f9f9; padding: 20px; }
                .section { margin-bottom: 20px; }
                .section-title { font-size: 18px; font-weight: bold; color: #0066cc; margin-bottom: 10px; border-bottom: 2px solid #0066cc; padding-bottom: 5px; }
                .field { margin-bottom: 8px; }
                .field-label { font-weight: bold; display: inline-block; width: 200px; }
                .field-value { display: inline-block; }
                .stars { color: #ffc107; }
                .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
                .button { display: inline-block; padding: 10px 20px; background-color: #0066cc; color: white; text-decoration: none; border-radius: 5px; margin-top: 10px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Neues Immobilien-Dossier</h1>
                </div>
                
                <div class="content">
                    <div class="section">
                        <div class="section-title">Grundinformationen</div>
                        <div class="field"><span class="field-label">Titel:</span> <span class="field-value"><?php echo esc_html($post->post_title); ?></span></div>
                        <div class="field"><span class="field-label">Adresse:</span> <span class="field-value"><?php echo esc_html($address); ?></span></div>
                        <div class="field"><span class="field-label">Immobilientyp:</span> <span class="field-value"><?php echo esc_html($property_type); ?></span></div>
                        <?php if ($subtype): ?>
                        <div class="field"><span class="field-label">Untertyp:</span> <span class="field-value"><?php echo esc_html($subtype); ?></span></div>
                        <?php endif; ?>
                        <div class="field"><span class="field-label">Geschäftsart:</span> <span class="field-value"><?php echo esc_html($deal_type); ?></span></div>
                        <div class="field"><span class="field-label">Erstellt am:</span> <span class="field-value"><?php echo date_i18n('d.m.Y H:i', strtotime($post->post_date)); ?></span></div>
                    </div>
                    
                    <div class="section">
                        <div class="section-title">Immobiliendetails</div>
                        <?php if ($building_year): ?>
                        <div class="field"><span class="field-label">Baujahr:</span> <span class="field-value"><?php echo esc_html($building_year); ?></span></div>
                        <?php endif; ?>
                        <?php if ($renovation_year): ?>
                        <div class="field"><span class="field-label">Renovierungsjahr:</span> <span class="field-value"><?php echo esc_html($renovation_year); ?></span></div>
                        <?php endif; ?>
                        <?php if ($net_living_area): ?>
                        <div class="field"><span class="field-label">Nettowohnfläche:</span> <span class="field-value"><?php echo esc_html($net_living_area); ?> m²</span></div>
                        <?php endif; ?>
                        <?php if ($number_of_rooms): ?>
                        <div class="field"><span class="field-label">Anzahl Zimmer:</span> <span class="field-value"><?php echo esc_html($number_of_rooms); ?></span></div>
                        <?php endif; ?>
                        <?php if ($number_of_bathrooms): ?>
                        <div class="field"><span class="field-label">Anzahl Badezimmer:</span> <span class="field-value"><?php echo esc_html($number_of_bathrooms); ?></span></div>
                        <?php endif; ?>
                        <?php if ($asking_price): ?>
                        <div class="field"><span class="field-label">Angebotspreis:</span> <span class="field-value"><?php echo number_format((float)$asking_price, 0, ',', '.'); ?> EUR</span></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="section">
                        <div class="section-title">Qualität und Zustand</div>
                        
                        <?php if ($kitchen_quality): ?>
                        <div class="field">
                            <span class="field-label">Küche - Qualität:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $kitchen_quality) . str_repeat('☆', 4 - $kitchen_quality); ?></span>
                                <?php echo isset($quality_labels['kitchen'][$kitchen_quality]) ? $quality_labels['kitchen'][$kitchen_quality] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($kitchen_condition): ?>
                        <div class="field">
                            <span class="field-label">Küche - Zustand:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $kitchen_condition) . str_repeat('☆', 3 - $kitchen_condition); ?></span>
                                <?php echo isset($condition_labels[$kitchen_condition]) ? $condition_labels[$kitchen_condition] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($bathroom_quality): ?>
                        <div class="field">
                            <span class="field-label">Badezimmer - Qualität:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $bathroom_quality) . str_repeat('☆', 4 - $bathroom_quality); ?></span>
                                <?php echo isset($quality_labels['bathroom'][$bathroom_quality]) ? $quality_labels['bathroom'][$bathroom_quality] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($bathroom_condition): ?>
                        <div class="field">
                            <span class="field-label">Badezimmer - Zustand:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $bathroom_condition) . str_repeat('☆', 3 - $bathroom_condition); ?></span>
                                <?php echo isset($condition_labels[$bathroom_condition]) ? $condition_labels[$bathroom_condition] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($floor_quality): ?>
                        <div class="field">
                            <span class="field-label">Fußboden - Qualität:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $floor_quality) . str_repeat('☆', 4 - $floor_quality); ?></span>
                                <?php echo isset($quality_labels['floor'][$floor_quality]) ? $quality_labels['floor'][$floor_quality] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($floor_condition): ?>
                        <div class="field">
                            <span class="field-label">Fußboden - Zustand:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $floor_condition) . str_repeat('☆', 3 - $floor_condition); ?></span>
                                <?php echo isset($condition_labels[$floor_condition]) ? $condition_labels[$floor_condition] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($windows_quality): ?>
                        <div class="field">
                            <span class="field-label">Fenster - Qualität:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $windows_quality) . str_repeat('☆', 4 - $windows_quality); ?></span>
                                <?php echo isset($quality_labels['windows'][$windows_quality]) ? $quality_labels['windows'][$windows_quality] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($windows_condition): ?>
                        <div class="field">
                            <span class="field-label">Fenster - Zustand:</span>
                            <span class="field-value">
                                <span class="stars"><?php echo str_repeat('★', $windows_condition) . str_repeat('☆', 3 - $windows_condition); ?></span>
                                <?php echo isset($condition_labels[$windows_condition]) ? $condition_labels[$windows_condition] : ''; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div style="text-align: center;">
                        <a href="<?php echo admin_url('post.php?post=' . $post_id . '&action=edit'); ?>" class="button">Dossier im WordPress-Backend ansehen</a>
                    </div>
                </div>
                
                <div class="footer">
                    <p>Diese E-Mail wurde automatisch von <?php echo get_bloginfo('name'); ?> generiert.</p>
                    <p><?php echo get_bloginfo('url'); ?></p>
                </div>
            </div>
        </body>
        </html>
        <?php
        
        return ob_get_clean();
    }
}
