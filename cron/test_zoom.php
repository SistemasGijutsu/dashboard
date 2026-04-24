<?php
/**
 * Test de conexión de Zoom API
 */

require_once __DIR__ . '/../config/config.php';

echo "\n";
echo "==========================================\n";
echo "TEST DE CONEXIÓN ZOOM API\n";
echo "==========================================\n\n";

try {
    $zoomAPI = new ZoomAPI();
    
    echo "1. Probando obtención de Access Token...\n";
    echo "   Account ID: " . ZOOM_ACCOUNT_ID . "\n";
    echo "   Client ID: " . ZOOM_CLIENT_ID . "\n";
    echo "   Client Secret: " . substr(ZOOM_CLIENT_SECRET, 0, 10) . "..." . "\n\n";
    
    // Test manual del OAuth
    echo "2. Probando OAuth manualmente...\n";
    $oauthUrl = ZOOM_OAUTH_URL . '?grant_type=account_credentials&account_id=' . ZOOM_ACCOUNT_ID;
    $credentials = base64_encode(ZOOM_CLIENT_ID . ':' . ZOOM_CLIENT_SECRET);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $oauthUrl);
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
    
    echo "   HTTP Code: $httpCode\n";
    echo "   Response: $response\n";
    if ($curlError) {
        echo "   cURL Error: $curlError\n";
    }
    echo "\n";
    
    if ($httpCode !== 200) {
        echo "   ❌ Error en autenticación OAuth\n\n";
        echo "Posibles causas:\n";
        echo "- El Client Secret está incorrecto\n";
        echo "- El Account ID está incorrecto\n";
        echo "- La app Server-to-Server OAuth no está activada\n";
        echo "- Los scopes no están configurados\n\n";
        exit(1);
    }
    
    echo "   ✅ OAuth exitoso!\n\n";
    
    echo "3. Obteniendo usuarios de Zoom...\n";
    $users = $zoomAPI->getUsers(5);
    
    if (isset($users['error'])) {
        echo "   ❌ ERROR: " . json_encode($users) . "\n";
        exit(1);
    }
    
    if (isset($users['users'])) {
        echo "   ✅ Conexión exitosa!\n";
        echo "   → Total usuarios encontrados: " . count($users['users']) . "\n\n";
        
        echo "3. Listado de usuarios:\n";
        foreach ($users['users'] as $index => $user) {
            echo "   " . ($index + 1) . ". " . ($user['first_name'] ?? '') . " " . ($user['last_name'] ?? '') . "\n";
            echo "      Email: " . ($user['email'] ?? 'N/A') . "\n";
            echo "      ID: " . ($user['id'] ?? 'N/A') . "\n";
            echo "      Status: " . ($user['status'] ?? 'N/A') . "\n";
            echo "      Type: " . ($user['type'] ?? 'N/A') . "\n\n";
        }
        
        echo "4. Probando obtención de logs de llamadas...\n";
        $from = date('Y-m-d', strtotime('-7 days')); // últimos 7 días
        $to = date('Y-m-d');
        echo "   Buscando llamadas desde $from hasta $to\n";
        $calls = $zoomAPI->getPhoneCallLogs($from, $to);
        
        echo "   Respuesta completa del API:\n";
        echo "   " . json_encode($calls, JSON_PRETTY_PRINT) . "\n\n";
        
        if (isset($calls['call_logs'])) {
            echo "   ✅ Llamadas encontradas: " . count($calls['call_logs']) . "\n";
            foreach ($calls['call_logs'] as $i => $call) {
                echo "   Llamada " . ($i+1) . ":\n";
                echo "      Fecha: " . ($call['date_time'] ?? 'N/A') . "\n";
                echo "      Duración: " . ($call['duration'] ?? 'N/A') . "s\n";
                echo "      De: " . ($call['caller_name'] ?? 'N/A') . "\n";
                echo "      Para: " . ($call['callee_name'] ?? 'N/A') . "\n\n";
            }
        } else {
            echo "   ℹ️ No se encontraron llamadas en el período consultado\n";
        }
        
        echo "\n==========================================\n";
        echo "✅ TEST COMPLETADO EXITOSAMENTE\n";
        echo "==========================================\n\n";
        
    } else {
        echo "   ❌ Respuesta inesperada: " . json_encode($users) . "\n";
        exit(1);
    }
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
