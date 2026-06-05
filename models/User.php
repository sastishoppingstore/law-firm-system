<?php
/**
 * User Model
 * Handles admin and client users
 */
class User extends BaseModel {
    protected $table = 'users';
    protected $fillable = ['name', 'email', 'phone', 'password', 'role', 'avatar', 'status', 'last_login'];
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        return $this->findOneBy('email', $email);
    }
    
    /**
     * Authenticate user
     */
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);
        if (!$user) {
            return false;
        }
        
        if (!Security::verifyPassword($password, $user['password'])) {
            return false;
        }
        
        if ($user['status'] !== 'active') {
            return false;
        }
        
        // Update last login
        $this->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);
        
        return $user;
    }
    
    /**
     * Create admin user
     */
    public function createAdmin($data) {
        $data['role'] = 'admin';
        $data['status'] = 'active';
        $data['password'] = Security::hashPassword($data['password']);
        return $this->create($data);
    }
    
    /**
     * Get admin users
     */
    public function getAdmins() {
        return $this->findBy('role', 'admin');
    }
    
    /**
     * Update password
     */
    public function updatePassword($id, $newPassword) {
        return $this->update($id, ['password' => Security::hashPassword($newPassword)]);
    }
}
?>
