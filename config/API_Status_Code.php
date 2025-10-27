<?php

namespace Config;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Config\Utility_Functions;
use Config\API_Error_Code;
use Config\API_User_Response;
use DatabaseCall\System_Defaults;


/**
 * System Messages Class
 *
 * PHP version 5.4
 */
class API_Status_Code
{
    /* Status Code 201 – This is the status code that confirms that the request was successful and, as a result, a new resource was created. 
    // Typically, this is the status code that is sent after a POST/PUT request.
    // 100	Continue	[RFC7231, Section 6.2.1]
    // 101	Switching Protocols	[RFC7231, Section 6.2.2]
    // 102	Processing	[RFC2518]
    // 103	Early Hints	[RFC8297]
    // 104-199	Unassigned	
    // 200	OK	[RFC7231, Section 6.3.1]
    // 201	Created	[RFC7231, Section 6.3.2]
    // 202	Accepted	[RFC7231, Section 6.3.3]
    // 203	Non-Authoritative Information	[RFC7231, Section 6.3.4]
    // 204	No Content	[RFC7231, Section 6.3.5]
    // 205	Reset Content	[RFC7231, Section 6.3.6]
    // 206	Partial Content	[RFC7233, Section 4.1]
    // 207	Multi-Status	[RFC4918]
    // 208	Already Reported	[RFC5842]
    // 209-225	Unassigned	
    // 226	IM Used	[RFC3229]
    // 227-299	Unassigned	
    // 300	Multiple Choices	[RFC7231, Section 6.4.1]
    // 301	Moved Permanently	[RFC7231, Section 6.4.2]
    // 302	Found	[RFC7231, Section 6.4.3]
    // 303	See Other	[RFC7231, Section 6.4.4]
    // 304	Not Modified	[RFC7232, Section 4.1]
    // 305	Use Proxy	[RFC7231, Section 6.4.5]
    // 306	(Unused)	[RFC7231, Section 6.4.6]
    // 307	Temporary Redirect	[RFC7231, Section 6.4.7]
    // 308	Permanent Redirect	[RFC7538]
    // 309-399	Unassigned	
    // 400	Bad Request	[RFC7231, Section 6.5.1]
    // 401	Unauthorized	[RFC7235, Section 3.1]
    // 402	Payment Required	[RFC7231, Section 6.5.2]
    // 403	Forbidden	[RFC7231, Section 6.5.3]
    // 404	Not Found	[RFC7231, Section 6.5.4]
    // 405	Method Not Allowed	[RFC7231, Section 6.5.5]
    // 406	Not Acceptable	[RFC7231, Section 6.5.6]
    // 407	Proxy Authentication Required	[RFC7235, Section 3.2]
    // 408	Request Timeout	[RFC7231, Section 6.5.7]
    // 409	Conflict	[RFC7231, Section 6.5.8]
    // 410	Gone	[RFC7231, Section 6.5.9]
    // 411	Length Required	[RFC7231, Section 6.5.10]
    // 412	Precondition Failed	[RFC7232, Section 4.2][RFC8144, Section 3.2]
    // 413	Payload Too Large	[RFC7231, Section 6.5.11]
    // 414	URI Too Long	[RFC7231, Section 6.5.12]
    // 415	Unsupported Media Type	[RFC7231, Section 6.5.13][RFC7694, Section 3]
    // 416	Range Not Satisfiable	[RFC7233, Section 4.4]
    // 417	Expectation Failed	[RFC7231, Section 6.5.14]
    // 418-420	Unassigned	
    // 421	Misdirected Request	[RFC7540, Section 9.1.2]
    // 422	Unprocessable Entity	[RFC4918]
    // 423	Locked	[RFC4918]
    // 424	Failed Dependency	[RFC4918]
    // 425	Too Early	[RFC8470]
    // 426	Upgrade Required	[RFC7231, Section 6.5.15]
    // 427	Unassigned	
    // 428	Precondition Required	[RFC6585]
    // 429	Too Many Requests	[RFC6585]
    // 430	Unassigned	
    // 431	Request Header Fields Too Large	[RFC6585]
    // 432-450	Unassigned	
    // 451	Unavailable For Legal Reasons	[RFC7725]
    // 452-499	Unassigned	
    // 500	Internal Server Error	[RFC7231, Section 6.6.1]
    // 501	Not Implemented	[RFC7231, Section 6.6.2]
    // 502	Bad Gateway	[RFC7231, Section 6.6.3]
    // 503	Service Unavailable	[RFC7231, Section 6.6.4]
    // 504	Gateway Timeout	[RFC7231, Section 6.6.5]
    // 505	HTTP Version Not Supported	[RFC7231, Section 6.6.6]
    // 506	Variant Also Negotiates	[RFC2295]
    // 507	Insufficient Storage	[RFC4918]
    // 508	Loop Detected	[RFC5842]
    // 509	Unassigned	
    // 510	Not Extended	[RFC2774]
    // 511	Network Authentication Required	[RFC6585]
    // 512-599	Unassigned	
    */


    //  ALL RESPONSE CODE
// 405 Method Not Allowed
    function respondMethodNotAllowed($maindata, $text, $hint, $linktosolve, $errorcode)
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
        $endpoint = Utility_Functions::getCurrentFullURL();

        $errordata = [
            "code" => $errorcode,
            "text" => "Method used is not valid",
            "link" => "$linktosolve",
            "hint" => $hint
        ];

