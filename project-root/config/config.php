<?php
// Function to load environment variables from a .env file
function loadEnv($path)
{
    if (!file_exists($path)) {
        return false;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        list($name, $value) = explode('=', $line, 2);
        $name = trim($name);
        $value = trim($value);

        if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }
    }
    return true;
}

// Define the path to the .env file (one level up from config directory)
$envPath = __DIR__ . '/../.env';

// Load the environment variables
if (!loadEnv($envPath)) {
    // If .env is missing, check if we are in a production environment where env vars might be set in the server config
    // For now, prompt the user if critical vars are missing
}

// Required configuration variables
$required_vars = ['DB_HOST', 'DB_USER', 'DB_NAME'];
$missing_vars = [];

foreach ($required_vars as $var) {
    if (getenv($var) === false && !isset($_SERVER[$var])) {
        $missing_vars[] = $var;
    }
}

if (!empty($missing_vars)) {
    // Subdued for InfinityFree since we are hardcoding DB configs
    // die("Error: Missing required configuration variables: " . implode(', ', $missing_vars) . ". Please check your configuration.");
}

// Accessor for configuration values with default fallbacks
function config($key, $default = null)
{
    $value = getenv($key);
    if ($value === false) {
        $value = $_SERVER[$key] ?? $default;
    }
    return $value;
}
?>