<?php

class ZoomAPI {
    private $accountId;
    private $clientId;
    private $clientSecret;
    private $apiUrl;
    private $oauthUrl;
    private $accessToken;

    public function __construct() {
        $this->accountId = ZOOM_ACCOUNT_ID;
        $this->clientId = ZOOM_CLIENT_ID;
        $this->clientSecret = ZOOM_CLIENT_SECRET;
        $this->apiUrl = ZOOM_API_URL;
        $this->oauthUrl = ZOOM_OAUTH_URL;
    }

    /**
     * Obtener Access Token usando Server-to-Server OAuth
     */
    private function getAccessToken() {
        $url = $this->oauthUrl . '?grant_type=account_credentials&account_id=' . $this->accountId;
        
        $credentials = base64_encode($this->clientId . ':' . $this->clientSecret);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . $credentials,
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        // Debug
        if (DEBUG_MODE) {
            error_log("Zoom OAuth Response - HTTP $httpCode: " . $response);
            if ($curlError) {
                error_log("Zoom cURL Error: " . $curlError);
            }
        }
        
        if ($httpCode === 200) {
            $data = json_decode($response, true);
            return $data['access_token'] ?? null;
        }
        
        // Log error details
        if ($httpCode !== 200) {
            error_log("Zoom OAuth failed - HTTP $httpCode: " . $response);
        }
        
        return null;
    }

    /**
     * Realizar llamada a la API de Zoom
     */
    private function apiCall($endpoint, $method = 'GET', $data = null) {
        if (!$this->accessToken) {
            $this->accessToken = $this->getAccessToken();
            if (!$this->accessToken) {
                return ['error' => 'No se pudo obtener access token'];
            }
        }
        
        $url = $this->apiUrl . $endpoint;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->accessToken,
            'Content-Type: application/json'
        ]);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($data) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            }
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            return json_decode($response, true);
        }
        
        return ['error' => 'HTTP ' . $httpCode, 'response' => $response];
    }

    /**
     * Obtener lista de usuarios
     */
    public function getUsers($pageSize = 300) {
        return $this->apiCall('/users?page_size=' . $pageSize);
    }

    /**
     * Obtener información de un usuario específico
     */
    public function getUser($userId) {
        return $this->apiCall('/users/' . $userId);
    }

    /**
     * Obtener métricas telefónicas de un usuario
     */
    public function getPhoneCallLogs($from, $to, $pageSize = 300) {
        $endpoint = '/phone/call_logs?from=' . $from . '&to=' . $to . '&page_size=' . $pageSize;
        return $this->apiCall($endpoint);
    }

    /**
     * Obtener reuniones de un usuario
     */
    public function getUserMeetings($userId, $type = 'live') {
        return $this->apiCall('/users/' . $userId . '/meetings?type=' . $type);
    }

    /**
     * Obtener detalles de una reunión
     */
    public function getMeeting($meetingId) {
        return $this->apiCall('/meetings/' . $meetingId);
    }

    /**
     * Obtener métricas de reuniones (últimas 24 horas)
     */
    public function getMeetingMetrics() {
        $from = date('Y-m-d', strtotime('-1 day'));
        $to = date('Y-m-d');
        return $this->apiCall('/metrics/meetings?from=' . $from . '&to=' . $to);
    }

    /**
     * Obtener participantes de una reunión
     */
    public function getMeetingParticipants($meetingId) {
        return $this->apiCall('/metrics/meetings/' . $meetingId . '/participants');
    }

    /**
     * Obtener reporte de llamadas telefónicas
     */
    public function getPhoneCallReport($from, $to) {
        $endpoint = '/phone/metrics/call_logs?from=' . $from . '&to=' . $to;
        return $this->apiCall($endpoint);
    }

    /**
     * Test de conexión
     */
    public function testConnection() {
        $result = $this->getUsers(1);
        return !isset($result['error']);
    }
}
