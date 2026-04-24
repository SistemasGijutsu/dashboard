<?php
/**
 * Modelo Agent
 * Gestiona la información de agentes
 */
class Agent extends Model {
    protected $table = 'agents';
    
    public function findByVicidialUser($vicidialUser) {
        $sql = "SELECT * FROM {$this->table} WHERE vicidial_user = ?";
        return $this->db->fetchOne($sql, [$vicidialUser]);
    }
    
    public function getAllActive() {
        $sql = "SELECT * FROM {$this->table} WHERE status != 'OFFLINE' ORDER BY name";
        return $this->db->fetchAll($sql);
    }
    
    public function updateStatus($vicidialUser, $status) {
        $sql = "UPDATE {$this->table} 
                SET status = ?, last_state_change = NOW(), updated_at = NOW() 
                WHERE vicidial_user = ?";
        return $this->db->update($sql, [$status, $vicidialUser]);
    }
    
    public function createOrUpdate($data) {
        $existing = $this->findByVicidialUser($data['vicidial_user']);
        
        if ($existing) {
            // Actualizar
            $sql = "UPDATE {$this->table} SET 
                    name = ?, 
                    campaign = ?, 
                    phone = ?,
                    status = ?, 
                    last_state_change = NOW(),
                    updated_at = NOW() 
                    WHERE vicidial_user = ?";
            
            return $this->db->update($sql, [
                $data['name'] ?? $existing['name'],
                $data['campaign'] ?? $existing['campaign'],
                $data['phone'] ?? $existing['phone'],
                $data['status'] ?? $existing['status'],
                $data['vicidial_user']
            ]);
        } else {
            // Crear
            return $this->insert([
                'vicidial_user' => $data['vicidial_user'],
                'name' => $data['name'] ?? '',
                'campaign' => $data['campaign'] ?? '',
                'phone' => $data['phone'] ?? '',
                'status' => $data['status'] ?? 'OFFLINE',
                'last_state_change' => date('Y-m-d H:i:s')
            ]);
        }
    }
    
    public function getDashboardSummary() {
        $sql = "SELECT * FROM dashboard_summary ORDER BY calls_today DESC";
        return $this->db->fetchAll($sql);
    }
    
    public function getByStatus($status) {
        $sql = "SELECT * FROM {$this->table} WHERE status = ? ORDER BY name";
        return $this->db->fetchAll($sql, [$status]);
    }
}
