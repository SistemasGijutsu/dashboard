<?php
/**
 * VicidialDatabase
 * Conexión DIRECTA a la base de datos de Vicidial
 * Para obtener estadísticas del día sin necesidad de sync
 */
class VicidialDatabase {
    private $conn;
    
    public function __construct() {
        try {
            $dsn = "mysql:host=" . VICIDIAL_DB_HOST . ";port=" . VICIDIAL_DB_PORT . ";dbname=" . VICIDIAL_DB_NAME . ";charset=utf8mb4";
            $this->conn = new PDO($dsn, VICIDIAL_DB_USER, VICIDIAL_DB_PASS);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("Error conectando a Vicidial DB: " . $e->getMessage());
            $this->conn = null;
        }
    }
    
    /**
     * Obtener estadísticas de agentes del día
     * Esto replica el reporte de "Agent Time Detail" de Vicidial
     */
    public function getAgentStatsToday($date = null) {
        if (!$this->conn) {
            return [];
        }
        
        if (!$date) {
            $date = date('Y-m-d');
        }
        
        $sql = "SELECT 
                    vl.user AS vicidial_user,
                    vl.full_name AS name,
                    vl.campaign_id AS campaign,
                    COUNT(DISTINCT vl.uniqueid) AS calls_today,
                    SUM(vl.length_in_sec) AS talk_time_today,
                    AVG(vl.length_in_sec) AS avg_talk_time,
                    MAX(vl.call_date) AS last_call_time,
                    vs.status AS current_status
                FROM vicidial_log vl
                LEFT JOIN vicidial_live_agents vs ON vl.user = vs.user
                WHERE DATE(vl.call_date) = :date
                AND vl.length_in_sec > 0
                GROUP BY vl.user, vl.full_name, vl.campaign_id, vs.status
                ORDER BY calls_today DESC";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute(['date' => $date]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo stats de Vicidial: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Obtener estado actual de agentes logueados
     */
    public function getLiveAgents() {
        if (!$this->conn) {
            return [];
        }
        
        $sql = "SELECT 
                    user AS vicidial_user,
                    full_name AS name,
                    campaign_id AS campaign,
                    status,
                    server_ip,
                    extension,
                    last_call_time,
                    calls_today,
                    pause_code
                FROM vicidial_live_agents
                WHERE last_update_time >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
                ORDER BY user";
        
        try {
            $stmt = $this->conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error obteniendo agentes live: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Combinar estadísticas del día con estado actual
     */
    public function getDashboardData($date = null) {
        $stats = $this->getAgentStatsToday($date);
        $live = $this->getLiveAgents();
        
        // Crear índice por usuario
        $liveIndex = [];
        foreach ($live as $agent) {
            $liveIndex[$agent['vicidial_user']] = $agent;
        }
        
        // Combinar datos
        $result = [];
        foreach ($stats as $stat) {
            $user = $stat['vicidial_user'];
            
            $result[] = [
                'vicidial_user' => $user,
                'name' => $stat['name'],
                'campaign' => $stat['campaign'],
                'status' => isset($liveIndex[$user]) ? $liveIndex[$user]['status'] : 'OFFLINE',
                'calls_today' => (int)$stat['calls_today'],
                'talk_time_today' => (int)$stat['talk_time_today'],
                'avg_talk_time' => round($stat['avg_talk_time'], 2),
                'last_call_finish' => $stat['last_call_time'],
                'seconds_since_last_call' => $stat['last_call_time'] 
                    ? (time() - strtotime($stat['last_call_time']))
                    : 0,
                'pause_time_today' => 0,
                'wait_time_today' => 0,
                'last_update' => date('Y-m-d H:i:s')
            ];
        }
        
        // Agregar agentes live que no tienen llamadas
        foreach ($live as $agent) {
            $found = false;
            foreach ($result as $r) {
                if ($r['vicidial_user'] === $agent['vicidial_user']) {
                    $found = true;
                    break;
                }
            }
            
            if (!$found) {
                $result[] = [
                    'vicidial_user' => $agent['vicidial_user'],
                    'name' => $agent['name'],
                    'campaign' => $agent['campaign'],
                    'status' => $agent['status'],
                    'calls_today' => (int)($agent['calls_today'] ?? 0),
                    'talk_time_today' => 0,
                    'avg_talk_time' => 0,
                    'last_call_finish' => null,
                    'seconds_since_last_call' => 0,
                    'pause_time_today' => 0,
                    'wait_time_today' => 0,
                    'last_update' => date('Y-m-d H:i:s')
                ];
            }
        }
        
        return $result;
    }
    
    public function __destruct() {
        $this->conn = null;
    }
}
