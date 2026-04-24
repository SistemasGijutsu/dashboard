<?php
/**
 * Modelo SyncLog
 * Registra logs de sincronización
 */
class SyncLog extends Model {
    protected $table = 'sync_logs';
    
    public function create($data) {
        return $this->log(
            $data['source'],
            $data['status'],
            $data['message'],
            $data['execution_time'] ?? 0
        );
    }
    
    public function log($source, $status, $message, $executionTime = 0) {
        return $this->insert([
            'source' => $source,
            'status' => $status,
            'message' => $message,
            'execution_time' => $executionTime
        ]);
    }
    
    public function getRecent($limit = 50) {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT ?";
        return $this->db->fetchAll($sql, [$limit]);
    }
    
    public function getBySource($source, $limit = 20) {
        $sql = "SELECT * FROM {$this->table} WHERE source = ? ORDER BY created_at DESC LIMIT ?";
        return $this->db->fetchAll($sql, [$source, $limit]);
    }
}
