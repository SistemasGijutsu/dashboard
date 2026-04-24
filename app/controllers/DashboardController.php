<?php
/**
 * DashboardController
 * Controlador principal del dashboard
 */
class DashboardController extends Controller {
    private $agentModel;
    private $callModel;
    private $realtimeModel;
    private $zoomCallModel;
    private $zoomUserModel;
    
    public function __construct() {
        parent::__construct();
        $this->agentModel = new Agent();
        $this->callModel = new Call();
        $this->realtimeModel = new AgentRealtime();
        $this->zoomCallModel = new ZoomCall();
        $this->zoomUserModel = new ZoomUser();
    }
    
    /**
     * Panel de administración
     */
    public function index() {
        $agents = $this->agentModel->getDashboardSummary();
        $this->view('dashboard/admin', ['agents' => $agents]);
    }
    
    /**
     * Pantalla TV (solo visualización)
     */
    public function tv() {
        $agents = $this->agentModel->getDashboardSummary();
        $this->view('dashboard/tv', ['agents' => $agents]);
    }
    
    /**
     * API - Obtener datos en JSON para refresh automático
     */
    public function api() {
        // NUEVA LÓGICA: Obtener datos DIRECTAMENTE de Vicidial
        try {
            $vicidialDB = new VicidialDatabase();
            $agents = $vicidialDB->getDashboardData();
            
            // Si no hay conexión a Vicidial, usar datos locales
            if (empty($agents)) {
                $agents = $this->agentModel->getDashboardSummary();
            }
        } catch (Exception $e) {
            // Fallback a datos locales
            $agents = $this->agentModel->getDashboardSummary();
        }
        
        // Calcular totales Vicidial
        $totals = [
            'total_agents' => count($agents),
            'total_calls' => 0,
            'total_talk_time' => 0,
            'avg_talk_time' => 0,
            'active_agents' => 0
        ];
        
        foreach ($agents as $agent) {
            $totals['total_calls'] += $agent['calls_today'] ?? 0;
            $totals['total_talk_time'] += $agent['talk_time_today'] ?? 0;
            
            if (in_array($agent['status'], ['READY', 'INCALL', 'QUEUE'])) {
                $totals['active_agents']++;
            }
        }
        
        if ($totals['total_calls'] > 0) {
            $totals['avg_talk_time'] = round($totals['total_talk_time'] / $totals['total_calls'], 2);
        }
        
        // Datos de Zoom
        $zoomAgents = $this->zoomCallModel->getActiveAgentsStats();
        $zoomTotals = [
            'total_users' => 0,
            'total_calls' => 0,
            'total_duration' => 0,
            'avg_duration' => 0,
            'total_participants' => 0
        ];
        
        foreach ($zoomAgents as $zAgent) {
            $zoomTotals['total_users']++;
            $zoomTotals['total_calls'] += $zAgent['total_calls'] ?? 0;
            $zoomTotals['total_duration'] += $zAgent['total_duration'] ?? 0;
            $zoomTotals['total_participants'] += $zAgent['total_participants'] ?? 0;
        }
        
        if ($zoomTotals['total_calls'] > 0) {
            $zoomTotals['avg_duration'] = round($zoomTotals['total_duration'] / $zoomTotals['total_calls'], 2);
        }
        
        $this->json([
            'success' => true,
            'vicidial' => [
                'agents' => $agents,
                'totals' => $totals
            ],
            'zoom' => [
                'agents' => $zoomAgents,
                'totals' => $zoomTotals
            ],
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Detalle de un agente
     */
    public function agent($vicidialUser) {
        $agent = $this->agentModel->findByVicidialUser($vicidialUser);
        
        if (!$agent) {
            $this->json(['error' => 'Agente no encontrado'], 404);
        }
        
        $calls = $this->callModel->getByAgent($vicidialUser, date('Y-m-d'));
        $stats = $this->callModel->getTodayCalls($vicidialUser);
        $timeBetween = $this->callModel->getTimeBetweenCalls($vicidialUser);
        
        // Calcular promedio de tiempo entre llamadas
        $avgTimeBetween = 0;
        if (!empty($timeBetween)) {
            $total = array_sum(array_column($timeBetween, 'seconds_between'));
            $avgTimeBetween = round($total / count($timeBetween), 2);
        }
        
        $this->json([
            'agent' => $agent,
            'calls' => $calls,
            'stats' => $stats,
            'avg_time_between_calls' => $avgTimeBetween,
            'time_between_details' => $timeBetween
        ]);
    }
    
    /**
     * Estado general del sistema
     */
    public function status() {
        $activeAgents = $this->realtimeModel->getAllActive();
        
        $statusCount = [
            'READY' => 0,
            'INCALL' => 0,
            'PAUSED' => 0,
            'QUEUE' => 0,
            'OTHER' => 0
        ];
        
        foreach ($activeAgents as $agent) {
            $status = $agent['status'] ?? 'OTHER';
            if (isset($statusCount[$status])) {
                $statusCount[$status]++;
            } else {
                $statusCount['OTHER']++;
            }
        }
        
        $this->json([
            'total_active' => count($activeAgents),
            'status_breakdown' => $statusCount,
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
    
    /**
     * Sincronizar datos de Vicidial
     */
    public function syncVicidial() {
        $startTime = microtime(true);
        
        try {
            $agent = new Agent();
            $call = new Call();
            $realtimeModel = new AgentRealtime();
            $syncLog = new SyncLog();
            
            // Llamar a la API NON-AGENT de Vicidial
            $url = VICIDIAL_NON_AGENT_URL . '?' . http_build_query([
                'source' => VICIDIAL_SOURCE,
                'user' => VICIDIAL_USER,
                'pass' => VICIDIAL_PASS,
                'function' => 'logged_in_agents'
            ]);
            
            $response = @file_get_contents($url);
            
            if (!$response) {
                throw new Exception('No se pudo conectar a Vicidial API');
            }
            
            if (strpos($response, 'ERROR') !== false) {
                throw new Exception('Error de API: ' . $response);
            }
            
            // Parsear respuesta
            $response = trim($response);
            $agentLines = preg_split('/\s+/', $response);
            $agentLines = array_filter($agentLines, function($line) {
                return !empty(trim($line));
            });
            
            $agentCount = 0;
            foreach ($agentLines as $agentData) {
                $fields = explode('|', trim($agentData));
                
                if (count($fields) < 8) {
                    continue;
                }
                
                $user = trim($fields[0]);
                $campaign = isset($fields[1]) ? trim($fields[1]) : '';
                $status = isset($fields[3]) ? trim($fields[3]) : 'UNKNOWN';
                $lead_id = isset($fields[4]) ? trim($fields[4]) : '';
                $uniqueid = isset($fields[5]) ? trim($fields[5]) : '';
                $callerid = isset($fields[6]) ? trim($fields[6]) : '';
                $firstname = isset($fields[7]) ? trim($fields[7]) : '';
                
                if (empty($user)) {
                    continue;
                }
                
                // Crear/actualizar agente
                $agent->createOrUpdate([
                    'vicidial_user' => $user,
                    'name' => $firstname,
                    'campaign' => $campaign,
                    'phone' => $callerid,
                    'status' => $status
                ]);
                
                // Actualizar estado en tiempo real
                $currentRealtime = $realtimeModel->findByAgent($user);
                
                $realtimeData = [
                    'status' => $status,
                    'campaign' => $campaign
                ];
                
                // Si está en llamada, registrar
                if ($status === 'INCALL' && !empty($uniqueid) && !empty($lead_id)) {
                    $existingCall = $call->findByUniqueid($uniqueid);
                    
                    if (!$existingCall) {
                        $call->createCall([
                            'uniqueid' => $uniqueid,
                            'agent_user' => $user,
                            'lead_id' => $lead_id,
                            'phone_number' => $callerid ?? '',
                            'status' => 'ACTIVE',
                            'campaign' => $campaign,
                            'start_time' => date('Y-m-d H:i:s'),
                            'call_type' => 'OUTBOUND'
                        ]);
                    }
                }
                
                // Si cambió de INCALL a otro estado, cerrar la llamada
                if ($currentRealtime && $currentRealtime['status'] === 'INCALL' && $status !== 'INCALL') {
                    $lastCall = $call->getLastCallByAgent($user);
                    
                    if ($lastCall && !$lastCall['end_time']) {
                        $callDuration = time() - strtotime($lastCall['start_time']);
                        
                        $call->updateCall($lastCall['uniqueid'], [
                            'end_time' => date('Y-m-d H:i:s'),
                            'duration' => $callDuration,
                            'talk_time' => $callDuration,
                            'status' => 'COMPLETED'
                        ]);
                        
                        $realtimeModel->incrementCalls($user, $callDuration, 0);
                        $realtimeModel->updateLastCallFinish($user);
                    }
                }
                
                $realtimeModel->updateOrCreate($user, $realtimeData);
                $agentCount++;
            }
            
            $executionTime = round(microtime(true) - $startTime, 3);
            
            $syncLog->create([
                'source' => 'vicidial_manual',
                'status' => 'success',
                'message' => "Sincronizados $agentCount agentes",
                'execution_time' => $executionTime
            ]);
            
            $this->json([
                'success' => true,
                'message' => "Sincronizados $agentCount agentes en {$executionTime}s",
                'agents_count' => $agentCount,
                'execution_time' => $executionTime
            ]);
            
        } catch (Exception $e) {
            $executionTime = round(microtime(true) - $startTime, 3);
            
            if (isset($syncLog)) {
                $syncLog->create([
                    'source' => 'vicidial_manual',
                    'status' => 'error',
                    'message' => $e->getMessage(),
                    'execution_time' => $executionTime
                ]);
            }
            
            $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Sincronizar datos de Zoom
     */
    public function syncZoom() {
        $startTime = microtime(true);
        
        try {
            $zoomAPI = new ZoomAPI();
            $zoomUser = new ZoomUser();
            $zoomCall = new ZoomCall();
            $syncLog = new SyncLog();
            
            $totalSynced = 0;
            
            // 1. Sincronizar usuarios
            $usersResponse = $zoomAPI->getUsers();
            
            if (isset($usersResponse['users'])) {
                foreach ($usersResponse['users'] as $user) {
                    $zoomUser->createOrUpdate([
                        'zoom_user_id' => $user['id'],
                        'email' => $user['email'] ?? '',
                        'first_name' => $user['first_name'] ?? '',
                        'last_name' => $user['last_name'] ?? '',
                        'status' => $user['status'] ?? 'active',
                        'type' => $user['type'] ?? 1
                    ]);
                    $totalSynced++;
                }
            }
            
            // 2. Sincronizar llamadas telefónicas (últimas 24 horas)
            $from = date('Y-m-d', strtotime('-1 day'));
            $to = date('Y-m-d');
            $callsResponse = $zoomAPI->getPhoneCallLogs($from, $to);
            
            $callCount = 0;
            if (isset($callsResponse['call_logs']) && is_array($callsResponse['call_logs'])) {
                foreach ($callsResponse['call_logs'] as $call) {
                    $zoomCall->createOrUpdate([
                        'agent_user' => $call['caller']['email'] ?? $call['caller']['name'] ?? 'Unknown',
                        'meeting_id' => $call['id'] ?? '',
                        'meeting_uuid' => $call['id'] ?? uniqid('zoom_call_'),
                        'topic' => $call['direction'] . ' - ' . ($call['callee']['phone_number'] ?? 'N/A'),
                        'start_time' => isset($call['date_time']) ? date('Y-m-d H:i:s', strtotime($call['date_time'])) : date('Y-m-d H:i:s'),
                        'end_time' => isset($call['date_time']) && isset($call['duration']) 
                            ? date('Y-m-d H:i:s', strtotime($call['date_time']) + $call['duration']) 
                            : date('Y-m-d H:i:s'),
                        'duration' => $call['duration'] ?? 0,
                        'participants' => 2
                    ]);
                    $callCount++;
                }
            }
            
            // 3. Sincronizar reuniones
            $metricsResponse = $zoomAPI->getMeetingMetrics();
            $meetingCount = 0;
            
            if (isset($metricsResponse['meetings']) && is_array($metricsResponse['meetings'])) {
                foreach ($metricsResponse['meetings'] as $meeting) {
                    $zoomCall->createOrUpdate([
                        'agent_user' => $meeting['host'] ?? 'Unknown',
                        'meeting_id' => $meeting['id'] ?? '',
                        'meeting_uuid' => $meeting['uuid'] ?? uniqid('zoom_meeting_'),
                        'topic' => $meeting['topic'] ?? 'Meeting',
                        'start_time' => isset($meeting['start_time']) ? date('Y-m-d H:i:s', strtotime($meeting['start_time'])) : date('Y-m-d H:i:s'),
                        'end_time' => isset($meeting['end_time']) ? date('Y-m-d H:i:s', strtotime($meeting['end_time'])) : date('Y-m-d H:i:s'),
                        'duration' => $meeting['duration'] ?? 0,
                        'participants' => $meeting['participants_count'] ?? 0
                    ]);
                    $meetingCount++;
                }
            }
            
            $executionTime = round(microtime(true) - $startTime, 3);
            
            $syncLog->create([
                'source' => 'zoom_manual',
                'status' => 'success',
                'message' => "Usuarios: $totalSynced, Llamadas: $callCount, Reuniones: $meetingCount",
                'execution_time' => $executionTime
            ]);
            
            $this->json([
                'success' => true,
                'message' => "Usuarios: $totalSynced, Llamadas: $callCount, Reuniones: $meetingCount ({$executionTime}s)",
                'users_count' => $totalSynced,
                'calls_count' => $callCount,
                'meetings_count' => $meetingCount,
                'execution_time' => $executionTime
            ]);
            
        } catch (Exception $e) {
            $executionTime = round(microtime(true) - $startTime, 3);
            
            if (isset($syncLog)) {
                $syncLog->create([
                    'source' => 'zoom_manual',
                    'status' => 'error',
                    'message' => $e->getMessage(),
                    'execution_time' => $executionTime
                ]);
            }
            
            $this->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
