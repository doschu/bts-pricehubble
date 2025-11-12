<?php
/**
 * connection_test.php
 * Kleines Debug-Skript, das die DB-Konfiguration aus `config.php` lädt,
 * die DNS-Auflösung des DB-Hosts prüft und eine PDO-Verbindung versucht.
 * Auf dem Webserver ausführen (z.B. https://your-site.tld/api/connection_test.php)
 */

require_once __DIR__ . '/config.php';

header('Content-Type: text/plain; charset=utf-8');

echo "--- DB connection test ---\n";
echo "Using config.php values:\n";
echo "DB_HOST: " . DB_HOST . "\n";
echo "DB_NAME: " . DB_NAME . "\n";
echo "DB_USER: " . DB_USER . "\n";
echo "DB_CHARSET: " . DB_CHARSET . "\n\n";

// DNS / host resolution
$resolved = gethostbyname(DB_HOST);
if ($resolved === DB_HOST) {
  echo "Host resolution: FAILED (returned same as input, host may not resolve from this server)\n";
} else {
  echo "Host resolution: OK -> $resolved\n";
}

// Show server-identifying info
echo "\nServer hostname: " . gethostname() . "\n";
if (isset($_SERVER['SERVER_ADDR'])) echo "Server IP: " . $_SERVER['SERVER_ADDR'] . "\n";
if (isset($_SERVER['REMOTE_ADDR'])) echo "Remote client IP: " . $_SERVER['REMOTE_ADDR'] . "\n";

// Try PDO connection
echo "\nAttempting PDO connection...\n";
try {
  $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
  $pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
  echo "Connection successful.\n";
  // Show current MySQL user information
  $row = $pdo->query('SELECT USER() AS user')->fetch();
  echo "MySQL reported user: " . ($row['user'] ?? '') . "\n";
} catch (PDOException $e) {
  echo "PDOException: " . $e->getMessage() . "\n";
  echo "Error code: " . $e->getCode() . "\n";
  // Helpful hint when Access denied occurs
  if (strpos($e->getMessage(), 'Access denied') !== false) {
    echo "\nHint: 'Access denied' bedeutet meist, dass der DB‑User keine Verbindung von dieser Host/IP erlauben darf\n";
    echo "(z.B. User is 'dbu4096300'@'217.160.134.13' – dann muss dieser Host in den DB‑User‑Rechten erlaubt sein).\n";
  }
}

echo "\n--- End of test ---\n";

?>
