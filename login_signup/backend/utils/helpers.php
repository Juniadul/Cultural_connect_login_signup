<?php

/**
 * Set CORS headers
 */
function setCorsHeaders() {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    
    if (in_array($origin, ALLOWED_ORIGINS)) {
        header("Access-Control-Allow-Origin: $origin");
    }
    
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization");
    header("Access-Control-Max-Age: 3600");
}

/**
 * Set JSON content type header
 */
function setJsonHeader() {
    header('Content-Type: application/json');
}

/**
 * Send JSON response
 */
function sendJsonResponse($success, $message = '', $data = null) {
    setJsonHeader();
    
    $response = [
        'success' => $success,
        'message' => $message,
        'data' => $data,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    echo json_encode($response);
    exit();
}

/**
 * Handle CORS preflight requests
 */
function handleCorsPreFlight() {
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        setCorsHeaders();
        http_response_code(200);
        exit();
    }
}

/**
 * Get JSON input
 */
function getJsonInput() {
    $input = file_get_contents('php://input');
    return json_decode($input, true);
}

/**
 * Validate email format
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate password strength
 */
function isValidPassword($password) {
    $minLength = 8;
    
    if (strlen($password) < $minLength) {
        return false;
    }
    
    // At least 2 of: lowercase, uppercase, numbers, special characters
    $checks = 0;
    
    if (preg_match('/[a-z]/', $password)) $checks++;
    if (preg_match('/[A-Z]/', $password)) $checks++;
    if (preg_match('/\d/', $password)) $checks++;
    if (preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) $checks++;
    
    return $checks >= 2;
}

/**
 * Hash password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_ALGO, ['cost' => PASSWORD_COST]);
}

/**
 * Verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Sanitize input
 */
function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    
    return trim(htmlspecialchars($input ?? '', ENT_QUOTES, 'UTF-8'));
}

/**
 * Validate input length
 */
function isValidLength($string, $min = 1, $max = 255) {
    $length = strlen(trim($string ?? ''));
    return $length >= $min && $length <= $max;
}

/**
 * Generate CSRF token
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verifyCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Log error
 */
function logError($message, $context = []) {
    $logFile = __DIR__ . '/../../logs/error.log';
    
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? json_encode($context) : '';
    $logMessage = "[$timestamp] $message $contextStr" . PHP_EOL;
    
    error_log($logMessage, 3, $logFile);
}

/**
 * Log action
 */
function logAction($action, $userId, $details = []) {
    $logFile = __DIR__ . '/../../logs/activity.log';
    
    // Create logs directory if it doesn't exist
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $detailsStr = !empty($details) ? json_encode($details) : '';
    $logMessage = "[$timestamp] [USER:$userId] $action $detailsStr" . PHP_EOL;
    
    error_log($logMessage, 3, $logFile);
}

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user ID
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Redirect to login
 */
function redirectToLogin() {
    header('Location: login.html');
    exit();
}

/**
 * Start session with security settings
 */
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start([
            'name' => SESSION_NAME,
            'cookie_lifetime' => SESSION_TIMEOUT,
            'cookie_secure' => true,  // HTTPS only in production
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax'
        ]);
    }
}

/**
 * Check if request is AJAX
 */
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Rate limiting check
 */
function checkRateLimit($identifier, $maxAttempts = 5, $windowSeconds = 300) {
    $key = "rate_limit_$identifier";
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = [
            'attempts' => 0,
            'first_attempt' => time()
        ];
    }
    
    $elapsed = time() - $_SESSION[$key]['first_attempt'];
    
    if ($elapsed > $windowSeconds) {
        $_SESSION[$key] = [
            'attempts' => 1,
            'first_attempt' => time()
        ];
        return true;
    }
    
    $_SESSION[$key]['attempts']++;
    
    return $_SESSION[$key]['attempts'] <= $maxAttempts;
}

/**
 * Get remaining rate limit attempts
 */
function getRateLimitRemaining($identifier, $maxAttempts = 5) {
    $key = "rate_limit_$identifier";
    $attempts = $_SESSION[$key]['attempts'] ?? 0;
    return max(0, $maxAttempts - $attempts);
}

/**
 * Generate random token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Format date
 */
function formatDate($date, $format = 'Y-m-d H:i:s') {
    return date($format, strtotime($date));
}

/**
 * Get time ago
 */
function getTimeAgo($datetime) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    
    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    
    return 'just now';
}
?>
