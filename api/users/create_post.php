<?php
header('Content-Type: application/json');

use Config\Utility_Functions;

require_once '../../config/bootstrap_file.php';

$maindata = [];
$linktosolve = "https://";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate JWT token
        $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();

        $user_pubkey = $decodedToken->usertoken;

        // Get POST JSON body
        $data = json_decode(file_get_contents("php://input"));
        if (!is_object($data)) {
            $text = $api_response_class_call::$invalidInfo;
            $hint = ["Expected valid JSON object in request body"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        // Extract fields
        $caption = $utility_class_call::inputData($data, 'caption');
        $image_url = $utility_class_call::inputData($data, 'image_url');

        // Validate required fields
        if ($utility_class_call::validate_input($caption) || $utility_class_call::validate_input($image_url)) {
            $text = $api_response_class_call::$invalidInfo;
            $hint = ["Ensure to send valid 'caption' and 'image_url'"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        // Verify user exists
        $user = $api_users_table_class_call::getUserByKey($user_pubkey);
        if (!$user) {
            $text = $api_response_class_call::$userNotFound;
            $hint = ["No user found for this token"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        // Insert post
        $post_id = $api_users_table_class_call::insertPost($user_pubkey, $caption, $image_url);

        if ($post_id) {
            $maindata = [
                "post_id" => $post_id,
                "caption" => $caption,
                "image_url" => $image_url
            ];
            $text = $api_response_class_call::$postCreated;
            $api_status_code_class_call->respondOK($maindata, $text);
        } else {
            $text = $api_response_class_call::$postCreationFailed;
            $hint = ["Database insert failed"];
            $errorcode = $api_error_code_class_call::$internalServerError;
            $api_status_code_class_call->respondInternalServerError($maindata, $text, $hint, $linktosolve, $errorcode);
        }

    } catch (Exception $e) {
        $text = "An error occurred: " . $e->getMessage();
        $hint = ["Check your request payload or JWT token"];
        $errorcode = $api_error_code_class_call::$internalServerError;
        $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
    }

} else {
    $text = $api_response_class_call::$methodUsedNotAllowed;
    $hint = ["Use POST method only"];
    $errorcode = $api_error_code_class_call::$internalHackerWarning;
    $api_status_code_class_call->respondMethodNotAllowed($maindata, $text, $hint, $linktosolve, $errorcode);
}
?>
