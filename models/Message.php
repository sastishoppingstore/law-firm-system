<?php
/**
 * Message Model
 * Handles contact form submissions
 */
class Message extends BaseModel {
    protected $table = 'messages';
    protected $fillable = [
        'name', 'email', 'phone', 'subject', 'message', 'status', 'admin_reply'
    ];
    
    /**
     * Get recent unread messages
     */
    public function getRecentUnread($limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE status = 'unread' ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get message stats
     */
    public function getStats() {
        $stats = [];
        
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        $stats['total'] = $stmt->fetchColumn();
        
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE status = 'unread'");
        $stats['unread'] = $stmt->fetchColumn();
        
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table} WHERE status = 'replied'");
        $stats['replied'] = $stmt->fetchColumn();
        
        return $stats;
    }
    
    /**
     * Mark as read
     */
    public function markAsRead($id) {
        return $this->update($id, ['status' => 'read']);
    }
    
    /**
     * Add reply
     */
    public function addReply($id, $reply) {
        return $this->update($id, ['admin_reply' => $reply, 'status' => 'replied']);
    }
    
    /**
     * Get filtered messages
     */
    public function getFiltered($status = null, $page = 1, $perPage = 10) {
        $where = '';
        $params = [];
        
        if ($status) {
            $where = 'WHERE status = :status';
            $params[':status'] = $status;
        }
        
        $offset = ($page - 1) * $perPage;
        
        $countStmt = $this->db->prepare("SELECT COUNT(*) FROM {$this->table} {$where}");
        $countStmt->execute($params);
        $total = $countStmt->fetchColumn();
        
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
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
}
?>
