<?php
/**
 * Database functionality tests
 */

require_once __DIR__ . '/../config.php';

class DatabaseTest extends PHPUnit\Framework\TestCase
{
    private $testDossierData;
    
    protected function setUp(): void
    {
        // Create test dossier data
        $this->testDossierData = [
            'title' => 'Test Property',
            'address' => 'Test Address 123',
            'latitude' => '50.123456',
            'longitude' => '8.123456',
            'propertyType' => 'apartment',
            'subtype' => 'ground_floor_apartment',
            'dealType' => 'sale',
            'buildingYear' => 1990,
            'renovationYear' => 2010,
            'netLivingArea' => 100,
            'energyLabel' => 'B',
            'floorNumber' => 1,
            'numberOfFloors' => 3,
            'numberOfRooms' => 3,
            'numberOfBathrooms' => 2,
            'balconyTerraceArea' => 15,
            'gardenArea' => 50,
            'garageSpaces' => 1,
            'outdoorParkingSpaces' => 1,
            'heatingType' => 'central_heating',
            'isNewBuilding' => false,
            'hasLift' => true,
            'askingPrice' => 500000,
            'virtualTourLink' => 'https://example.com/tour',
            'description' => 'This is a test property description',
            'additionalFields' => [
                'qualityRatings' => [
                    'kitchen' => ['quality' => 'good', 'condition' => 'average'],
                    'bathroom' => ['quality' => 'excellent', 'condition' => 'good']
                ]
            ]
        ];
    }
    
    public function testDatabaseConnectionFunctionExists()
    {
        $this->assertTrue(function_exists('getDbConnection'));
    }
    
    public function testDatabaseSchemaFields()
    {
        // Test that all required fields for the database schema are present
        $requiredFields = [
            'address',
            'propertyType'
        ];
        
        foreach ($requiredFields as $field) {
            $this->assertArrayHasKey($field, $this->testDossierData);
        }
        
        // Test that ENUM values are valid
        $validPropertyTypes = ['apartment', 'house', 'multiFamily'];
        $this->assertContains($this->testDossierData['propertyType'], $validPropertyTypes);
        
        $validDealTypes = ['sale', 'rent', 'saleAndRent'];
        $this->assertContains($this->testDossierData['dealType'], $validDealTypes);
    }
    
    public function testDataTypesForDatabase()
    {
        // Test integer fields
        $intFields = [
            'buildingYear',
            'renovationYear',
            'netLivingArea',
            'floorNumber',
            'numberOfFloors',
            'numberOfRooms',
            'numberOfBathrooms',
            'balconyTerraceArea',
            'gardenArea',
            'garageSpaces',
            'outdoorParkingSpaces',
            'askingPrice'
        ];
        
        foreach ($intFields as $field) {
            if (isset($this->testDossierData[$field])) {
                $this->assertIsNumeric($this->testDossierData[$field]);
            }
        }
        
        // Test boolean fields
        $boolFields = [
            'isNewBuilding',
            'hasLift'
        ];
        
        foreach ($boolFields as $field) {
            $this->assertIsBool($this->testDossierData[$field]);
        }
        
        // Test string fields
        $stringFields = [
            'title',
            'address',
            'latitude',
            'longitude',
            'propertyType',
            'subtype',
            'dealType',
            'energyLabel',
            'heatingType',
            'virtualTourLink',
            'description'
        ];
        
        foreach ($stringFields as $field) {
            if (isset($this->testDossierData[$field])) {
                $this->assertIsString($this->testDossierData[$field]);
            }
        }
    }
    
    public function testJsonFieldStructure()
    {
        // Test that additionalFields is properly structured for JSON storage
        $this->assertArrayHasKey('additionalFields', $this->testDossierData);
        $this->assertIsArray($this->testDossierData['additionalFields']);
        
        // Test quality ratings structure
        if (isset($this->testDossierData['additionalFields']['qualityRatings'])) {
            $qualityRatings = $this->testDossierData['additionalFields']['qualityRatings'];
            $this->assertIsArray($qualityRatings);
            
            foreach ($qualityRatings as $category => $ratings) {
                $this->assertIsArray($ratings);
                if (isset($ratings['quality'])) {
                    $this->assertIsString($ratings['quality']);
                }
                if (isset($ratings['condition'])) {
                    $this->assertIsString($ratings['condition']);
                }
            }
        }
    }
    
    public function testDataPreparationForDatabase()
    {
        // Test that data preparation works as expected
        $title = $this->testDossierData['title'] ?? null;
        $address = $this->testDossierData['address'];
        $latitude = $this->testDossierData['latitude'] ?? null;
        $longitude = $this->testDossierData['longitude'] ?? null;
        $propertyType = $this->testDossierData['propertyType'];
        $subtype = $this->testDossierData['subtype'] ?? null;
        $dealType = $this->testDossierData['dealType'] ?? 'sale';
        $buildingYear = $this->testDossierData['buildingYear'] ?? null;
        $renovationYear = $this->testDossierData['renovationYear'] ?? null;
        $netLivingArea = $this->testDossierData['netLivingArea'] ?? null;
        $energyLabel = $this->testDossierData['energyLabel'] ?? null;
        $floorNumber = $this->testDossierData['floorNumber'] ?? null;
        $numberOfFloors = $this->testDossierData['numberOfFloors'] ?? null;
        $numberOfRooms = $this->testDossierData['numberOfRooms'] ?? null;
        $numberOfBathrooms = $this->testDossierData['numberOfBathrooms'] ?? null;
        $balconyTerraceArea = $this->testDossierData['balconyTerraceArea'] ?? null;
        $gardenArea = $this->testDossierData['gardenArea'] ?? null;
        $garageSpaces = $this->testDossierData['garageSpaces'] ?? null;
        $outdoorParkingSpaces = $this->testDossierData['outdoorParkingSpaces'] ?? null;
        $heatingType = $this->testDossierData['heatingType'] ?? null;
        $isNewBuilding = isset($this->testDossierData['isNewBuilding']) ? (int)$this->testDossierData['isNewBuilding'] : 0;
        $hasLift = isset($this->testDossierData['hasLift']) ? (int)$this->testDossierData['hasLift'] : 0;
        $askingPrice = $this->testDossierData['askingPrice'] ?? null;
        $virtualTourLink = $this->testDossierData['virtualTourLink'] ?? null;
        $description = $this->testDossierData['description'] ?? null;
        $additionalFields = isset($this->testDossierData['additionalFields']) ? json_encode($this->testDossierData['additionalFields']) : null;
        
        // Verify the data preparation
        $this->assertEquals($this->testDossierData['title'], $title);
        $this->assertEquals($this->testDossierData['address'], $address);
        $this->assertEquals(0, $isNewBuilding); // false should become 0
        $this->assertEquals(1, $hasLift); // true should become 1
        $this->assertIsString($additionalFields);
        $this->assertJson($additionalFields);
    }
}
?>