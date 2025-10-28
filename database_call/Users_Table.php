<?php

namespace DatabaseCall;


use Config;
    use Config\Utility_Functions;
    use Config\Constants;
    use Config\DB_Connect;
/**
 * Post model
 *
 * PHP version 5.4
 */
class Users_Table extends Config\DB_Connect
{
    /**
     * Get all the posts as an associative array
     *
     * @return array
     */

    /*
    If a data is not needed send empty to it, bank name and namk code should be join as bankname^bankcode

     */
    // APi functions
    public static function insertUser($username, $password, $email, $firstname, $lastname, $profile_picture)
    {
        $connect = static::getDB();

        // Generate a unique public key for the user
        $user_pub_key = Utility_Functions::generateUniquePubKey("users", "pub_key");

        // Prepare the SQL statement with referral_code included
        $insertUser = $connect->prepare("
            INSERT INTO users 
            (username, password, email, first_name, last_name, pub_key, profile_picture)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $insertUser->bind_param("sssssss", $username, $password, $email, $firstname, $lastname, $user_pub_key, $profile_picture);

        if ($insertUser->execute()) {
            return $connect->insert_id;
        } else {
            return false;
        }
    }

        private static function generateUniqueReferralCode($connect, $length = 8)
        {
            do {
                $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                $code = '';
                for ($i = 0; $i < $length; $i++) {
                    $code .= $characters[random_int(0, strlen($characters) - 1)];
                }

                $stmt = $connect->prepare("SELECT id FROM users WHERE referral_code = ?");
                $stmt->bind_param("s", $code);
                $stmt->execute();
                $stmt->store_result();
            } while ($stmt->num_rows > 0);

            return $code;
        }

    public static function removeUser($email)
        {
            // Input type checks if it's from post request or just a normal function call
            $connect = static::getDB();

            // Prepare the SQL statement for removing a user
            $removeUser = $connect->prepare("DELETE FROM users WHERE email = ?");

            // Bind the username parameter
            $removeUser->bind_param("s", $email);

            // Execute the delete query
            if ($removeUser->execute()) {
                // Return true if the user was successfully removed
                return true;
            } else {
                // Handle the case where the delete query fails (e.g., return an error code or message)
                return false;
            }
        }
        
    public static function insertSender($email, $name, $phone, $pubkey)
        {
            // Input type checks if its from post request or just normal function call
            $connect = static::getDB();

            // Prepare the SQL statement for inserting a new user
            $insertSender = $connect->prepare("INSERT INTO senders (sender_email, sender_name, sender_phoneNo, user_pubkey) VALUES (?, ?, ?, ?)");

            // Bind parameters and values
            $insertSender->bind_param("ssss", $email, $name, $phone, $pubkey);

            // Execute the insert query
            if ($insertSender->execute()) {
                // Return the ID of the newly inserted user
                return $connect->insert_id;
            } else {
                // Handle the case where the insert query fails (e.g., return an error code or message)
                return false;
            }
        }

        public static function insertTransaction($user_pubkey, $amount, $details, $reference, $type)
        {
            // Input type checks if it's from a post request or just a normal function call
            $connect = static::getDB();

            // Prepare the SQL statement for inserting a new transaction
            $insertTransaction = $connect->prepare("INSERT INTO transactions 
                (user_pubkey, transaction_Status, transaction_amount, transaction_details, transaction_reference, transaction_type) 
                VALUES (?, ?, ?, ?, ?, ?)");

            // Set the initial status as 'pending'
            $transactionStatus = 'completed';

            // Bind parameters and values
            $insertTransaction->bind_param("ssssss", $user_pubkey, $transactionStatus, $amount, $details, $reference, $type);

            // Execute the insert query
            if ($insertTransaction->execute()) {
                // Return the ID of the newly inserted transaction
                return $connect->insert_id;
            } else {
                // Handle the case where the insert query fails (e.g., return an error code or message)
                return false;
            }
        }

        public static function getUserByUsername($username= "",$data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM users WHERE username = ?");
            $checkdata->bind_param("s", $username);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        } 
        
        public static function getSenderByKey($pubKey, $email, $phone)
        {
            $connect = static::getDB();
        
            $query = "SELECT id FROM senders     WHERE user_pubkey = ? AND (sender_email = ? OR sender_phoneNo = ?)";
            $stmt = $connect->prepare($query);
            $stmt->bind_param("sss", $pubKey, $email, $phone);
            $stmt->execute();
            $result = $stmt->get_result();
            
            return $result->num_rows > 0;
        }
   
        public static function getUserByPhone($phone= "",$data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM users WHERE phoneNo = ?");
            $checkdata->bind_param("s", $phone);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        }

    public static function checkIfIsAdmin($user_pubkey, $data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM admins WHERE pub_key = ?");
            $checkdata->bind_param("s", $user_pubkey);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        }
        
        public static function checkIfIsUser($pubKey)
        {
            // Input type checks if it's from a post request or just a normal function call
            $connect = static::getDB();
            $alldata = [];
        
            $checkdata = $connect->prepare("SELECT * FROM users WHERE pub_key = ?");
            $checkdata->bind_param("s", $pubKey);  // Bind the parameter and specify its type (s for string)
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
        
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
        
            return $alldata;
        }
     
    public static function getUserByEmail($email= "",$data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM users WHERE email = ?");
            $checkdata->bind_param("s", $email);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        }
    public static function getUserByKey($pubkey= "",$data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM users WHERE pub_key = ?");
            $checkdata->bind_param("s", $pubkey);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        }
    public static function getAdminUserByKey($pubkey= "",$data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM admins WHERE pub_key = ?");
            $checkdata->bind_param("s", $pubkey);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        }
  
    public static function getAdminUserByUsername($admin_id= "",$data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM admins WHERE admin_id = ?");
            $checkdata->bind_param("i", $admin_id);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        }
    public static function getAdminUserByEmail($email= "",$data="*")
        {
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];

            $data = is_string($data) ? $data : "*";
            $checkdata = $connect->prepare("SELECT $data FROM admins WHERE email = ?");
            $checkdata->bind_param("s", $email);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;

        }
   
        public static function getUserByIdOrEmail($user_id= ""){
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];
    
            $checkdata = $connect->prepare("SELECT  * FROM users WHERE id = ? || email=?");
            $checkdata->bind_param("ss", $user_id, $user_id);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;
    
        }
        public static function getAdminUserByIdorEmail($admin_id = ""){
            //input type checks if its from post request or just normal function call
            $connect = static::getDB();
            $alldata = [];
    
            $checkdata = $connect->prepare("SELECT  * FROM admins WHERE admin_id = ? || email=?");
            $checkdata->bind_param("ss", $admin_id, $admin_id);
            $checkdata->execute();
            $getresultemail = $checkdata->get_result();
            if ($getresultemail->num_rows > 0) {
                $getthedata = $getresultemail->fetch_assoc();
                $alldata = $getthedata;
            }
            return $alldata;
    
        }
 
