<?php
header('Content-Type: application/json');
use Config\Utility_Functions;

require_once '../../config/bootstrap_file.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
    $user_pubkey = $decodedToken->usertoken;

    $user = $api_users_table_class_call::getUserByKey($user_pubkey);

    // Unauthorized user
    if (!$user) {
        $text = $api_response_class_call::$unauthorized_token;
        $errorcode = $api_error_code_class_call::$internalHackerWarning;
        $maindata = [];
        $hint = ["Please log in to access."];
        $linktosolve = "https://";
        $api_status_code_class_call->respondUnauthorized($maindata, $text, $hint, $linktosolve, $errorcode);
    }

    // Get the request body
    $request_body = file_get_contents('php://input');
    $data = json_decode($request_body);

    // Extract comment_id from the request
    $comment_id = isset($data->comment_id) ? $utility_class_call::escape($data->comment_id) : "";

    // Validate input data
    if ($utility_class_call::validate_input($comment_id)) {
        $text = $api_response_class_call::$invalidInfo;
        $errorcode = $api_error_code_class_call::$internalUserWarning;
        $maindata = [];
        $hint = ["Pass a valid comment_id"];
        $linktosolve = "https://";
        $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
    }

    // Check if comment exists
    $comment = $api_users_table_class_call::getCommentById($comment_id);

    if (!$comment) {
        $text = $api_response_class_call::$commentNotFound; 
        $hint = ["Comment doesn't exist or already deleted"];
        $errorcode = $api_error_code_class_call::$internalUserWarning;
        $maindata = [];
        $linktosolve = "https://";
        $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
    }

    // Attempt deletion
    $deleted = $api_users_table_class_call::removeComment($comment_id);

    if ($deleted) {
        $maindata = ["comment_id" => $comment_id];
        $text =  $api_response_class_call::$commentRemoved;
        $api_status_code_class_call->respondOK($maindata, $text);
    } else {
        $text =  $api_response_class_call::$commentRemoveFailed;
        $errorcode = $api_error_code_class_call::$internalServerError;
        $maindata = [];
        $hint = ["Please try again later."];
        $linktosolve = "https://";
        $api_status_code_class_call->respondInternalServerError($maindata, $text, $hint, $linktosolve, $errorcode);
    }

} else {
    $text = $api_response_class_call::$methodUsedNotAllowed;
    $errorcode = $api_error_code_class_call::$internalHackerWarning;
    $maindata = [];
    $hint = ["Ensure to use the POST method for deleting comments."];
    $linktosolve = "https://";
    $api_status_code_class_call->respondMethodNotAllowed($maindata, $text, $hint, $linktosolve, $errorcode);
}
?>
