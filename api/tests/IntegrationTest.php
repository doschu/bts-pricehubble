<?php
/**
 * Integration tests for the full form submission process
 */

require_once __DIR__ . '/../config.php';

class IntegrationTest extends PHPUnit\Framework\TestCase
{
    private $testDossierData;
    
    protected function setUp(): void
    {
        // Create complete test dossier data that simulates a real form submission
        $this->testDossierData = [
            'title' => 'Modern Apartment in City Center',
            'address' => 'Main Street 123, 12345 City',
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
            'virtualTourLink' => 'https://example.com/virtual-tour',
            'description' => 'Beautiful modern apartment located in the heart of the city. Recently renovated with high-quality materials.',
            'additionalFields' => [
                'qualityRatings' => [
                    'kitchen' => ['quality' => 'good', 'condition' => 'average'],
                    'bathroom' => ['quality' => 'excellent', 'condition' => 'good'],
                    'floor' => ['quality' => 'very_good', 'condition' => 'excellent'],
                    'windows' => ['quality' => 'good', 'condition' => 'good']
                ]
            ]
        ];
    }
    
    public function testFullFormSubmissionProcess()
    {
        // Test 1: Validate that all required data is present
        $this->assertArrayHasKey('address', $this->testDossierData);
        $this->assertArrayHasKey('propertyType', $this->testDossierData);
        $this->assertNotEmpty($this->testDossierData['address']);
        $this->assertNotEmpty($this->testDossierData['propertyType']);
        
        // Test 2: Validate data preparation for database storage
        $preparedData = $this->prepareDossierDataForStorage($this->testDossierData);
        
        $this->assertIsString($preparedData['title']);
        $this->assertIsString($preparedData['address']);
        $this->assertIsInt($preparedData['netLivingArea']);
        $this->assertIsInt($preparedData['numberOfRooms']);
        $this->assertIsInt($preparedData['askingPrice']);
        $this->assertIsInt($preparedData['isNewBuilding']); // Should be 0 or 1
        $this->assertIsInt($preparedData['hasLift']); // Should be 0 or 1
        $this->assertIsString($preparedData['additionalFields']); // Should be JSON string
        
        // Test 3: Validate email formatting
        $emailContent = formatDossierForEmail($this->testDossierData);
        $this->assertIsString($emailContent);
        $this->assertStringContainsString($this->testDossierData['address'], $emailContent);
        $this->assertStringContainsString('500.000 €', $emailContent);
        $this->assertStringContainsString('100 m²', $emailContent);
        $this->assertStringContainsString('3', $emailContent);
        
        // Test 4: Validate JSON structure
        $decodedAdditionalFields = json_decode($preparedData['additionalFields'], true);
        $this->assertIsArray($decodedAdditionalFields);
        $this->assertArrayHasKey('qualityRatings', $decodedAdditionalFields);
        
        // Test 5: Validate boolean conversion
        $this->assertEquals(0, $preparedData['isNewBuilding']);
        $this->assertEquals(1, $preparedData['hasLift']);
    }
    
    public function testEdgeCases()
    {
        // Test with minimal data (only required fields)
        $minimalData = [
            'address' => 'Minimal Address',
            'propertyType' => 'house'
        ];
        
        $preparedMinimalData = $this->prepareDossierDataForStorage($minimalData);
        
        $this->assertEquals('Minimal Address', $preparedMinimalData['address']);
        $this->assertEquals('house', $preparedMinimalData['propertyType']);
        $this->assertEquals('sale', $preparedMinimalData['dealType']); // Default value
        $this->assertEquals(0, $preparedMinimalData['isNewBuilding']); // Default false
        $this->assertEquals(0, $preparedMinimalData['hasLift']); // Default false
        
        // Test with null additional fields
        $dataWithNullFields = $this->testDossierData;
        $dataWithNullFields['additionalFields'] = null;
        
        $preparedDataWithNull = $this->prepareDossierDataForStorage($dataWithNullFields);
        $this->assertNull($preparedDataWithNull['additionalFields']);
    }
    
    /**
     * Simulate the data preparation process from dossiers.php
     */
    private function prepareDossierDataForStorage($data)
    {
        return [
            'title' => $data['title'] ?? null,
            'address' => $data['address'],
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'propertyType' => $data['propertyType'],
            'subtype' => $data['subtype'] ?? null,
            'dealType' => $data['dealType'] ?? 'sale',
            'buildingYear' => $data['buildingYear'] ?? null,
            'renovationYear' => $data['renovationYear'] ?? null,
            'netLivingArea' => $data['netLivingArea'] ?? null,
            'energyLabel' => $data['energyLabel'] ?? null,
            'floorNumber' => $data['floorNumber'] ?? null,
            'numberOfFloors' => $data['numberOfFloors'] ?? null,
            'numberOfRooms' => $data['numberOfRooms'] ?? null,
            'numberOfBathrooms' => $data['numberOfBathrooms'] ?? null,
            'balconyTerraceArea' => $data['balconyTerraceArea'] ?? null,
            'gardenArea' => $data['gardenArea'] ?? null,
            'garageSpaces' => $data['garageSpaces'] ?? null,
            'outdoorParkingSpaces' => $data['outdoorParkingSpaces'] ?? null,
            'heatingType' => $data['heatingType'] ?? null,
            'isNewBuilding' => isset($data['isNewBuilding']) ? (int)$data['isNewBuilding'] : 0,
            'hasLift' => isset($data['hasLift']) ? (int)$data['hasLift'] : 0,
            'askingPrice' => $data['askingPrice'] ?? null,
            'virtualTourLink' => $data['virtualTourLink'] ?? null,
            'description' => $data['description'] ?? null,
            'additionalFields' => isset($data['additionalFields']) ? json_encode($data['additionalFields']) : null
        ];
    }
}
?>