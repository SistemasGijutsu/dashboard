<?php
/**
 * Modelo AgentRealtime
 * Gestiona el estado en tiempo real de agentes
 */
class AgentRealtime extends Model {
    protected $table = 'agent_realtime';
    
    public function findByAgent($agentUser) {
        $sql = "SELECT * FROM {$this->table} WHERE agent_user = ?";
        return $this->db->fetchOne($sql, [$agentUser]);
    }
    
    public function updateOrCreate($agentUser, $data) {
        $existing = $this->findByAgent($agentUser);
        
        if ($existing) {
            // Actualizar
            $fields = [];
            $params = [];
            
            foreach ($data as $key => $value) {
                $fields[] = "{$key} = ?";
                $params[] = $value;
            }
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . ", last_update = NOW() WHERE agent_user = ?";
            $params[] = $agentUser;
            
            return $this->db->update($sql, $params);
        } else {
            // Crear
            $data['agent_user'] = $agentUser;
            return $this->insert($data);
        }
    }
    
    public function incrementCalls($agentUser, $talkTime = 0, $waitTime = 0) {
        $sql = "UPDATE {$this->table} SET 
                calls_today = calls_today + 1,
                talk_time_today = talk_time_today + ?,
                wait_time_today = wait_time_today + ?,
                last_call_time = NOW(),
                last_update = NOW()
                WHERE agent_user = ?";
        
        return $this->db->update($sql, [$talkTime, $waitTime, $agentUser]);
    }
    
    public function updateLastCallFinish($agentUser) {
        $sql = "UPDATE {$this->table} SET 
                last_call_finish = NOW(),
                last_update = NOW()
                WHERE agent_user = ?";
        
        return $this->db->update($sql, [$agentUser]);
    }
    
    public function resetDailyStats() {
        $sql = "UPDATE {$this->table} SET 
                calls_today = 0,
                talk_time_today = 0,
                pause_time_today = 0,
                wait_time_today = 0";
        
        return $this->db->update($sql, []);
    }
    
    public function getAllActive() {
        $sql = "SELECT * FROM {$this->table} WHERE status != 'OFFLINE' ORDER BY calls_today DESC";
        return $this->db->fetchAll($sql);
    }
}
