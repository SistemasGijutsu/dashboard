<?php
/**
 * Modelo Metric
 * Gestiona las métricas agregadas
 */
class Metric extends Model {
    protected $table = 'agent_metrics';
    
    public function getByAgentAndDate($agentUser, $date) {
        $sql = "SELECT * FROM {$this->table} 
                WHERE agent_user = ? AND date = ? 
                ORDER BY hour";
        return $this->db->fetchAll($sql, [$agentUser, $date]);
    }
    
    public function updateHourlyMetric($agentUser, $date, $hour, $data) {
        // Verificar si existe
        $sql = "SELECT id FROM {$this->table} 
                WHERE agent_user = ? AND date = ? AND hour = ?";
        $existing = $this->db->fetchOne($sql, [$agentUser, $date, $hour]);
        
        if ($existing) {
            // Actualizar
            $fields = [];
            $params = [];
            
            foreach ($data as $key => $value) {
                $fields[] = "{$key} = ?";
                $params[] = $value;
            }
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $fields) . ", updated_at = NOW() 
                    WHERE agent_user = ? AND date = ? AND hour = ?";
            $params = array_merge($params, [$agentUser, $date, $hour]);
            
            return $this->db->update($sql, $params);
        } else {
            // Insertar
            $data['agent_user'] = $agentUser;
            $data['date'] = $date;
            $data['hour'] = $hour;
            
            return $this->insert($data);
        }
    }
    
    public function getTodayMetrics() {
        $sql = "SELECT 
                    agent_user,
                    SUM(total_calls) as total_calls,
                    SUM(total_talk_time) as total_talk_time,
                    SUM(total_wait_time) as total_wait_time,
                    SUM(total_pause_time) as total_pause_time,
                    AVG(avg_talk_time) as avg_talk_time
                FROM {$this->table}
                WHERE date = CURDATE()
                GROUP BY agent_user
                ORDER BY total_calls DESC";
        
        return $this->db->fetchAll($sql);
    }
}
