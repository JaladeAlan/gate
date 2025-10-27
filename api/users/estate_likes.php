<?php
header('Content-Type: application/json');

use Config\Utility_Functions;
require_once '../../config/bootstrap_file.php';

$maindata = [];
$linktosolve = "https://";

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
        $user_pub_key = $decodedToken->usertoken;

        $request_body = file_get_contents('php://input');
        $data = json_decode($request_body);

        $post_id = $utility_class_call::inputData($data, 'post_id');
        $action = strtolower($utility_class_call::inputData($data, 'action')); // "like" or "unlike"

        if ($utility_class_call::validate_input($post_id) || $utility_class_call::validate_input($action)) {
            $text = $api_response_class_call::$invalidInfo;
            $hint = ["Missing post_id or action"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        $post = $api_users_table_class_call::getPostById($post_id);
        if (!$post) {
            $text = $api_response_class_call::$postNotFound;
            $hint = ["Invalid post_id"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        if ($action === "like") {
            $like_id = $api_users_table_class_call::insertPostLike($post_id, $user_pub_key);
            if ($like_id) {
                $maindata = [
                    "like_id" => $like_id,
                    "post_id" => $post_id,
                    "user_pub_key" => $user_pub_key
                ];
                $text = $api_response_class_call::$likeCreated;
                $api_status_code_class_call->respondOK($maindata, $text);
            } else {
                $text = $api_response_class_call::$ALreadyliked;
                $hint = ["User already liked this post"];
                $errorcode = $api_error_code_class_call::$internalUserWarning;
                $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
            }

        } elseif ($action === "unlike") {
            $removed = $api_users_table_class_call::removePostLike($post_id, $user_pub_key);
            if ($removed) {
                $maindata = [
                    "post_id" => $post_id,
                ];
                $text = $api_response_class_call::$likeRemoved;
                $api_status_code_class_call->respondOK($maindata, $text);
            } else {
               $text = $api_response_class_call::$notLiked;
                $hint = ["User hasn't liked this post"];
                $errorcode = $api_error_code_class_call::$internalUserWarning;
                $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
            }

        } else {
            $text = $api_response_class_call::$invalidAction;
            $hint = ["Action must be 'like' or 'unlike'"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

    } elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
        $user_pub_key = $decodedToken->usertoken;

        $post_id = $_GET['post_id'] ?? null;

        if ($utility_class_call::validate_input($post_id)) {
            $text = "Post ID missing";
            $hint = ["Pass post_id as query param"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

        $likes = $api_posts_likes_table_class_call::getLikesByPost($post_id);

        if ($likes && count($likes) > 0) {
            $maindata = $likes;
            $text = $api_response_class_call::$likeFetchSuccess;
            $api_status_code_class_call->respondOK($maindata, $text);
        } else {
            $text = $api_response_class_call::$likeNotFound;
            $hint = ["No likes for this post yet"];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode);
        }

    } else {
        $text = $api_response_class_call::$methodUsedNotAllowed;
        $hint = ["Use POST to like/unlike or GET to fetch likes"];
        $errorcode = $api_error_code_class_call::$internalHackerWarning;
        $api_status_code_class_call->respondMethodNotAllowed($maindata, $text, $hint, $linktosolve, $errorcode);
    }
} catch (Exception $e) {
    $api_status_code_class_call->respondBadRequest([], "An error occurred: " . $e->getMessage());
}
?>
