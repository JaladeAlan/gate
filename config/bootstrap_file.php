<?php
/**
 * Global Bootstrap File
 * ---------------------
 * Loads environment variables, initializes autoloading,
 * and sets up all shared service class instances.
 */

$folderPath = realpath(dirname(__DIR__)); // Project root path

// Load Composer autoload
require_once $folderPath . "/vendor/autoload.php";

//  Load .env configuration
use Dotenv\Dotenv;

// Load .env safely (won’t crash if file missing)
$dotenv = Dotenv::createImmutable($folderPath);
$dotenv->safeLoad();

// Manual autoload (case-insensitive for Windows)
spl_autoload_register(function ($class) {
    $directory = realpath(dirname(__DIR__));
    $class = str_replace('\\', '/', $class);
    $parts = explode('/', $class);
    $parts[0] = strtolower($parts[0]);
    $class = implode('/', $parts);

    $possibleFilePaths = [
        "{$directory}/{$class}.php",
        "{$directory}/" . strtolower($class) . ".php",
        "{$directory}/" . ucfirst($class) . ".php",
    ];

    foreach ($possibleFilePaths as $file) {
        if (file_exists($file)) {
            include $file;
            return;
        }
    }
});

// Initialize shared service instances
$utility_class_call         = new Config\Utility_Functions;
$api_response_class_call    = new Config\API_User_Response;
$api_status_code_class_call = new Config\API_Status_Code;
$api_error_code_class_call  = new Config\API_Error_Code;
$api_users_table_class_call = new DatabaseCall\Users_Table;
$api_sns_email_class_call   = new Config\Mail_SMS_Responses;

//  Error and exception handlers
error_reporting(E_ALL);
set_error_handler([$utility_class_call, 'errorHandler']);
set_exception_handler([$utility_class_call, 'exceptionHandler']);

// Optional constants from .env for reuse
define('JWT_PRIVATE_KEY', $_ENV['JWT_PRIVATE_KEY']);
define('JWT_SERVER_NAME', $_ENV['JWT_SERVER_NAME'] ?? 'localhost');
define('JWT_TOKEN_EXPIRE_MIN', (int)($_ENV['JWT_TOKEN_EXPIRE_MIN'] ?? 120));



// MTHOD YOU ARE TO USE INCLUDE POST,GET,PATCH, and DELETE

// SAVERTECH CODE STRUCTURE
// Seprate class file for Mail/sms to send
// Sperate class file for payment functions
// Seprate class file for error/error code to display to user
// Seprate class file for constant data
// Seprate class file for conection to db
// Seprate class file for db calls
// Seprate class file for utility functions
// Single function to show error in UI


?>