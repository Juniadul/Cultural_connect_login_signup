<?php
/**
 * =====================================================
 * AUTHENTICATION CONTROLLER
 * 
 * Handles authentication requests (sign up, sign in)
 * =====================================================
 */

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/helpers.php';
require_once __DIR__ . '/User.php';

// Start secure session
startSecureSession();

// Handle CORS
handleCorsPreFlight();
setCorsHeaders();

// Get JSON input
$input = getJsonInput();

// Check if action is set
if (empty($input['action'])) {
    sendJsonResponse(false, 'No action specified');
}

$action = sanitizeInput($input['action']);
$userController = new User();

/**
 * Handle Sign Up
 */
if ($action === 'signup') {
    // Validate input
    if (empty($input['fullName']) || empty($input['email']) || empty($input['password'])) {
        sendJsonResponse(false, 'All fields are required');
    }

    // Check rate limiting
    if (!checkRateLimit('signup_' . $_SERVER['REMOTE_ADDR'], 5, 300)) {
        sendJsonResponse(false, 'Too many signup attempts. Please try again later.');
    }

    // Create user
    $result = $userController->create([
        'fullName' => $input['fullName'],
        'email' => $input['email'],
        'password' => $input['password']
    ]);

    if ($result['success']) {
        // Set session
        $_SESSION['user_id'] = $result['userId'];
        $_SESSION['csrf_token'] = generateCsrfToken();
        
        sendJsonResponse(true, $result['message']);
    }

    sendJsonResponse(false, $result['message']);
}

/**
 * Handle Sign In
 */
if ($action === 'signin') {
    // Validate input
    if (empty($input['email']) || empty($input['password'])) {
        sendJsonResponse(false, 'Email and password are required');
    }

    // Check rate limiting
    $identifier = 'signin_' . sanitizeInput($input['email']);
    if (!checkRateLimit($identifier, 5, 900)) { // 5 attempts in 15 minutes
        sendJsonResponse(false, 'Too many login attempts. Please try again later.');
    }

    // Authenticate user
    $result = $userController->authenticate(
        $input['email'],
        $input['password']
    );

    if ($result['success']) {
        // Set session
        $_SESSION['user_id'] = $result['user']['id'];
        $_SESSION['user_email'] = $result['user']['email'];
        $_SESSION['user_name'] = $result['user']['fullName'];
        $_SESSION['csrf_token'] = generateCsrfToken();
        $_SESSION['login_time'] = time();

        // Handle "Remember Me"
        if (!empty($input['rememberMe'])) {
            // Set cookie for 30 days
            $token = generateToken();
            $_SESSION['remember_token'] = $token;
            setcookie('auth_token', $token, time() + (30 * 24 * 60 * 60), '/', '', true, true);
        }

        sendJsonResponse(true, $result['message'], [
            'user' => $result['user']
        ]);
    }

    sendJsonResponse(false, $result['message']);
}

/**
 * Handle Sign Out
 */
if ($action === 'signout') {
    logAction('LOGOUT', $_SESSION['user_id'] ?? 'unknown');

    // Clear session
    session_destroy();

    // Clear remember token cookie
    setcookie('auth_token', '', time() - 3600, '/');

    sendJsonResponse(true, 'Signed out successfully');
}

/**
 * Handle Forgot Password
 */
if ($action === 'forgot-password') {
    if (empty($input['email'])) {
        sendJsonResponse(false, 'Email is required');
    }

    // Check rate limiting
    $identifier = 'forgot_password_' . sanitizeInput($input['email']);
    if (!checkRateLimit($identifier, 3, 3600)) { // 3 requests per hour
        sendJsonResponse(false, 'Too many password reset requests. Please try again later.');
    }

    $email = sanitizeInput($input['email']);
    $user = $userController->getByEmail($email);

    // Always return success for security reasons (don't reveal if email exists)
    if ($user) {
        // TODO: Send password reset email
        logAction('PASSWORD_RESET_REQUESTED', $user['id']);
    }

    sendJsonResponse(true, 'If an account exists with this email, you will receive a password reset link');
}

/**
 * Handle Get Current User
 */
if ($action === 'current-user') {
    if (!isLoggedIn()) {
        sendJsonResponse(false, 'Not authenticated', null);
    }

    $userId = getCurrentUserId();
    $user = $userController->getById($userId);

    if ($user) {
        sendJsonResponse(true, 'User retrieved successfully', $user);
    }

    sendJsonResponse(false, 'User not found');
}

/**
 * Handle Invalid Action
 */
sendJsonResponse(false, 'Invalid action');
?>
