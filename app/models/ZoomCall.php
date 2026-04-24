<?php

class ZoomCall extends Model {
    
    protected $table = 'zoom_calls';

    /**
     * Crear o actualizar una llamada de Zoom
     */
    public function createOrUpdate($data) {
        // Verificar si ya existe
        $existing = $this->db->query(
            "SELECT id FROM {$this->table} WHERE meeting_uuid = ?",
            [$data['meeting_uuid']]
        )->fetch();

        if ($existing) {
            // Actualizar
            return $this->db->query(
                "UPDATE {$this->table} SET 
                    agent_user = ?,
                    meeting_id = ?,
                    topic = ?,
                    start_time = ?,
                    end_time = ?,
                    duration = ?,
                    participants = ?
                WHERE meeting_uuid = ?",
                [
                    $data['agent_user'],
                    $data['meeting_id'],
                    $data['topic'],
                    $data['start_time'],
                    $data['end_time'],
                    $data['duration'],
                    $data['participants'],
                    $data['meeting_uuid']
                ]
            );
        } else {
            // Insertar
            return $this->db->query(
                "INSERT INTO {$this->table} 
                (agent_user, meeting_id, meeting_uuid, topic, start_time, end_time, duration, participants)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
                [
                    $data['agent_user'],
                    $data['meeting_id'],
                    $data['meeting_uuid'],
                    $data['topic'],
                    $data['start_time'],
                    $data['end_time'],
                    $data['duration'],
                    $data['participants']
                ]
            );
        }
    }

    /**
     * Obtener estadísticas de llamadas por agente
     */
    public function getStatsByAgent($agentUser, $date = null) {
        if (!$date) {
            $date = date('Y-m-d');
        }

        $sql = "SELECT 
                    COUNT(*) as total_calls,
                    SUM(duration) as total_duration,
                    AVG(duration) as avg_duration,
                    MAX(duration) as max_duration,
                    SUM(participants) as total_participants
                FROM {$this->table}
                WHERE agent_user = ?
                AND DATE(start_time) = ?";

        return $this->db->query($sql, [$agentUser, $date])->fetch();
    }

    /**
     * Obtener todas las llamadas de hoy
     */
    public function getTodayCalls() {
        $today = date('Y-m-d');
        
        $sql = "SELECT * FROM {$this->table}
                WHERE DATE(start_time) = ?
                ORDER BY start_time DESC";

        return $this->db->query($sql, [$today])->fetchAll();
    }

    /**
     * Obtener llamadas por agente hoy
     */
    public function getTodayCallsByAgent($agentUser) {
        $today = date('Y-m-d');
        
        $sql = "SELECT * FROM {$this->table}
                WHERE agent_user = ?
                AND DATE(start_time) = ?
                ORDER BY start_time DESC";

        return $this->db->query($sql, [$agentUser, $today])->fetchAll();
    }

    /**
     * Obtener agentes activos con estadísticas
     */
    public function getActiveAgentsStats() {
        $today = date('Y-m-d');
        
        $sql = "SELECT 
                    agent_user,
                    COUNT(*) as total_calls,
                    SUM(duration) as total_duration,
                    AVG(duration) as avg_duration,
                    MAX(start_time) as last_call_time,
                    SUM(participants) as total_participants
                FROM {$this->table}
                WHERE DATE(start_time) = ?
                GROUP BY agent_user
                ORDER BY total_calls DESC";

        return $this->db->query($sql, [$today])->fetchAll();
    }

    /**
     * Obtener última llamada de un agente
     */
    public function getLastCall($agentUser) {
        $sql = "SELECT * FROM {$this->table}
                WHERE agent_user = ?
                ORDER BY start_time DESC
                LIMIT 1";

        return $this->db->query($sql, [$agentUser])->fetch();
    }
}
