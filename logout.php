<?php
/**
 * Logout script to end the user's session.
 * 
 * This script is responsible for logging the user out by clearing their session data and destroying the session.
 */
session_start();

session_unset(); 
session_destroy(); 


header('Location: index.php');
exit;
?>
