<?php
/**
 * Logout Controller
 * Handles user logout and session destruction
 */

// Session already started in public/index.php

// Destroy session
session_destroy();

// Unset all session variables
$_SESSION = [];

// Redirect to login page with message
redirect('login');
