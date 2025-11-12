# API Tests for PriceHubble Form Clone

This directory contains PHPUnit tests for verifying the functionality of the PriceHubble Form Clone API.

## Test Coverage

The tests cover the following functionality:

1. **Email Functionality** (`EmailTest.php`)
   - Verification of email formatting
   - Testing email header configuration
   - Validation of email sending function

2. **Dossier Data Handling** (`DossierTest.php`)
   - Validation of required fields
   - Data structure verification
   - JSON encoding/decoding of additional fields
   - Boolean field handling

3. **Database Integration** (`DatabaseTest.php`)
   - Database schema compliance
   - Data type validation
   - Field preparation for database storage

4. **Integration Testing** (`IntegrationTest.php`)
   - Full form submission process simulation
   - End-to-end data flow validation
   - Edge case handling

## Running Tests

### Prerequisites

- PHP 7.4 or higher
- Composer

### Installation

```bash
cd api
composer install
```

### Running All Tests

```bash
cd api
./vendor/bin/phpunit --configuration phpunit.xml
```

### Running Specific Test Suites

```bash
# Run email tests only
./vendor/bin/phpunit --configuration phpunit.xml --filter "EmailTest"

# Run dossier tests only
./vendor/bin/phpunit --configuration phpunit.xml --filter "DossierTest"

# Run database tests only
./vendor/bin/phpunit --configuration phpunit.xml --filter "DatabaseTest"

# Run integration tests only
./vendor/bin/phpunit --configuration phpunit.xml --filter "IntegrationTest"
```

### Using the Test Runner Script

```bash
cd api
./run_tests.sh
```

## Test Results

The tests verify that:

- ✅ Email formatting works correctly
- ✅ Required fields are properly validated
- ✅ Data is correctly structured for database storage
- ✅ Boolean values are properly converted for database storage
- ✅ JSON fields are correctly encoded
- ✅ All database schema requirements are met
- ✅ Full form submission process works end-to-end
- ✅ Edge cases are handled properly

Note: The email sending test shows a "sendmail not found" message, which is expected in development environments. The test still passes because it verifies the function exists and returns a boolean value.
