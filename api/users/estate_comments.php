<?php
header('Content-Type: application/json');

use Config\Utility_Functions;
require_once '../../config/bootstrap_file.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
    $user_pubkey = $decodedToken->usertoken;

    $user = $api_users_table_class_call::getUserByKey($user_pubkey);
    if (!$user) {
        $text = $api_response_class_call::$unauthorized_token;
        $errorcode = $api_error_code_class_call::$internalHackerWarning;
        $maindata = [];
        $hint = ["Please log in to post a comment."];
        $linktosolve = "https://";
        $api_status_code_class_call->respondUnauthorized($maindata, $text, $hint, $linktosolve, $errorcode);
    }

    $request_body = file_get_contents('php://input');
    $data = json_decode($request_body);

    $post_id = isset($data->post_id) ? $utility_class_call::escape($data->post_id) : "";
    $comment_text = isset($data->comment_text) ? trim($utility_class_call::escape($data->comment_text)) : "";

    if ($utility_class_call::validate_input($post_id) || $utility_class_call::validate_input($comment_text)) {
        $text = $api_response_class_call::$invalidInfo;
        $errorcode = $api_error_code_class_call::$internalUserWarning;
        $maindata = [];
        $hint = ["Missing or invalid post_id or comment_text."];
        $linktosolve = "https://";
        $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
    }

    $post = $api_users_table_class_call::getPostById($post_id);
    if (!$post) {
        $text = $api_response_class_call::$noPostsFound;
        $errorcode = $api_error_code_class_call::$internalUserWarning;
        $maindata = [];
        $hint = ["Check if the post_id is correct."];
        $linktosolve = "https://";
        $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
    }

    $comment_id = $api_users_table_class_call::insertComment($post_id, $user_pubkey, $comment_text);

    if ($comment_id) {
        $maindata = [
            "comment_id" => $comment_id,
            "post_id" => $post_id,
            "comment_text" => $comment_text,
        ];
        $text = $api_response_class_call::$commentCreated;
        $api_status_code_class_call->respondOK($maindata, $text);
    } else {
        $text = $api_response_class_call::$commentCreationFailed;
        $errorcode = $api_error_code_class_call::$internalServerError;
        $maindata = [];
        $hint = ["Unable to post comment, please try again later."];
        $linktosolve = "https://";
        $api_status_code_class_call->respondInternalServerError($maindata, $text, $hint, $linktosolve, $errorcode);
    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
    $user_pubkey = $decodedToken->usertoken;

    $post_id = $_GET['post_id'] ?? "";

    if ($utility_class_call::validate_input($post_id)) {
        $text = $api_response_class_call::$invalidInfo;
        $errorcode = $api_error_code_class_call::$internalUserWarning;
        $maindata = [];
        $hint = ["Missing or invalid post_id parameter."];
        $linktosolve = "https://";
        $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
    }

    $comments = $api_users_table_class_call::getCommentsByPost($post_id);

    if ($comments && count($comments) > 0) {
        $text = $api_response_class_call::$commentFetchSuccess;
        $api_status_code_class_call->respondOK($comments, $text);
    } else {
        $text = $api_response_class_call::$commentNotFound;
        $hint = ["No comments found for this post."];
        $errorcode = $api_error_code_class_call::$internalUserWarning;
        $api_status_code_class_call->respondBadRequest([], $text, $hint, "https://", $errorcode);
    }

} else {
    $text = $api_response_class_call::$methodUsedNotAllowed;
    $errorcode = $api_error_code_class_call::$internalHackerWarning;
    $maindata = [];
    $hint = ["Ensure to use POST to add comment or GET to fetch comments."];
    $linktosolve = "https://";
    $api_status_code_class_call->respondMethodNotAllowed($maindata, $text, $hint, $linktosolve, $errorcode);
}

?>