        $data = [
            "status" => false,
            "text" => $text,
            "data" => $maindata,
            "time" => date("d-m-y H:i:sA"),
            "method" => $method,
            "endpoint" => $endpoint,
            "error" => $errordata
        ];

        header("HTTP/1.1 405 Method Not Allowed");
        http_response_code(405);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    function respondBadRequest($maindata, $text, $hint, $linktosolve, $errorcode)
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
        $endpoint = Utility_Functions::getCurrentFullURL();

        $errordata = [
            "code" => $errorcode,
            "text" => "Data sent by user is not valid",
            "link" => "$linktosolve",
            "hint" => $hint
        ];

        $data = [
            "status" => false,
            "text" => $text,
            "data" => $maindata,
            "time" => date("d-m-y H:i:sA"),
            "method" => $method,
            "endpoint" => $endpoint,
            "error" => $errordata
        ];

        header("HTTP/1.1 400 Bad Request");
        http_response_code(400);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    function respondInternalServerError($maindata, $text, $hint, $linktosolve, $errorcode)
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
        $endpoint = Utility_Functions::getCurrentFullURL();

        $errordata = [
            "code" => $errorcode,
            "text" => "Server error occurred.",
            "link" => "$linktosolve",
            "hint" => $hint
        ];

        $data = [
            "status" => false,
            "text" => $text,
            "data" => $maindata,
            "time" => date("d-m-y H:i:sA"),
            "method" => $method,
            "endpoint" => $endpoint,
            "error" => $errordata
        ];

        header("HTTP/1.1 500 Internal Server Error");
        http_response_code(500);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    function respondUnauthorized($maindata, $text, $hint, $linktosolve, $errorcode)
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
        $endpoint = Utility_Functions::getCurrentFullURL();

        $errordata = [
            "code" => $errorcode,
            "text" => "User is not authorized",
            "link" => "$linktosolve",
            "hint" => $hint
        ];

        $data = [
            "status" => false,
            "text" => $text,
            "data" => $maindata,
            "time" => date("d-m-y H:i:sA"),
            "method" => $method,
            "endpoint" => $endpoint,
            "error" => $errordata
        ];

        header("HTTP/1.1 401 Unauthorized");
        http_response_code(401);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    function respondOK($maindata, $text)
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'UNKNOWN';
        $endpoint = Utility_Functions::getCurrentFullURL();

        $data = [
            "status" => true,
            "text" => $text,
            "data" => $maindata,
            "time" => date("d-m-y H:i:sA"),
            "method" => $method,
            "endpoint" => $endpoint,
            "error" => []
        ];

        header("HTTP/1.1 200 OK");
        http_response_code(200);
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }

    // -------------------------------------------------------------------------
    //  JWT CREATION
    // -------------------------------------------------------------------------
    function getTokenToSendAPI($userPubkey)
    {
        // Load environment variables safely
        $companyPrivateKey = $_ENV['JWT_PRIVATE_KEY'] ?? getenv('JWT_PRIVATE_KEY');
        $minutesToExpire   = $_ENV['JWT_TOKEN_EXPIRE_MIN'] ?? getenv('JWT_TOKEN_EXPIRE_MIN') ?? 60;
        $serverName        = $_ENV['JWT_SERVER_NAME'] ?? getenv('JWT_SERVER_NAME') ?? 'localhost';

        if (empty($companyPrivateKey) || !is_string($companyPrivateKey)) {
            throw new \Exception("JWT_PRIVATE_KEY is missing or invalid in .env file");
        }

        $issuedAt = new \DateTimeImmutable();
        $expire   = $issuedAt->modify("+$minutesToExpire minutes")->getTimestamp();

        $payload = [
            'iat'       => $issuedAt->getTimestamp(),
            'iss'       => $serverName,
            'nbf'       => $issuedAt->getTimestamp(),
            'exp'       => $expire,
            'usertoken' => $userPubkey,
        ];

        // Encode token
        return JWT::encode($payload, $companyPrivateKey, 'HS512');
    }

    // -------------------------------------------------------------------------
    //  JWT VALIDATION
    // -------------------------------------------------------------------------
function ValidateAPITokenSentIN() {
    $headers = getallheaders();
    $authorization = $headers['Authorization'] ?? ($_SERVER['HTTP_AUTHORIZATION'] ?? '');

    if (!preg_match('/Bearer\s(\S+)/', $authorization, $matches)) {
        self::respondUnauthorized([], "Unauthorized token", ["Invalid Authorization header format"], "https://", "ERR401");
    }

    $jwt = $matches[1];

    try {
        $decoded = \Firebase\JWT\JWT::decode($jwt, new \Firebase\JWT\Key(JWT_PRIVATE_KEY, 'HS512'));
        $now = new \DateTimeImmutable();

        if ($decoded->iss !== JWT_SERVER_NAME || $decoded->nbf > $now->getTimestamp() || $decoded->exp < $now->getTimestamp()) {
            self::respondUnauthorized([], "Unauthorized token", ["Token expired or invalid"], "https://", "ERR401");
        }

        return $decoded; // Now $decoded->usertoken will be accessible
    } catch (\Exception $e) {
        self::respondUnauthorized([], "Unauthorized token", ["Token decoding failed: " . $e->getMessage()], "https://", "ERR401");
    }
}


}