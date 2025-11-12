<?php
/**
 * Configuration
 */

// Enable error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 0); // Set to 0 in production
ini_set('log_errors', 1);

// Database credentials
define('DB_HOST', 'db5018975437.hosting-data.io');
define('DB_NAME', 'dbs14946072');
define('DB_USER', 'dbu4096300');
define('DB_PASS', 'cOl0gne25!');
define('DB_CHARSET', 'utf8mb4');

// Email settings
define('EMAIL_TO', 'dominik.schurg@gmail.com');
define('EMAIL_FROM', 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
define('EMAIL_SUBJECT', 'Neues Immobilien-Dossier eingegangen');

// CORS settings - adjust if needed
define('ALLOWED_ORIGINS', '*'); // Change to your domain in production

/**
 * Set CORS headers
 */
function setCorsHeaders() {
  if (isset($_SERVER['HTTP_ORIGIN'])) {
    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
  } else {
    header("Access-Control-Allow-Origin: " . ALLOWED_ORIGINS);
  }
  
  header("Access-Control-Allow-Credentials: true");
  header("Access-Control-Max-Age: 86400");
  
  if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD'])) {
      header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    }
    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS'])) {
      header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
    }
    exit(0);
  }
}

/**
 * Send JSON response
 */
function sendJson($data, $statusCode = 200) {
  http_response_code($statusCode);
  header('Content-Type: application/json');
  echo json_encode($data);
  exit;
}

/**
 * Get JSON input from request body
 */
function getJsonInput() {
  $input = file_get_contents('php://input');
  return json_decode($input, true);
}

/**
 * Get database connection
 */
function getDbConnection() {
  // Check if PDO is available
  if (!class_exists('PDO')) {
    error_log("Database connection failed: PDO not available");
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed: PDO not available']);
    exit;
  }
  
  // Check if MySQL driver is available
  $drivers = PDO::getAvailableDrivers();
  if (!in_array('mysql', $drivers)) {
    // If no MySQL driver is available, we'll store data in a file instead
    return null;
  }
  
  try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    return $pdo;
  } catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
  }
}

/**
 * Send email with dossier data
 */
function sendDossierEmail($dossier) {
  $to = EMAIL_TO;
  $subject = EMAIL_SUBJECT;
  $headers = [
    'From: ' . EMAIL_FROM,
    'Reply-To: ' . EMAIL_FROM,
    'Content-Type: text/html; charset=UTF-8',
    'X-Mailer: PHP/' . phpversion()
  ];
  
  // Format dossier data for email
  $message = formatDossierForEmail($dossier);
  
  // Send email
  return mail($to, $subject, $message, implode("\r\n", $headers));
}

/**
 * Format dossier data for email
 */
