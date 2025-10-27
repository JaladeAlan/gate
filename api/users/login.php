<?php
header('Content-Type: application/json');
require_once '../../config/bootstrap_file.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $text = $api_response_class_call::$methodUsedNotAllowed;
    $errorcode = $api_error_code_class_call::$internalHackerWarning;
    $hint = ["Ensure to use the method stated in the documentation."];
    $api_status_code_class_call->respondMethodNotAllowed([], $text, $hint, "https://", $errorcode);
    exit;
}

$request_body = file_get_contents('php://input');
$data = json_decode($request_body);

if (!$data) {
    $api_status_code_class_call->respondBadRequest([], "Invalid JSON payload");
}

$email = isset($data->email) ? $utility_class_call::escape($data->email) : "";
$password = isset($data->password) ? $utility_class_call::escape($data->password) : "";

// Validate input
if (!$utility_class_call::validateEmail($email) || $utility_class_call::validate_input($password)) {
    $text = $api_response_class_call::$invalidUserDetail;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["Ensure to send valid data to the API fields."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

// Check if user exists
$user = $api_users_table_class_call::getUserByIdOrEmail($email);
if (count($user) == 0) {
    $text = $api_response_class_call::$invalidUserDetail;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["User with email not found."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

// Verify password
if (!password_verify($password, $user["password"])) {
    $text = $api_response_class_call::$passwordIncorrect;
    $errorcode = $api_error_code_class_call::$internalUserWarning;
    $hint = ["Invalid password."];
    $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
}

// Generate JWT
$userPubkey = $user["pub_key"];
$token = $api_status_code_class_call->getTokenToSendAPI($userPubkey);

// Respond with token
$maindata = [
    "token" => $token,
];

$text = $api_response_class_call::$loginSuccessful;
$api_status_code_class_call->respondOK($maindata, $text);
