<?php
require_once 'config.php';

// Create a simple test dossier
$testDossier = [
    'address' => 'Test Address 123',
    'propertyType' => 'apartment',
    'dealType' => 'sale',
    'netLivingArea' => 100,
    'numberOfRooms' => 3,
    'askingPrice' => 500000
];

echo 'Testing email sending...
';
$result = sendDossierEmail($testDossier);
echo 'Email sent: ' . ($result ? 'SUCCESS' : 'FAILED') . '
';
echo 'To: ' . EMAIL_TO . '
';
echo 'From: ' . EMAIL_FROM . '
';
echo 'Subject: ' . EMAIL_SUBJECT . '
';