function formatDossierForEmail($dossier) {
  $propertyTypeLabels = [
    'apartment' => 'Wohnung',
    'house' => 'Haus',
    'multiFamily' => 'Mehrfamilienhaus'
  ];
  
  $dealTypeLabels = [
    'sale' => 'Verkauf',
    'rent' => 'Miete',
    'saleAndRent' => 'Verkauf & Miete'
  ];
  
  $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Neues Immobilien-Dossier</title>
</head>
<body>
    <h2>Neues Immobilien-Dossier eingegangen</h2>
    
    <h3>Grundinformationen</h3>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td><strong>Adresse:</strong></td>
            <td>' . htmlspecialchars($dossier['address'] ?? '') . '</td>
        </tr>';
  
  if (!empty($dossier['title'])) {
    $html .= '<tr>
            <td><strong>Titel:</strong></td>
            <td>' . htmlspecialchars($dossier['title']) . '</td>
        </tr>';
  }
  
  $html .= '<tr>
            <td><strong>Immobilientyp:</strong></td>
            <td>' . ($propertyTypeLabels[$dossier['propertyType']] ?? $dossier['propertyType']) . '</td>
        </tr>';
  
  if (!empty($dossier['subtype'])) {
    $html .= '<tr>
            <td><strong>Untertyp:</strong></td>
            <td>' . htmlspecialchars($dossier['subtype']) . '</td>
        </tr>';
  }
  
  $html .= '<tr>
            <td><strong>Geschäftstyp:</strong></td>
            <td>' . ($dealTypeLabels[$dossier['dealType']] ?? $dossier['dealType']) . '</td>
        </tr>
    </table>';
  
  // Immobiliendetails
  $html .= '<h3 style="margin-top: 20px;">Immobiliendetails</h3>
    <table border="1" cellpadding="5" cellspacing="0">';
  
  if (!empty($dossier['buildingYear'])) {
    $html .= '<tr>
            <td><strong>Baujahr:</strong></td>
            <td>' . htmlspecialchars($dossier['buildingYear']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['renovationYear'])) {
    $html .= '<tr>
            <td><strong>Renovierungsjahr:</strong></td>
            <td>' . htmlspecialchars($dossier['renovationYear']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['netLivingArea'])) {
    $html .= '<tr>
            <td><strong>Nettowohnfläche:</strong></td>
            <td>' . htmlspecialchars($dossier['netLivingArea']) . ' m²</td>
        </tr>';
  }
  
  if (!empty($dossier['energyLabel'])) {
    $html .= '<tr>
            <td><strong>Energieeffizienzklasse:</strong></td>
            <td>' . htmlspecialchars($dossier['energyLabel']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['floorNumber'])) {
    $html .= '<tr>
            <td><strong>Geschossnummer:</strong></td>
            <td>' . htmlspecialchars($dossier['floorNumber']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['numberOfFloors'])) {
    $html .= '<tr>
            <td><strong>Anzahl der Geschosse:</strong></td>
            <td>' . htmlspecialchars($dossier['numberOfFloors']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['numberOfRooms'])) {
    $html .= '<tr>
            <td><strong>Anzahl der Zimmer:</strong></td>
            <td>' . htmlspecialchars($dossier['numberOfRooms']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['numberOfBathrooms'])) {
    $html .= '<tr>
            <td><strong>Anzahl der Badezimmer:</strong></td>
            <td>' . htmlspecialchars($dossier['numberOfBathrooms']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['balconyTerraceArea'])) {
    $html .= '<tr>
            <td><strong>Balkon / Terrasse:</strong></td>
            <td>' . htmlspecialchars($dossier['balconyTerraceArea']) . ' m²</td>
        </tr>';
  }
  
  if (!empty($dossier['gardenArea'])) {
    $html .= '<tr>
            <td><strong>Gartenfläche:</strong></td>
            <td>' . htmlspecialchars($dossier['gardenArea']) . ' m²</td>
        </tr>';
  }
  
  if (!empty($dossier['garageSpaces'])) {
    $html .= '<tr>
            <td><strong>Garagenplätze:</strong></td>
            <td>' . htmlspecialchars($dossier['garageSpaces']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['outdoorParkingSpaces'])) {
    $html .= '<tr>
            <td><strong>Außenparkplätze:</strong></td>
            <td>' . htmlspecialchars($dossier['outdoorParkingSpaces']) . '</td>
        </tr>';
  }
  
  if (!empty($dossier['heatingType'])) {
    $html .= '<tr>
            <td><strong>Heizungstyp:</strong></td>
            <td>' . htmlspecialchars($dossier['heatingType']) . '</td>
        </tr>';
  }
  
  $html .= '<tr>
            <td><strong>Neubau:</strong></td>
            <td>' . ($dossier['isNewBuilding'] ? 'Ja' : 'Nein') . '</td>
        </tr>
        <tr>
            <td><strong>Aufzug:</strong></td>
            <td>' . ($dossier['hasLift'] ? 'Ja' : 'Nein') . '</td>
        </tr>';
  
  if (!empty($dossier['askingPrice'])) {
    $html .= '<tr>
            <td><strong>Angebotspreis:</strong></td>
            <td>' . number_format($dossier['askingPrice'], 0, ',', '.') . ' €</td>
        </tr>';
  }
  
  $html .= '</table>';
  
  // Qualität und Zustand
  if (!empty($dossier['additionalFields']['qualityRatings'])) {
    $html .= '<h3 style="margin-top: 20px;">Qualität und Zustand</h3>
        <table border="1" cellpadding="5" cellspacing="0">';
    
    $qualityLabels = [
      'kitchen' => 'Küche',
      'bathroom' => 'Badezimmer',
      'floor' => 'Boden',
      'windows' => 'Fenster'
    ];
    
    foreach ($dossier['additionalFields']['qualityRatings'] as $category => $ratings) {
      if (!empty($ratings['quality']) || !empty($ratings['condition'])) {
        $html .= '<tr>
                <td><strong>' . ($qualityLabels[$category] ?? ucfirst($category)) . ':</strong></td>
                <td>';
        
        if (!empty($ratings['quality'])) {
          $html .= 'Qualität: ' . htmlspecialchars($ratings['quality']);
        }
        
        if (!empty($ratings['condition'])) {
          $html .= (!empty($ratings['quality']) ? '<br>' : '') . 'Zustand: ' . htmlspecialchars($ratings['condition']);
        }
        
        $html .= '</td>
            </tr>';
      }
    }
    
    $html .= '</table>';
  }
  
  // Beschreibung
  if (!empty($dossier['description']) || !empty($dossier['virtualTourLink'])) {
    $html .= '<h3 style="margin-top: 20px;">Beschreibung</h3>
        <table border="1" cellpadding="5" cellspacing="0">';
    
    if (!empty($dossier['description'])) {
      $html .= '<tr>
                <td><strong>Beschreibung:</strong></td>
                <td>' . nl2br(htmlspecialchars($dossier['description'])) . '</td>
            </tr>';
    }
    
    if (!empty($dossier['virtualTourLink'])) {
      $html .= '<tr>
                <td><strong>Virtueller Rundgang:</strong></td>
                <td><a href="' . htmlspecialchars($dossier['virtualTourLink']) . '">' . htmlspecialchars($dossier['virtualTourLink']) . '</a></td>
            </tr>';
    }
    
    $html .= '</table>';
  }
  
  $html .= '</body>
</html>';
  
  return $html;
}