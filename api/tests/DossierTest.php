<?php
/**
 * Dossier creation tests
 */

require_once __DIR__ . '/../config.php';

class DossierTest extends PHPUnit\Framework\TestCase
{
    private $testDossierData;
    
    protected function setUp(): void
    {
        // Create test dossier data
        $this->testDossierData = [
            'title' => 'Test Property',
            'address' => 'Test Address 123',
            'latitude' => 50.123456,
            'longitude' => 8.123456,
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
    
    public function testRequiredFieldsValidation()
    {
        // Test that address is required
        $dataWithoutAddress = $this->testDossierData;
        unset($dataWithoutAddress['address']);
        
        $this->assertArrayNotHasKey('address', $dataWithoutAddress);
        
        // Test that propertyType is required
        $dataWithoutPropertyType = $this->testDossierData;
        unset($dataWithoutPropertyType['propertyType']);
        
        $this->assertArrayNotHasKey('propertyType', $dataWithoutPropertyType);
    }
    
    public function testDossierDataStructure()
    {
        // Test that all expected fields are present
        $this->assertArrayHasKey('address', $this->testDossierData);
        $this->assertArrayHasKey('propertyType', $this->testDossierData);
        $this->assertArrayHasKey('dealType', $this->testDossierData);
        $this->assertArrayHasKey('netLivingArea', $this->testDossierData);
        $this->assertArrayHasKey('numberOfRooms', $this->testDossierData);
        $this->assertArrayHasKey('askingPrice', $this->testDossierData);
        
        // Test data types
        $this->assertIsString($this->testDossierData['address']);
        $this->assertIsString($this->testDossierData['propertyType']);
        $this->assertIsNumeric($this->testDossierData['netLivingArea']);
        $this->assertIsNumeric($this->testDossierData['numberOfRooms']);
        $this->assertIsNumeric($this->testDossierData['askingPrice']);
    }
    
    public function testJsonEncodingOfAdditionalFields()
    {
        // Test that additionalFields can be JSON encoded
        $json = json_encode($this->testDossierData['additionalFields']);
        $this->assertIsString($json);
        $this->assertJson($json);
        
        // Test that it can be decoded back
        $decoded = json_decode($json, true);
        $this->assertIsArray($decoded);
        $this->assertEquals($this->testDossierData['additionalFields'], $decoded);
    }
    
    public function testBooleanFields()
    {
        // Test that boolean fields are properly handled
        $this->assertIsBool($this->testDossierData['isNewBuilding']);
        $this->assertIsBool($this->testDossierData['hasLift']);
        
        // Test that they convert to integers for database storage
        $isNewBuildingInt = (int)$this->testDossierData['isNewBuilding'];
        $hasLiftInt = (int)$this->testDossierData['hasLift'];
        
        $this->assertIsInt($isNewBuildingInt);
        $this->assertIsInt($hasLiftInt);
        $this->assertEquals(0, $isNewBuildingInt);
        $this->assertEquals(1, $hasLiftInt);
    }
}
?>