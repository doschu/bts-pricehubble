<?php
/**
 * Dossiers API Endpoint
 * Handles dossier creation and email sending
 */

require_once 'config.php';

// Set CORS headers
setCorsHeaders();

// Set JSON content type
header('Content-Type: application/json');

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Get database connection
$db = getDbConnection();

// If no database connection, we'll store data in a file
if ($db === null) {
  handlePostFileStorage();
  exit;
}

// Route handling - only allow POST for creating dossiers
switch ($method) {
  case 'POST':
    handlePost($db);
    break;
  case 'GET':
  case 'PUT':
  case 'DELETE':
    sendJson(['error' => 'Method not allowed'], 405);
    break;
  default:
    sendJson(['error' => 'Method not allowed'], 405);
}

/**
 * POST - Create new dossier and send email (database storage)
 */
function handlePost($db) {
  $data = getJsonInput();
  
  if (!$data) {
    sendJson(['error' => 'Invalid JSON input'], 400);
    return;
  }
  
  // Validate required fields
  if (!isset($data['address']) || empty($data['address'])) {
    sendJson(['error' => 'Address is required'], 400);
    return;
  }
  
  if (!isset($data['propertyType']) || empty($data['propertyType'])) {
    sendJson(['error' => 'Property type is required'], 400);
    return;
  }
  
  // Prepare data
  $title = $data['title'] ?? null;
  $address = $data['address'];
  $latitude = $data['latitude'] ?? null;
  $longitude = $data['longitude'] ?? null;
  $propertyType = $data['propertyType'];
  $subtype = $data['subtype'] ?? null;
  $dealType = $data['dealType'] ?? 'sale';
  $buildingYear = $data['buildingYear'] ?? null;
  $renovationYear = $data['renovationYear'] ?? null;
  $netLivingArea = $data['netLivingArea'] ?? null;
  $energyLabel = $data['energyLabel'] ?? null;
  $floorNumber = $data['floorNumber'] ?? null;
  $numberOfFloors = $data['numberOfFloors'] ?? null;
  $numberOfRooms = $data['numberOfRooms'] ?? null;
  $numberOfBathrooms = $data['numberOfBathrooms'] ?? null;
  $balconyTerraceArea = $data['balconyTerraceArea'] ?? null;
  $gardenArea = $data['gardenArea'] ?? null;
  $garageSpaces = $data['garageSpaces'] ?? null;
  $outdoorParkingSpaces = $data['outdoorParkingSpaces'] ?? null;
  $heatingType = $data['heatingType'] ?? null;
  $isNewBuilding = isset($data['isNewBuilding']) ? (int)$data['isNewBuilding'] : 0;
  $hasLift = isset($data['hasLift']) ? (int)$data['hasLift'] : 0;
  $askingPrice = $data['askingPrice'] ?? null;
  $virtualTourLink = $data['virtualTourLink'] ?? null;
  $description = $data['description'] ?? null;
  $additionalFields = isset($data['additionalFields']) ? json_encode($data['additionalFields']) : null;
  
  // Insert into database
  $stmt = $db->prepare("
    INSERT INTO dossiers (
      title, address, latitude, longitude, propertyType, subtype, dealType,
      buildingYear, renovationYear, netLivingArea, energyLabel, floorNumber,
      numberOfFloors, numberOfRooms, numberOfBathrooms, balconyTerraceArea,
      gardenArea, garageSpaces, outdoorParkingSpaces, heatingType,
      isNewBuilding, hasLift, askingPrice, virtualTourLink, description,
      additionalFields
    ) VALUES (
      ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )
  ");
  
  if (!$stmt) {
    error_log("Database prepare failed: " . $db->errorInfo());
    sendJson(['error' => 'Failed to prepare database statement'], 500);
    return;
  }
  
  try {
    $result = $stmt->execute([
      $title, $address, $latitude, $longitude, $propertyType, $subtype, $dealType,
      $buildingYear, $renovationYear, $netLivingArea, $energyLabel, $floorNumber,
      $numberOfFloors, $numberOfRooms, $numberOfBathrooms, $balconyTerraceArea,
      $gardenArea, $garageSpaces, $outdoorParkingSpaces, $heatingType,
      $isNewBuilding, $hasLift, $askingPrice, $virtualTourLink, $description,
      $additionalFields
    ]);
    
    if (!$result) {
      error_log("Database execute failed: " . print_r($stmt->errorInfo(), true));
      sendJson(['error' => 'Failed to execute database statement'], 500);
      return;
    }
    
    $dossierId = $db->lastInsertId();
    
    // Fetch the created dossier
    $stmt = $db->prepare("SELECT * FROM dossiers WHERE id = ?");
    if (!$stmt) {
      error_log("Database prepare failed for select: " . $db->errorInfo());
      sendJson(['error' => 'Failed to prepare database statement for select'], 500);
      return;
    }
    
    $stmt->execute([$dossierId]);
    $dossier = $stmt->fetch();
    
    if (!$dossier) {
      error_log("Failed to fetch created dossier with ID: " . $dossierId);
      sendJson(['error' => 'Failed to fetch created dossier'], 500);
      return;
    }
    
    if ($dossier['additionalFields']) {
      $dossier['additionalFields'] = json_decode($dossier['additionalFields'], true);
    }
    $dossier['isNewBuilding'] = (bool)$dossier['isNewBuilding'];
    $dossier['hasLift'] = (bool)$dossier['hasLift'];
    
    // Send email with dossier data
    $emailSent = sendDossierEmail($dossier);
    
    // Return success response regardless of email status
    sendJson([
      'id' => $dossierId,
      'message' => 'Dossier created successfully and email sent',
      'emailSent' => $emailSent
    ], 201);
  } catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    sendJson(['error' => 'Failed to create dossier'], 500);
  }
}

/**
 * POST - Create new dossier and send email (file storage)
 */
function handlePostFileStorage() {
  $data = getJsonInput();
  
  if (!$data) {
    sendJson(['error' => 'Invalid JSON input'], 400);
    return;
  }
  
  // Validate required fields
  if (!isset($data['address']) || empty($data['address'])) {
    sendJson(['error' => 'Address is required'], 400);
    return;
  }
  
  if (!isset($data['propertyType']) || empty($data['propertyType'])) {
    sendJson(['error' => 'Property type is required'], 400);
    return;
  }
  
  // Generate a unique ID for the dossier
  $dossierId = uniqid('dossier_', true);
  
  // Add timestamp
  $data['id'] = $dossierId;
  $data['createdAt'] = date('Y-m-d H:i:s');
  
  // Create storage directory if it doesn't exist
  $storageDir = __DIR__ . '/storage';
  if (!is_dir($storageDir)) {
    mkdir($storageDir, 0755, true);
  }
  
  // Save dossier to file
  $filename = $storageDir . '/' . $dossierId . '.json';
  $result = file_put_contents($filename, json_encode($data, JSON_PRETTY_PRINT));
  
  if ($result === false) {
    error_log("Failed to save dossier to file: " . $filename);
    sendJson(['error' => 'Failed to save dossier'], 500);
    return;
  }
  
  // Send email with dossier data
  $emailSent = sendDossierEmail($data);
  
  // Return success response
  sendJson([
    'id' => $dossierId,
    'message' => 'Dossier created successfully and email sent',
    'emailSent' => $emailSent
  ], 201);
}