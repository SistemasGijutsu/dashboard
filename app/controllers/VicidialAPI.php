<?php
/**
 * VicidialAPI
 * Cliente para consumir la API de Vicidial
 */
class VicidialAPI {
    private $baseUrl;
    private $user;
    private $pass;
    private $source;
    
    public function __construct() {
        $this->baseUrl = VICIDIAL_URL;
        $this->user = VICIDIAL_USER;
        $this->pass = VICIDIAL_PASS;
        $this->source = VICIDIAL_SOURCE;
    }
    
    /**
     * Llamada genérica a la API
     */
    private function call($params) {
        $params['user'] = $this->user;
        $params['pass'] = $this->pass;
        $params['source'] = $this->source;
        
        $url = $this->baseUrl . '?' . http_build_query($params);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            return ['error' => $error, 'http_code' => $httpCode];
        }
        
        return [
            'response' => $response,
            'http_code' => $httpCode,
            'success' => strpos($response, 'SUCCESS') !== false
        ];
    }
    
    /**
     * Obtener versión de la API
     */
    public function version() {
        return $this->call(['function' => 'version']);
    }
    
    /**
     * Obtener estado de agentes
     * NOTA: Esta función no existe directamente en la API
     * Debes usar consultas SQL directas a la BD de Vicidial
     * o usar el webserver para obtener info
     */
    public function getAgentStatus($agentUser) {
        // Esta función requiere acceso directo a la BD de Vicidial
        // o usar funciones como st_get_agent_active_lead
        return $this->call([
            'function' => 'st_get_agent_active_lead',
            'agent_user' => $agentUser
        ]);
    }
    
    /**
     * Colgar llamada de un agente
     */
    public function hangup($agentUser) {
        return $this->call([
            'function' => 'external_hangup',
            'agent_user' => $agentUser,
            'value' => '1'
        ]);
    }
    
    /**
     * Pausar/Reanudar agente
     */
    public function pause($agentUser, $action = 'PAUSE') {
        return $this->call([
            'function' => 'external_pause',
            'agent_user' => $agentUser,
            'value' => $action
        ]);
    }
    
    /**
     * Establecer código de pausa
     */
    public function setPauseCode($agentUser, $code) {
        return $this->call([
            'function' => 'pause_code',
            'agent_user' => $agentUser,
            'value' => $code
        ]);
    }
    
    /**
     * Marcar número manualmente
     */
    public function dial($agentUser, $phoneNumber, $phoneCode = '1') {
        return $this->call([
            'function' => 'external_dial',
            'agent_user' => $agentUser,
            'value' => $phoneNumber,
            'phone_code' => $phoneCode,
            'search' => 'NO',
            'preview' => 'NO'
        ]);
    }
    
    /**
     * Test de conexión
     */
    public function testConnection() {
        $result = $this->version();
        
        if (isset($result['error'])) {
            return [
                'success' => false,
                'message' => 'Error de conexión: ' . $result['error']
            ];
        }
        
        if (strpos($result['response'], 'ERROR') !== false) {
            return [
                'success' => false,
                'message' => 'Error de autenticación',
                'response' => $result['response']
            ];
        }
        
        return [
            'success' => true,
            'message' => 'Conexión exitosa',
            'response' => $result['response']
        ];
    }
}
