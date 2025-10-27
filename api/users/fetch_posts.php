<?php
header('Content-Type: application/json');

use Config\Utility_Functions;
require_once '../../config/bootstrap_file.php';

$maindata = [];
$linktosolve = "https://";

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {

        $decodedToken = $api_status_code_class_call->ValidateAPITokenSentIN();
        $user_pub_key = $decodedToken->usertoken;

        $posts = $api_users_table_class_call::getAllPosts($user_pub_key);

        if ($posts && count($posts) > 0) {
            $maindata = $posts;
            $text = $api_response_class_call::$postFetchSuccess;
            $api_status_code_class_call->respondOK($maindata, $text);
        } else {
            $text = $api_response_class_call::$noPostsFound;
            $hint = ["No posts available at the moment."];
            $errorcode = $api_error_code_class_call::$internalUserWarning;
            $api_status_code_class_call->respondBadRequest([], $text, $hint, $linktosolve, $errorcode);
        }

    } else {
        $text = $api_response_class_call::$methodUsedNotAllowed;
        $hint = ["Use GET method only to fetch posts."];
        $errorcode = $api_error_code_class_call::$internalHackerWarning;
        $api_status_code_class_call->respondMethodNotAllowed([], $text, $hint, $linktosolve, $errorcode);
    }

} catch (Exception $e) {
    $api_status_code_class_call->respondBadRequest([], "An error occurred: " . $e->getMessage());
}
?>
