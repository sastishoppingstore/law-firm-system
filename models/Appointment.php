<?php
/**
 * Appointment Model
 * Handles client appointment bookings
 */
class Appointment extends BaseModel {
    protected $table = 'appointments';
    protected $fillable = [
        'client_name', 'client_phone', 'client_email', 
        'case_type', 'preferred_date', 'preferred_time', 
        'notes', 'status', 'admin_notes', 'assigned_to'
    ];
    
    /**
     * Get appointments with pagination and filters
     */
    public function getFiltered($filters = [], $page = 1, $perPage = 10) {
        $where = [];
        $params = [];
        
        if (!empty($filters['status'])) {
            $where[] = 'status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['case_type'])) {
            $where[] = 'case_type = :case_type';
            $params[':case_type'] = $filters['case_type'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(client_name LIKE :search OR client_phone LIKE :search OR client_email LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'preferred_date >= :date_from';
            $params[':date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'preferred_date <= :date_to';
            $params[':date_to'] = $filters['date_to'];
        }
        
        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';
        
        // Get total
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} {$whereClause}");
        $countStmt->execute($params);
        $total = $countStmt->fetchColumn();
        
        // Get data
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT a.*, c.name_en as case_type_name, c.name_ur as case_type_name_ur, c.color as case_color 
                FROM {$this->table} a 
                LEFT JOIN case_categories c ON a.case_type = c.id 
                {$whereClause} 
                ORDER BY a.preferred_date DESC, a.preferred_time DESC 
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return [
            'data' => $stmt->fetchAll(),
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage)
        ];
    }
    
    /**
     * Get recent appointments
     */
    public function getRecent($limit = 5) {
        $stmt = $this->db->prepare("SELECT a.*, c.name_en as case_type_name, c.color as case_color 
                FROM {$this->table} a 
                LEFT JOIN case_categories c ON a.case_type = c.id 
                ORDER BY a.created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get appointment statistics
     */
    public function getStats() {
        $stats = [];
        
        // Total
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        $stats['total'] = $stmt->fetchColumn();
        
        // By status
        $stmt = $this->db->query("SELECT status, COUNT(*) as count FROM {$this->table} GROUP BY status");
        $statuses = $stmt->fetchAll();
        foreach ($statuses as $s) {
            $stats[$s['status']] = $s['count'];
        }
        
        // Today's appointments
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE preferred_date = :today");
        $stmt->execute([':today' => $today]);
        $stats['today'] = $stmt->fetchColumn();
        
        // This week's appointments
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $weekEnd = date('Y-m-d', strtotime('sunday this week'));
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} WHERE preferred_date BETWEEN :start AND :end");
        $stmt->execute([':start' => $weekStart, ':end' => $weekEnd]);
        $stats['this_week'] = $stmt->fetchColumn();
        
        return $stats;
    }
    
    /**
     * Update status
     */
    public function updateStatus($id, $status) {
        return $this->update($id, ['status' => $status]);
    }
    
    /**
     * Get appointments by date
     */
    public function getByDate($date) {
        $stmt = $this->db->prepare("SELECT a.*, c.name_en as case_type_name FROM {$this->table} a 
                LEFT JOIN case_categories c ON a.case_type = c.id 
                WHERE preferred_date = :date ORDER BY preferred_time");
        $stmt->execute([':date' => $date]);
        return $stmt->fetchAll();
    }
}
?>
