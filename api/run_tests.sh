#!/bin/bash

echo "========================================"
echo "Running PriceHubble Form Clone Tests"
echo "========================================"
echo ""

echo "Testing Email Functionality..."
echo "----------------------------------------"
php ./vendor/bin/phpunit --configuration phpunit.xml --testsuite "API Tests" --filter "EmailTest"
echo ""

echo "Testing Dossier Data Handling..."
echo "----------------------------------------"
php ./vendor/bin/phpunit --configuration phpunit.xml --testsuite "API Tests" --filter "DossierTest"
echo ""

echo "Testing Database Integration..."
echo "----------------------------------------"
php ./vendor/bin/phpunit --configuration phpunit.xml --testsuite "API Tests" --filter "DatabaseTest"
echo ""

echo "Running All Tests..."
echo "----------------------------------------"
php ./vendor/bin/phpunit --configuration phpunit.xml --testsuite "API Tests"
echo ""

echo "========================================"
echo "Test execution completed"
echo "========================================"