<?php 
session_start();
include("Connection.php");

  // Clear all session variables
  $_SESSION = array();

  // Destroy the session
  session_destroy();

  // Redirect to the login page or any other desired page
  header('Location: Index.php');
exit();

?>