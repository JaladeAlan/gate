<?php

namespace Config;

use Config\Constants;
/**
 * System Messages Class
 *
 * PHP version 5.4
 */
class API_User_Response
{

    /**
     * Welcome message
     *
     * @var string
     */
    // General errors
    public static $methodUsedNotAllowed="Method Used is not valid";
    public static $invalidDataSent="Please send correct data";
    public static $invalidUserDetail="Invalid username or password";
    public static $invalidUserCredential="Invalid username or email";
    public static $loginSuccessful="LogIn Successful";
    public static $logoutSuccessful="LogOut Successful";
    public static $unauthorized_token="Unauthorized user";
    public static $userExists="Username already exists";
    public static $userNotExist="User does not exist";
    public static $userIdExists="User ID Already exists";
    public static $emailExists="Email Already exists";
    public static $secretWordExists="Kindly use a different secret word";
    public static $registrationSuccessful="Registration has been succesfully completed";
    public static $removeSuccessful="User has been removed succesfully";
    public static $removeFailed ="User has not been removed";
    public static $profileUpdated = "Your profile has been updated successfully";
    public static $profilePhotoUpdateFailed = "Your profile was not updated";
    public static $profileUpdateFailed = "Your profile was not updated";
    public static $passwordResetFailed = "Your password reset failed";
    public static $registrationFailed="Registration failed";
    public static $detailsFetched= " User Data Fetched successfully";
    public static $restrictUser= " User has been restricted";
    public static $editUser= " User details has been edited successfully";
    public static $dataNotFound= "Data Not Found";
    public static $passwordIncorrect = "Incorrect Password";
    public static $secretWordIncorrect = "Incorrect secret word";
    public static $passwordOldIncorrect = "Incorrect Existing Password";
    public static $passwordResetSuccessful = "Your password has been changed successfully";
    public static $passwordUpdateSuccessful = "Your password has been updated successfully";
    public static $passwordUpdateFailed = "Your password was not updated";
    public static $invalidInfo = "Incorrect Information Sent";
    public static $weakPassword = "Password not strong enough. Please include Uppercase, Lowercase and Digits";
    public static $confirmPassword = "Passwords are not matched";
    public static $confirmPin = "Pins are not matched";
    public static $setPin = "Your pin has been set";
    public static $updatePin = "Pin has been successfully changed";
    public static $incorrectPin = "Pin is incorrect";
    public static $invalidEmail = "Invalid Email";
    public static $invalidSessionData = "Session details not complete";
    public static $invalidResetData = "Code Invalid";
    public static $resetCodeVerified = "Code is verified";
    public static $resetCodeEmailSent= "Password Reset sent to email successfully";
    public static $fetchNotification= "Notifications fetched successfully";
    public static $sentNotification= "Notification sent successfully";
    public static $sentNotificationFailed= "Failed to send notification";

    public static $welcomeMessage = "Welcome to " . Constants::APP_NAME;
   
    //  login fail  
    public  static $loginFailedError="one or both of the data provided is invalid";

    // forgot password
    public  static $forgotMailSent="Recovery Mail sent successfully, kindly check your mail";
    public  static $errorOccured="An Error occured, Please contact support";

    public  static $postCreated="Post created successfully";
    public  static $postCreationFailed="Post creation failed";
    public  static $postFetchSuccess="Posts fetched successfully";
    public  static $noPostsFound="No posts found";
    public  static $postDeleted="Post deleted successfully";
    public  static $postDeleteFailed="Post deletion failed";
    
    public  static $commentCreated="Comment created successfully";
    public  static $commentCreationFailed="Comment creation failed";
    public  static $commentFetchSuccess="Comments fetched successfully";    

    public  static $likeCreated="Post liked successfully";
    public  static $likeRemoved="Post unliked successfully";
    public  static $likeFetchSuccess="Likes fetched successfully";
    public  static $ALreadyliked="Post already liked";
    public  static $invalidAction="Invalid action specified";
    public  static $userNotFound="User not found";
    public  static $alreadyLiked="You have already liked this post";
    public  static $notLiked="You have not liked this post yet";
    public  static $postNotFound="Post not found";
    public  static $likeNotFound="No likes found for this post";            
    public  static $commentNotFound="Comments not found";
    public  static $alreadyCommented="You have already commented on this post";
    public  static $commentRemoved="Comment removed successfully";
    public  static $commentRemovalFailed="Failed to remove comment";
    public  static $commentUpdated="Comment updated successfully";
}   