    public static function editUserProfile($user_id, $fullname, $department, $gender)
        {
            // Input type checks if it's from a post request or just a normal function call
            $connect = static::getDB();
        
            //update the user's profile
            $updateProfile = $connect->prepare("UPDATE users SET fullname = ?, department = ?, gender = ? WHERE user_id = ?");
            $updateProfile->bind_param("sssi", $fullname, $department, $gender, $user_id);
        
            // Execute the SQL statement
            if ($updateProfile->execute()) {
                // The update was successful
                return true;
            } else {
                // The update failed
                return false;
            }
        }
      
        public static function updatePin($user_pubkey, $pin)
        {
            // Input type checks if it's from post request or just a normal function call
            $connect = static::getDB();
                    
        
            // Prepare the SQL statement for updating the user's pin
            $updatePin = $connect->prepare("UPDATE users SET transaction_Pin = ? WHERE pub_key = ?");
        
            // Bind parameters and values
            $updatePin->bind_param("ss", $pin, $user_pubkey);
        
            // Execute the update query
            if ($updatePin->execute()) {
                // Return true if the password was successfully updated
                return true;
            } else {
                // Handle the case where the update query fails (e.g., return an error code or message)
                return false;
            }
        }
    public static function updatePassword($user_pubkey, $hashPassword)
        {
            // Input type checks if it's from post request or just a normal function call
            $connect = static::getDB();
                    
        
            // Prepare the SQL statement for updating the user's password
            $updatePassword = $connect->prepare("UPDATE users SET user_password = ? WHERE pub_key = ?");
        
            // Bind parameters and values
            $updatePassword->bind_param("ss", $hashPassword, $user_pubkey);
        
            // Execute the update query
            if ($updatePassword->execute()) {
                // Return true if the password was successfully updated
                return true;
            } else {
                // Handle the case where the update query fails (e.g., return an error code or message)
                return false;
            }
        }
    public static function updateAdminPassword($user_pubkey, $hashPassword)
        {
            // Input type checks if it's from post request or just a normal function call
            $connect = static::getDB();
                    
        
            // Prepare the SQL statement for updating the user's password
            $updatePassword = $connect->prepare("UPDATE admins SET ad_password = ? WHERE pub_key = ?");
        
            // Bind parameters and values
            $updatePassword->bind_param("ss", $hashPassword, $user_pubkey);
        
            // Execute the update query
            if ($updatePassword->execute()) {
                // Return true if the password was successfully updated
                return true;
            } else {
                // Handle the case where the update query fails (e.g., return an error code or message)
                return false;
            }
        }
            
