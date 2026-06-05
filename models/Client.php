<?php
/**
 * Client Model
 * Manages registered clients
 */
class Client extends BaseModel {
    protected $table = 'clients';
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'city', 'cnic',
        'password', 'status', 'notes', 'created_by'
    ];
    
    /**
     * Find client by email
     */
    public function findByEmail($email) {
        return $this->findOneBy('email', $email);
    }
    
    /**
     * Find client by phone
     */
    public function findByPhone($phone) {
        return $this->findOneBy('phone', $phone);
    }
    
    /**
     * Get client with appointment count
     */
    public function getWithStats($id) {
        $stmt = $this->db->prepare("
            SELECT c.*, COUNT(a.id) as total_appointments,
                   SUM(CASE WHEN a.status = 'pending' THEN 1 ELSE 0 END) as pending_appointments
            FROM {$this->table} c
            LEFT JOIN appointments a ON a.client_email = c.email OR a.client_phone = c.phone
            WHERE c.id = :id
            GROUP BY c.id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    
    /**
     * Get client stats
     */
    public function getStats() {
        $stats = [];
        
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        $stats['total'] = $stmt->fetchColumn();
        
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE status = 'active'");
        $stats['active'] = $stmt->fetchColumn();
        
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)");
        $stats['new_this_month'] = $stmt->fetchColumn();
        
        return $stats;
    }
    
    /**
     * Get recent clients
     */
    public function getRecent($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Search clients
     */
    public function search($query) {
        $stmt = $this->db->prepare("
            SELECT * FROM {$this->table} 
            WHERE name LIKE :query OR email LIKE :query OR phone LIKE :query OR cnic LIKE :query
            ORDER BY name ASC
        ");
        $stmt->execute([':query' => '%' . $query . '%']);
        return $stmt->fetchAll();
    }
    
    /**
     * Create client from appointment
     */
    public function createFromAppointment($appointment) {
        // Check if client already exists
        $existing = $this->findByPhone($appointment['client_phone']);
        if ($existing) {
            return $existing['id'];
        }
        
        $data = [
            'name' => $appointment['client_name'],
            'phone' => $appointment['client_phone'],
            'email' => $appointment['client_email'] ?? null,
            'status' => 'active',
            'notes' => 'Created from appointment booking'
        ];
        
        return $this->create($data);
    }
}
?>
