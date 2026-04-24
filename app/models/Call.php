<?php
/**
 * Modelo Call
 * Gestiona el histórico de llamadas
 */
class Call extends Model {
    protected $table = 'calls';
    
    public function getByAgent($agentUser, $date = null) {
        if ($date) {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE agent_user = ? AND DATE(start_time) = ? 
                    ORDER BY start_time DESC";
            return $this->db->fetchAll($sql, [$agentUser, $date]);
        } else {
            $sql = "SELECT * FROM {$this->table} 
                    WHERE agent_user = ? 
                    ORDER BY start_time DESC 
                    LIMIT 100";
            return $this->db->fetchAll($sql, [$agentUser]);
        }
    }
    
    public function getTodayCalls($agentUser) {
        $sql = "SELECT COUNT(*) as total, 
                       SUM(talk_time) as total_talk_time,
                       AVG(talk_time) as avg_talk_time,
                       SUM(wait_time) as total_wait_time
                FROM {$this->table} 
                WHERE agent_user = ? AND DATE(start_time) = CURDATE()";
        return $this->db->fetchOne($sql, [$agentUser]);
    }
    
    public function createCall($data) {
        // Verificar si ya existe por uniqueid
        if (isset($data['uniqueid'])) {
            $existing = $this->findByUniqueid($data['uniqueid']);
            if ($existing) {
                return false; // Ya existe
            }
        }
        
        return $this->insert([
            'uniqueid' => $data['uniqueid'] ?? uniqid('call_'),
            'agent_user' => $data['agent_user'],
            'lead_id' => $data['lead_id'] ?? null,
            'phone_number' => $data['phone_number'] ?? '',
            'status' => $data['status'] ?? 'ACTIVE',
            'campaign' => $data['campaign'] ?? '',
            'start_time' => $data['start_time'] ?? date('Y-m-d H:i:s'),
            'end_time' => $data['end_time'] ?? null,
            'duration' => $data['duration'] ?? 0,
            'talk_time' => $data['talk_time'] ?? 0,
            'wait_time' => $data['wait_time'] ?? 0,
            'call_type' => $data['call_type'] ?? 'OUTBOUND'
        ]);
    }
    
    public function updateCall($uniqueid, $data) {
        $sql = "UPDATE {$this->table} SET ";
        $fields = [];
        $params = [];
        
        foreach ($data as $key => $value) {
            $fields[] = "{$key} = ?";
            $params[] = $value;
        }
        
        $sql .= implode(', ', $fields) . " WHERE uniqueid = ?";
        $params[] = $uniqueid;
        
        return $this->db->update($sql, $params);
    }
    
    public function findByUniqueid($uniqueid) {
        $sql = "SELECT * FROM {$this->table} WHERE uniqueid = ?";
        return $this->db->fetchOne($sql, [$uniqueid]);
    }
    
    public function getLastCallByAgent($agentUser) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE agent_user = ? 
                ORDER BY start_time DESC 
                LIMIT 1";
        return $this->db->fetchOne($sql, [$agentUser]);
    }
    
    public function getTimeBetweenCalls($agentUser) {
        $sql = "SELECT 
                    TIMESTAMPDIFF(SECOND, end_time, 
                        (SELECT start_time FROM {$this->table} c2 
                         WHERE c2.agent_user = c1.agent_user 
                         AND c2.start_time > c1.end_time 
                         ORDER BY c2.start_time ASC LIMIT 1)
                    ) as seconds_between
                FROM {$this->table} c1
                WHERE agent_user = ? AND DATE(start_time) = CURDATE()
                HAVING seconds_between IS NOT NULL
                ORDER BY start_time DESC";
        
        return $this->db->fetchAll($sql, [$agentUser]);
    }
}