    public static function storeResetCode($code, $expiry, $email)
            {
                $connect = static::getDB();

                // Prepare the SQL statement for updating the user profile with a reset code
                $storeResetCode = $connect->prepare("UPDATE users SET passwordResetCode = ?, passwordResetCodeExpires = ? WHERE email = ?");

                // Bind parameters and values
                $storeResetCode->bind_param("sss", $code, $expiry, $email);

                // Execute the update query
                if ($storeResetCode->execute()) {
                    // Return true to indicate success
                    return true;
                } else {
                    // Handle the case where the update query fails (e.g., return false or an error code)
                    return false;
                }
            }
    public static function getStoredResetCode($email)
            {
                $connect = static::getDB();
            
                // Prepare the SQL statement for fetching the reset code and expiration time
                $getResetCode = $connect->prepare("SELECT passwordResetCode FROM users WHERE email = ?");
            
                // Bind the email parameter
                $getResetCode->bind_param("s", $email);
            
                // Execute the query
                $getResetCode->execute();
            
                // Get the result
                $result = $getResetCode->get_result();
            
                // Check if a row is found
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    // Return the stored reset code
                    return $row['reset_code'];
                } else {
                    // Return null or handle the case where the email is not found
                    return null;
                }
            }
     
    public static function storeAdminResetCode($code, $expiry, $email)
            {
                $connect = static::getDB();

                // Prepare the SQL statement for updating the user profile with a reset code
                $storeResetCode = $connect->prepare("UPDATE admins SET reset_code = ?, reset_code_expires_at = ? WHERE email = ?");

                // Bind parameters and values
                $storeResetCode->bind_param("sss", $code, $expiry, $email);

                // Execute the update query
                if ($storeResetCode->execute()) {
                    // Return true to indicate success
                    return true;
                } else {
                    // Handle the case where the update query fails (e.g., return false or an error code)
                    return false;
                }
            } 

    public static function getAdminStoredResetCode($email)
            {
                $connect = static::getDB();
            
                // Prepare the SQL statement for fetching the reset code and expiration time
                $getResetCode = $connect->prepare("SELECT reset_code FROM admins WHERE email = ?");
            
                // Bind the email parameter
                $getResetCode->bind_param("s", $email);
            
                // Execute the query
                $getResetCode->execute();
            
                // Get the result
                $result = $getResetCode->get_result();
            
                // Check if a row is found
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    // Return the stored reset code
                    return $row['reset_code'];
                } else {
                    // Return null or handle the case where the email is not found
                    return null;
                }
            }

            public static function storeOtp($receiver = "", $otp = "", $type = "", $expiryInMinutes = 5) 
            {
                $connect = static::getDB();
            
                $query = "
                    REPLACE INTO otps (receiver, otp, type, created_at, expires_at, is_used)
                    VALUES (?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? MINUTE), 0)
                ";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("sssi", $receiver, $otp, $type, $expiryInMinutes);
                $stmt->execute();
            }       

            public static function verifyOtp($receiver = "", $otp = "", $type = "", $data = "*") 
            {
                $connect = static::getDB();
                $alldata = [];
            
                $data = is_string($data) ? $data : "*";
            
                $stmt = $connect->prepare("
                    SELECT $data FROM otps 
                    WHERE receiver = ? AND otp = ? AND type = ? 
                    AND expires_at >= NOW() AND is_used = 0
                ");
                $stmt->bind_param("sss", $receiver, $otp, $type);
                $stmt->execute();
                $result = $stmt->get_result();
            
                if ($result->num_rows > 0) {
                    $alldata = $result->fetch_assoc();
            
                    // Mark OTP as used
                    $updateStmt = $connect->prepare("UPDATE otps SET is_used = 1 WHERE id = ?");
                    $updateStmt->bind_param("i", $alldata['id']);
                    $updateStmt->execute();
                }
            
                return $alldata;
            }
            
        public static function verifyEmailAndPhone($email = "", $phone = "", $data = "*") 
            {
                $connect = static::getDB();
                $alldata = [];

                $data = is_string($data) ? $data : "*";

                $stmt = $connect->prepare("
                    UPDATE users 
                    SET 
                        is_emailverified = 1, 
                        is_phonenumberverified = 1, 
                        emailVerifiedAt = NOW(), 
                        phoneNoVerifiedAt = NOW() 
                    WHERE email = ? AND phoneNo = ?
                ");
                $stmt->bind_param("ss", $email, $phone);
                $stmt->execute();

                // Fetch updated user data
                $stmt = $connect->prepare("SELECT $data FROM users WHERE email = ? AND phoneNo = ?");
                $stmt->bind_param("ss", $email, $phone);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $alldata = $result->fetch_assoc();
                }

                return $alldata;
            }

            public static function verifyEmailAndPhoneOtp($email = "", $email_otp = "", $phone = "", $phone_otp = "") 
            {
                $connect = static::getDB();
            
                $stmt = $connect->prepare("
                    SELECT id, receiver, type FROM otps 
                    WHERE 
                        ((receiver = ? AND otp = ? AND type = 'email') 
                        OR 
                        (receiver = ? AND otp = ? AND type = 'phone')) 
                    AND expires_at >= NOW() AND is_used = 0
                ");
                $stmt->bind_param("ssss", $email, $email_otp, $phone, $phone_otp);
                $stmt->execute();
                $result = $stmt->get_result();
            
                $verifiedTypes = [];
                $otpIds = [];
            
                while ($row = $result->fetch_assoc()) {
                    $verifiedTypes[] = $row['type'];
                    $otpIds[] = $row['id'];
                }
            
                // If both email and phone were found and valid
                if (in_array('email', $verifiedTypes) && in_array('phone', $verifiedTypes)) {
                    // Mark both as used
                    foreach ($otpIds as $id) {
                        $markUsed = $connect->prepare("UPDATE otps SET is_used = 1 WHERE id = ?");
                        $markUsed->bind_param("i", $id);
                        $markUsed->execute();
                    }
                    return true;
                }
            
                return false;
            }
    
            public static function insertPost($user_pub_key, $caption, $image_url)
            {
                $connect = static::getDB();

                $insertPost = $connect->prepare("
                    INSERT INTO posts (user_pub_key, caption, image_url)
                    VALUES (?, ?, ?)
                ");

                $insertPost->bind_param("sss", $user_pub_key, $caption, $image_url);

                if ($insertPost->execute()) {
                    return $connect->insert_id;
                } else {
                    return false;
                }
            }

          public static function getAllPosts($current_user_pub_key = null)
            {
                $connect = static::getDB();
                $alldata = [];

                $query = "
                    SELECT 
                        p.id AS post_id,
                        p.caption,
                        p.image_url,
                        p.created_at,
                        u.username,
                        u.first_Name,
                        u.last_Name,
                        u.pub_key AS user_pub_key,
                        (SELECT COUNT(*) FROM posts_likes pl WHERE pl.post_id = p.id) AS total_likes,
                        (SELECT COUNT(*) FROM posts_likes pl WHERE pl.post_id = p.id AND pl.user_pub_key = ?) AS liked_by_user
                    FROM posts p
                    INNER JOIN users u ON u.pub_key = p.user_pub_key
                    ORDER BY p.created_at DESC
                ";

                $stmt = $connect->prepare($query);
                $stmt->bind_param("s", $current_user_pub_key);
                $stmt->execute();
                $result = $stmt->get_result();

                while ($row = $result->fetch_assoc()) {
                    $row['liked_by_user'] = $row['liked_by_user'] > 0 ? true : false;
                    $alldata[] = $row;
                }

                return $alldata;
            }


            public static function removePost($post_id)
            {
                $connect = static::getDB();

                $stmt = $connect->prepare("DELETE FROM posts WHERE id = ?");
                $stmt->bind_param("i", $post_id);

                return $stmt->execute();
            }

            public static function removeCommentsByPost($post_id)
            {
                $connect = static::getDB();
                $stmt = $connect->prepare("DELETE FROM comments WHERE post_id = ?");
                $stmt->bind_param("i", $post_id);
                return $stmt->execute();
            }

            public static function removeLikesByPost($post_id)
            {
                $connect = static::getDB();
                $stmt = $connect->prepare("DELETE FROM post_likes WHERE post_id = ?");
                $stmt->bind_param("i", $post_id);
                return $stmt->execute();
            }

            public static function removeImagesByPost($post_id)
            {
                $connect = static::getDB();
                $stmt = $connect->prepare("DELETE FROM post_images WHERE post_id = ?");
                $stmt->bind_param("i", $post_id);
                return $stmt->execute();
            }

            public static function getPostById($post_id = 0, $data = "*")
            {
                $connect = static::getDB();
                $alldata = [];

                $data = is_string($data) ? $data : "*";

                $query = "SELECT $data FROM posts WHERE id = ?";
                $stmt = $connect->prepare($query);
                $stmt->bind_param("i", $post_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $alldata = $result->fetch_assoc();
                }

                return $alldata;
            }
        public static function insertComment($post_id, $user_pub_key, $comment_text)
    {
        $connect = static::getDB();

        $stmt = $connect->prepare("
            INSERT INTO comments (post_id, user_pub_key, comment_text)
            VALUES (?, ?, ?)
        ");
        $stmt->bind_param("iss", $post_id, $user_pub_key, $comment_text);

        if ($stmt->execute()) {
            return $connect->insert_id;
        }
        return false;
    }

    // Get all comments for a post with user info
    public static function getCommentsByPost($post_id)
    {
        $connect = static::getDB();
        $alldata = [];

        $query = "
            SELECT 
                c.id AS comment_id,
                c.comment_text,
                c.created_at,
                u.username,
                u.first_name,
                u.last_name,
                u.pub_key AS user_pub_key
            FROM comments c
            INNER JOIN users u ON u.pub_key = c.user_pub_key
            WHERE c.post_id = ?
            ORDER BY c.created_at ASC
        ";

        $stmt = $connect->prepare($query);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $alldata[] = $row;
        }

        return $alldata;
    }

    // Remove a comment by ID
    public static function removeComment($comment_id)
    {
        $connect = static::getDB();
        $stmt = $connect->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->bind_param("i", $comment_id);
        return $stmt->execute();
    }

    // Get a single comment by ID
    public static function getCommentById($comment_id)
    {
        $connect = static::getDB();
        $stmt = $connect->prepare("SELECT * FROM comments WHERE id = ?");
        $stmt->bind_param("i", $comment_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }

    public static function insertPostLike($post_id, $user_pub_key)
    {
        $connect = static::getDB();

        // Prevent duplicate likes
        $check = $connect->prepare("SELECT id FROM posts_likes WHERE post_id = ? AND user_pub_key = ?");
        $check->bind_param("is", $post_id, $user_pub_key);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            return false; // User already liked this post
        }

        $insert = $connect->prepare("INSERT INTO posts_likes (post_id, user_pub_key) VALUES (?, ?)");
        $insert->bind_param("is", $post_id, $user_pub_key);

        if ($insert->execute()) {
            return $connect->insert_id;
        } else {
            return false;
        }
    }

    public static function getLikesByPost($post_id)
    {
        $connect = static::getDB();
        $likes = [];

        $query = "
            SELECT 
                pl.id AS like_id,
                pl.user_pub_key,
                u.username,
                u.first_Name,
                u.last_Name,
                u.profile_pic
            FROM posts_likes pl
            INNER JOIN users u ON u.pub_key = pl.user_pub_key
            WHERE pl.post_id = ?
            ORDER BY pl.id DESC
        ";

        $stmt = $connect->prepare($query);
        $stmt->bind_param("i", $post_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $likes[] = $row;
        }

        return $likes;
    }

    public static function removePostLike($post_id, $user_pub_key)
    {
        $connect = static::getDB();

        $stmt = $connect->prepare("DELETE FROM posts_likes WHERE post_id = ? AND user_pub_key = ?");
        $stmt->bind_param("is", $post_id, $user_pub_key);

        return $stmt->execute();
    }

}    