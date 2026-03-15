<?php
/**
 * =====================================================
 * USER MODEL
 * 
 * Handles user-related database operations
 * =====================================================
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/helpers.php';

class User {
    private $db;
    private $table = 'users';

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Create a new user
     * 
     * @param array $data User data (fullName, email, password)
     * @return array Result with success status
     */
    public function create($data) {
        try {
            // Validate required fields
            if (empty($data['fullName']) || empty($data['email']) || empty($data['password'])) {
                return [
                    'success' => false,
                    'message' => 'All fields are required'
                ];
            }

            // Sanitize inputs
            $fullName = sanitizeInput($data['fullName']);
            $email = strtolower(sanitizeInput($data['email']));
            $password = $data['password'];

            // Validate email
            if (!isValidEmail($email)) {
                return [
                    'success' => false,
                    'message' => 'Invalid email address'
                ];
            }

            // Validate password
            if (!isValidPassword($password)) {
                return [
                    'success' => false,
                    'message' => 'Password must be at least 8 characters'
                ];
            }

            // Check if user already exists
            if ($this->userExists($email)) {
                return [
                    'success' => false,
                    'message' => 'Email already registered'
                ];
            }

            // Hash password
            $hashedPassword = hashPassword($password);

            // Prepare insert query
            $query = "INSERT INTO {$this->table} (full_name, email, password, created_at) 
                      VALUES (?, ?, ?, NOW())";

            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([$fullName, $email, $hashedPassword]);

            if ($result) {
                $userId = $this->db->lastInsertId();
                logAction('USER_CREATED', $userId, ['email' => $email]);
                
                return [
                    'success' => true,
                    'message' => 'User created successfully',
                    'userId' => $userId
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to create user'
            ];

        } catch (Exception $e) {
            logError('User creation error', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'An error occurred during registration'
            ];
        }
    }

    /**
     * Get user by email
     * 
     * @param string $email User email
     * @return array|false User data or false if not found
     */
    public function getByEmail($email) {
        try {
            $email = strtolower(sanitizeInput($email));
            
            $query = "SELECT * FROM {$this->table} WHERE email = ? LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$email]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            logError('Get user by email error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get user by ID
     * 
     * @param int $id User ID
     * @return array|false User data or false if not found
     */
    public function getById($id) {
        try {
            $id = (int) $id;
            
            $query = "SELECT id, full_name, email, status, created_at, updated_at 
                      FROM {$this->table} WHERE id = ? LIMIT 1";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            logError('Get user by ID error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Check if user exists
     * 
     * @param string $email User email
     * @return bool
     */
    public function userExists($email) {
        try {
            $email = strtolower(sanitizeInput($email));
            
            $query = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$email]);

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (Exception $e) {
            logError('User exists check error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Authenticate user
     * 
     * @param string $email User email
     * @param string $password User password
     * @return array Result with success status and user data
     */
    public function authenticate($email, $password) {
        try {
            $user = $this->getByEmail($email);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }

            if ($user['status'] !== 'active') {
                return [
                    'success' => false,
                    'message' => 'Account is not active'
                ];
            }

            if (!verifyPassword($password, $user['password'])) {
                logAction('LOGIN_FAILED', $user['id'], ['email' => $email]);
                return [
                    'success' => false,
                    'message' => 'Invalid email or password'
                ];
            }

            logAction('LOGIN_SUCCESS', $user['id'], ['email' => $email]);

            return [
                'success' => true,
                'message' => 'Authentication successful',
                'user' => [
                    'id' => $user['id'],
                    'fullName' => $user['full_name'],
                    'email' => $user['email']
                ]
            ];

        } catch (Exception $e) {
            logError('Authentication error', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'An error occurred during authentication'
            ];
        }
    }

    /**
     * Update user
     * 
     * @param int $id User ID
     * @param array $data Data to update
     * @return array Result with success status
     */
    public function update($id, $data) {
        try {
            $id = (int) $id;
            $allowedFields = ['full_name', 'email', 'status'];
            $updateData = [];

            foreach ($data as $key => $value) {
                if (in_array($key, $allowedFields)) {
                    $updateData[$key] = sanitizeInput($value);
                }
            }

            if (empty($updateData)) {
                return [
                    'success' => false,
                    'message' => 'No valid fields to update'
                ];
            }

            $setClause = [];
            $params = [];

            foreach ($updateData as $key => $value) {
                $setClause[] = "$key = ?";
                $params[] = $value;
            }

            $params[] = $id;

            $query = "UPDATE {$this->table} SET " . implode(', ', $setClause) . 
                     ", updated_at = NOW() WHERE id = ?";

            $stmt = $this->db->prepare($query);
            $result = $stmt->execute($params);

            if ($result) {
                logAction('USER_UPDATED', $id);
                return [
                    'success' => true,
                    'message' => 'User updated successfully'
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to update user'
            ];

        } catch (Exception $e) {
            logError('User update error', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'An error occurred during update'
            ];
        }
    }

    /**
     * Delete user
     * 
     * @param int $id User ID
     * @return array Result with success status
     */
    public function delete($id) {
        try {
            $id = (int) $id;

            $query = "DELETE FROM {$this->table} WHERE id = ?";
            $stmt = $this->db->prepare($query);
            $result = $stmt->execute([$id]);

            if ($result) {
                logAction('USER_DELETED', $id);
                return [
                    'success' => true,
                    'message' => 'User deleted successfully'
                ];
            }

            return [
                'success' => false,
                'message' => 'Failed to delete user'
            ];

        } catch (Exception $e) {
            logError('User delete error', ['error' => $e->getMessage()]);
            return [
                'success' => false,
                'message' => 'An error occurred during deletion'
            ];
        }
    }

    /**
     * Get all users
     * 
     * @param int $limit Results limit
     * @param int $offset Offset
     * @return array Users list
     */
    public function getAll($limit = 10, $offset = 0) {
        try {
            $limit = (int) $limit;
            $offset = (int) $offset;

            $query = "SELECT id, full_name, email, status, created_at 
                      FROM {$this->table} 
                      ORDER BY created_at DESC 
                      LIMIT ? OFFSET ?";

            $stmt = $this->db->prepare($query);
            $stmt->execute([$limit, $offset]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            logError('Get all users error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get total user count
     * 
     * @return int
     */
    public function getTotalCount() {
        try {
            $query = "SELECT COUNT(*) as count FROM {$this->table}";
            $stmt = $this->db->prepare($query);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'];
        } catch (Exception $e) {
            logError('Get total count error', ['error' => $e->getMessage()]);
            return 0;
        }
    }
}
?>
