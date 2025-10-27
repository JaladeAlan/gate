<?php
header('Content-Type: application/json');

use Config\Utility_Functions;
require_once '../../config/bootstrap_file.php';

$request_method = $_SERVER['REQUEST_METHOD'];

try {
    if ($request_method === 'POST') {
        $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
        $user_pub_key = $decodedToken->usertoken;

        $data = json_decode(file_get_contents('php://input'));
        $post_id = $utility_class_call::inputData($data, 'post_id');
        $comment_text = trim($utility_class_call::inputData($data, 'comment_text'));

        if ($utility_class_call::validate_input($post_id) || $utility_class_call::validate_input($comment_text)) {
            $text = $api_response_class_call::$invalidInfo;
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest([], $text, ["Missing post_id or comment_text"], "https://", $errorcode);
        }

        $user = $api_users_table_class_call::getUserByKey($user_pub_key);
        $post = $api_users_table_class_call::getPostById($post_id);

        if (!$user || !$post) {
            $api_status_code_class_call->respondBadRequest([], "Invalid user or post", ["Check token or post_id"], "https://", $api_error_code_class_call::$internalUserWarning);
        }

        $comment_id = $api_users_table_class_call::insertComment($post_id, $user_pub_key, $comment_text);

        if ($comment_id) {
            $maindata = [
                "comment_id" => $comment_id,
                "post_id" => $post_id,
                "comment_text" => $comment_text
            ];
            $text = $api_response_class_call::$commentCreated;
            $api_status_code_class_call->respondOK($maindata, $text);
        } else {
            $text = $api_response_class_call::$commentCreationFailed;
            $errorcode = $api_error_code_class_call::$internalServerError;
            $api_status_code_class_call->respondInternalServerError([], $text, ["Try again later"], "https://", $errorcode);
        }

    } elseif ($request_method === 'GET') {
        $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
        $user_pub_key = $decodedToken->usertoken;

        $post_id = $_GET['post_id'] ?? null;

        if ($utility_class_call::validate_input($post_id)) {
            $api_status_code_class_call->respondBadRequest([], "Post ID missing", ["Pass a valid post_id"], "https://", $api_error_code_class_call::$internalUserWarning);
        }

        $comments = $api_users_table_class_call::getCommentsByPost($post_id);

        $api_status_code_class_call->respondOK($comments ?: [], $api_response_class_call::$commentFetchSuccess);

    } else {
        $text = $api_response_class_call::$methodUsedNotAllowed;
        $errorcode = $api_error_code_class_call::$internalHackerWarning;
        $api_status_code_class_call->respondMethodNotAllowed([], $text, ["Use POST or GET"], "https://", $errorcode);
    }

} catch (\Exception $e) {
    $api_status_code_class_call->respondBadRequest([], "An error occurred: " . $e->getMessage());
}
?>
