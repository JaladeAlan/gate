<?php
header('Content-Type: application/json');

use Config\Utility_Functions;

require_once '../../config/bootstrap_file.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $text = $api_response_class_call::$methodUsedNotAllowed;
    $errorcode = $api_error_code_class_call::$internalHackerWarning;
    $hint = ["Ensure to use the POST method for registration."];
    $api_status_code_class_call->respondMethodNotAllowed([], $text, $hint, "https://", $errorcode);
}

$request_body = file_get_contents('php://input');
$data = json_decode($request_body);

if (!$data) {
    $text = $api_response_class_call::$invalidInfo;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["Invalid JSON format sent to the API."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

$email            = $utility_class_call::inputData($data, 'email');
$username         = $utility_class_call::inputData($data, 'username');
$password         = $utility_class_call::inputData($data, 'password');
$confirm_password = $utility_class_call::inputData($data, 'confirm_password');
$firstname        = $utility_class_call::inputData($data, 'firstname');
$lastname         = $utility_class_call::inputData($data, 'lastname');
$profile_picture  = $utility_class_call::inputData($data, 'profile_picture');

if (
    $utility_class_call::validate_input($email) ||
    $utility_class_call::validate_input($username) ||
    $utility_class_call::validate_input($password) ||
    $utility_class_call::validate_input($firstname) ||
    $utility_class_call::validate_input($lastname)
) {
    $text = $api_response_class_call::$invalidInfo;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["All fields are required. Ensure to send valid data to all API fields."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

if (!$utility_class_call::validateEmail($email)) {
    $text = $api_response_class_call::$invalidEmail;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["Pass in a valid email address."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

if (!$utility_class_call::validatePassword($password)) {
    $text = $api_response_class_call::$weakPassword;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["Password must be strong: minimum 8 characters, include uppercase, lowercase, number, and symbol."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

if ($password !== $confirm_password) {
    $text = $api_response_class_call::$confirmPassword;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["Password and confirm password fields must match."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

if ($api_users_table_class_call::getUserByUsername($username, $data)) {
    $text = $api_response_class_call::$userExists;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["A user with this username already exists."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

if ($api_users_table_class_call::getUserByEmail($email, $data)) {
    $text = $api_response_class_call::$emailExists;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["A user with this email already exists."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

$hashPassword = Utility_Functions::Password_encrypt($password);

$user_id = $api_users_table_class_call::insertUser(
    $username,
    $hashPassword,
    $email,
    $firstname,
    $lastname,
    $profile_picture
);

if ($user_id) {
    $text = $api_response_class_call::$registrationSuccessful;
    $api_status_code_class_call->respondOK([
        "user_id" => $user_id,
        "username" => $username,
        "email" => $email,
    ], $text);
} else {
    $text = $api_response_class_call::$registrationFailed;
    $errorcode = $api_error_code_class_call::$internalServerError;
    $hint = ["Registration failed. Please try again later."];
    $api_status_code_class_call->respondInternalServerError([], $text, $hint, "https://", $errorcode);
}

?>
