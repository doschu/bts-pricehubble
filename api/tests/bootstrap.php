<?php
/**
 * Test bootstrap file
 */

// Set error reporting for testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include necessary files
require_once __DIR__ . '/../config.php';

// Mock the sendJson function for testing
if (!function_exists('sendJson')) {
    function sendJson($data, $statusCode = 200) {
        // For testing, we just return the data
        return $data;
    }
}

// Mock the getJsonInput function for testing
if (!function_exists('getJsonInput')) {
    function getJsonInput() {
        // For testing, we return null to avoid errors
        return null;
    }
}
?>