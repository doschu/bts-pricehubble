<?php
/**
 * Email functionality tests
 */

require_once __DIR__ . '/../config.php';

class EmailTest extends PHPUnit\Framework\TestCase
{
    private $testDossier;
    
    protected function setUp(): void
    {
        // Create a test dossier with all required fields
        $this->testDossier = [
            'address' => 'Test Address 123',
            'propertyType' => 'apartment',
            'dealType' => 'sale',
            'netLivingArea' => 100,
            'numberOfRooms' => 3,
            'askingPrice' => 500000,
            'title' => 'Test Property',
            'latitude' => 50.123456,
            'longitude' => 8.123456,
            'subtype' => 'ground_floor_apartment',
            'buildingYear' => 1990,
            'renovationYear' => 2010,
            'energyLabel' => 'B',
            'floorNumber' => 1,
            'numberOfFloors' => 3,
            'numberOfBathrooms' => 2,
            'balconyTerraceArea' => 15,
            'gardenArea' => 50,
            'garageSpaces' => 1,
            'outdoorParkingSpaces' => 1,
            'heatingType' => 'central_heating',
            'isNewBuilding' => false,
            'hasLift' => true,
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
    
    public function testEmailFunctionExists()
    {
        $this->assertTrue(function_exists('sendDossierEmail'));
    }
    
    public function testEmailFormatting()
    {
        // Test that the email formatting function exists
        $this->assertTrue(function_exists('formatDossierForEmail'));
        
        // Test that it returns a string
        $formattedEmail = formatDossierForEmail($this->testDossier);
        $this->assertIsString($formattedEmail);
        
        // Test that it contains expected content
        $this->assertStringContainsString($this->testDossier['address'], $formattedEmail);
        $this->assertStringContainsString($this->testDossier['title'], $formattedEmail);
        $this->assertStringContainsString('Test Property', $formattedEmail);
        $this->assertStringContainsString('100 m²', $formattedEmail);
        $this->assertStringContainsString('500.000 €', $formattedEmail);
    }
    
    public function testEmailHeaders()
    {
        // Test that email constants are defined
        $this->assertTrue(defined('EMAIL_TO'));
        $this->assertTrue(defined('EMAIL_FROM'));
        $this->assertTrue(defined('EMAIL_SUBJECT'));
        
        // Test that email constants have values
        $this->assertNotEmpty(EMAIL_TO);
        $this->assertNotEmpty(EMAIL_FROM);
        $this->assertNotEmpty(EMAIL_SUBJECT);
    }
    
    public function testSendEmailFunctionReturnsBoolean()
    {
        // Since we can't actually send emails in testing, we'll test that the function exists
        // and returns a boolean value (even if it's false due to no mail server)
        $result = sendDossierEmail($this->testDossier);
        $this->assertIsBool($result);
    }
}
?>