<?php
header('Content-Type: application/json');

use Config\Utility_Functions;
require_once '../../config/bootstrap_file.php';

$maindata = [];
$linktosolve = "https://";

try {
    $request_method = $_SERVER['REQUEST_METHOD'];

    if ($request_method === 'POST' || $request_method === 'DELETE') {
        $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
        $user_pub_key = $decodedToken->usertoken;

        $data = json_decode(file_get_contents('php://input'));
        $post_id = $utility_class_call::inputData($data, 'post_id');

        if ($utility_class_call::validate_input($post_id)) {
            $text = $api_response_class_call::$invalidInfo;
            $hint = ["Missing post_id"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        $post = $api_users_table_class_call::getPostById($post_id);
        if (!$post) {
            $text = $api_response_class_call::$noPostsFound;
            $hint = ["Invalid post_id or post doesn't exist"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        if ($post['user_pub_key'] !== $user_pub_key) {
            $text = $api_response_class_call::$unauthorizedAccess;
            $hint = ["You can only delete your own post"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondUnauthorized($maindata, $text, $hint, $linktosolve, $errorcode);
        }

       // Delete associated data
        $api_users_table_class_call::removeCommentsByPost($post_id);
        $api_users_table_class_call::removeLikesByPost($post_id);
        $api_users_table_class_call::removeImagesByPost($post_id);

        // Delete main post
        $deleted = $api_users_table_class_call::removePost($post_id);

        if ($deleted) {
            $maindata = [
                "post_id" => $post_id,
                "deleted_items" => [
                    "comments" => "removed",
                    "likes" => "removed",
                    "images" => "removed"
                ]
            ];
            $text = $api_response_class_call::$postDeleted;
            $api_status_code_class_call->respondOK($maindata, $text);
        } else {
            $text = $api_response_class_call::$postDeleteFailed;
            $hint = ["Database or internal error while deleting post"];
            $errorcode = $api_error_code_class_call::$internalServerError;
            $api_status_code_class_call->respondInternalServerError($maindata, $text, $hint, $linktosolve, $errorcode);
        }
    } else {
        $text = $api_response_class_call::$methodUsedNotAllowed;
        $hint = ["Use POST or DELETE to remove a post"];
        $errorcode = $api_error_code_class_call::$internalHackerWarning;
        $api_status_code_class_call->respondMethodNotAllowed($maindata, $text, $hint, $linktosolve, $errorcode);
    }

} catch (Exception $e) {
    $text = "An error occurred: " . $e->getMessage();
    $errorcode = $api_error_code_class_call::$internalServerError;
    $api_status_code_class_call->respondInternalServerError([], $text, ["Unexpected error"], $linktosolve, $errorcode);
}
?>
