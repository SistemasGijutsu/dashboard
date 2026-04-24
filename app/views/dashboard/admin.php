<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - <?= APP_NAME ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #333;
            font-size: 28px;
        }
        
        .header .time {
            color: #666;
            font-size: 14px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .stat-card .label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .stat-card .value {
            color: #333;
            font-size: 36px;
            font-weight: bold;
        }
        
        .stat-card .icon {
            float: right;
            font-size: 40px;
            opacity: 0.3;
        }
        
        .agents-table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .agents-table-container h2 {
            margin-bottom: 20px;
            color: #333;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table thead {
            background: #f8f9fa;
        }
        
        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #dee2e6;
        }
        
        table td {
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
        }
        
        table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        
        .status-READY { background: #28a745; color: white; }
        .status-INCALL { background: #17a2b8; color: white; }
        .status-PAUSED { background: #ffc107; color: #333; }
        .status-CLOSER { background: #6f42c1; color: white; }
        .status-QUEUE { background: #fd7e14; color: white; }
        .status-OFFLINE { background: #6c757d; color: white; }
        
        .metric {
            font-weight: bold;
            color: #667eea;
        }
        
        .refresh-info {
            text-align: center;
            padding: 15px;
            background: #e7f3ff;
            border-radius: 8px;
            margin-top: 20px;
            color: #004085;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .btn-info:hover {
            background: #138496;
        }
        
        .btn:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 18px;
        }
        
        .loading {
            text-align: center;
            padding: 20px;
            color: #667eea;
            font-size: 16px;
        }
        
        .sync-panel {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .sync-panel h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .sync-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            z-index: 9999;
            animation: slideIn 0.3s ease-out;
            max-width: 400px;
        }
        
        .notification.success {
            background: #28a745;
            color: white;
        }
        
        .notification.error {
            background: #dc3545;
            color: white;
        }
        
        .notification.info {
            background: #17a2b8;
            color: white;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>📊 Dashboard de Call Center</h1>
                <div class="time" id="currentTime"></div>
            </div>
            <div>
                <button class="btn btn-primary" onclick="manualRefresh()">🔄 Actualizar</button>
                <button class="btn btn-primary" onclick="window.location.href='<?= BASE_URL ?>tv'">📺 Vista TV</button>
            </div>
        </div>
        
        <div class="sync-panel">
            <h3>🔄 Sincronización de Datos</h3>
            <div class="sync-buttons">
                <button class="btn btn-success" onclick="syncVicidial()" id="btnSyncVici">
                    📞 Sincronizar Vicidial
                </button>
                <button class="btn btn-info" onclick="syncZoom()" id="btnSyncZoom">
                    💼 Sincronizar Zoom
                </button>
                <button class="btn btn-primary" onclick="syncAll()" id="btnSyncAll">
                    🔄 Sincronizar Todo
                </button>
            </div>
        </div>
        
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="icon">👥</div>
                <div class="label">Agentes Activos</div>
                <div class="value" id="statActiveAgents">0</div>
            </div>
            
            <div class="stat-card">
                <div class="icon">📞</div>
                <div class="label">Llamadas Hoy</div>
                <div class="value" id="statTotalCalls">0</div>
            </div>
            
            <div class="stat-card">
                <div class="icon">⏱️</div>
                <div class="label">Tiempo Promedio</div>
                <div class="value" id="statAvgTime">0s</div>
            </div>
            
            <div class="stat-card">
                <div class="icon">🔥</div>
                <div class="label">En Llamada</div>
                <div class="value" id="statInCall">0</div>
            </div>
        </div>
        
        <div class="agents-table-container">
            <h2>📋 Agentes en Tiempo Real</h2>
            <div id="agentsTable">
                <div class="loading">Cargando datos...</div>
            </div>
        </div>
        
        <div class="refresh-info">
            ⚡ Actualización automática cada <?= REALTIME_REFRESH ?> segundos | 
            Última actualización: <span id="lastUpdate">-</span>
        </div>
    </div>
    
    <script>
        let refreshInterval;
        
        // Actualizar hora actual
        function updateCurrentTime() {
            const now = new Date();
            document.getElementById('currentTime').textContent = now.toLocaleString('es-MX');
        }
        
        // Cargar datos del dashboard
        async function loadDashboard() {
            try {
                const response = await fetch('<?= BASE_URL ?>api');
                const data = await response.json();
                
                if (data.success) {
                    // Usar datos de Vicidial
                    if (data.vicidial) {
                        updateStats(data.vicidial.totals, data.vicidial.agents);
                        displayAgents(data.vicidial.agents);
                    }
                    document.getElementById('lastUpdate').textContent = data.timestamp;
                }
            } catch (error) {
                console.error('Error al cargar datos:', error);
            }
        }
        
        // Actualizar estadísticas generales
        function updateStats(totals, agents) {
            document.getElementById('statActiveAgents').textContent = totals.active_agents || 0;
            document.getElementById('statTotalCalls').textContent = totals.total_calls || 0;
            document.getElementById('statAvgTime').textContent = formatTime(totals.avg_talk_time || 0);
            
            // Contar agentes en llamada
            const inCall = agents ? agents.filter(a => a.status === 'INCALL').length : 0;
            document.getElementById('statInCall').textContent = inCall;
        }
        
        // Mostrar tabla de agentes
        function displayAgents(agents) {
            if (!agents || agents.length === 0) {
                document.getElementById('agentsTable').innerHTML = '<div class="no-data">No hay agentes activos</div>';
                return;
            }
            
            let html = `
                <table>
                    <thead>
                        <tr>
                            <th>Agente</th>
                            <th>Usuario</th>
                            <th>Campaña</th>
                            <th>Estado</th>
                            <th>Llamadas</th>
                            <th>Tiempo al Aire</th>
                            <th>Promedio</th>
                            <th>Última Llamada</th>
                            <th>Tiempo desde última</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            agents.forEach(agent => {
                const timeSince = agent.seconds_since_last_call ? formatTime(agent.seconds_since_last_call) : '-';
                
                html += `
                    <tr>
                        <td><strong>${agent.name || 'Sin nombre'}</strong></td>
                        <td>${agent.vicidial_user}</td>
                        <td>${agent.campaign || '-'}</td>
                        <td><span class="status-badge status-${agent.status}">${agent.status}</span></td>
                        <td class="metric">${agent.calls_today || 0}</td>
                        <td>${formatTime(agent.talk_time_today || 0)}</td>
                        <td>${formatTime(agent.avg_talk_time || 0)}</td>
                        <td>${agent.last_call_finish ? formatDateTime(agent.last_call_finish) : '-'}</td>
                        <td>${timeSince}</td>
                    </tr>
                `;
            });
            
            html += `
                    </tbody>
                </table>
            `;
            
            document.getElementById('agentsTable').innerHTML = html;
        }
        
        // Formatear tiempo en segundos a formato legible
        function formatTime(seconds) {
            if (!seconds || seconds === 0) return '0s';
            
            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const secs = Math.floor(seconds % 60);
            
            if (hours > 0) {
                return `${hours}h ${minutes}m ${secs}s`;
            } else if (minutes > 0) {
                return `${minutes}m ${secs}s`;
            } else {
                return `${secs}s`;
            }
        }
        
        // Formatear fecha/hora
        function formatDateTime(datetime) {
            if (!datetime) return '-';
            const date = new Date(datetime);
            return date.toLocaleTimeString('es-MX');
        }
        
        // Actualización manual
        function manualRefresh() {
            loadDashboard();
        }
        
        // Mostrar notificación
        function showNotification(message, type = 'info', duration = 5000) {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, duration);
        }
        
        // Sincronizar Vicidial
        async function syncVicidial() {
            const btn = document.getElementById('btnSyncVici');
            btn.disabled = true;
            btn.textContent = '⏳ Sincronizando...';
            
            try {
                const response = await fetch('<?= BASE_URL ?>sync/vicidial');
                const data = await response.json();
                
                if (data.success) {
                    showNotification(`✅ Vicidial: ${data.message}`, 'success');
                    setTimeout(() => loadDashboard(), 1000);
                } else {
                    showNotification(`❌ Error: ${data.message}`, 'error');
                }
            } catch (error) {
                showNotification('❌ Error al sincronizar Vicidial', 'error');
                console.error(error);
            } finally {
                btn.disabled = false;
                btn.textContent = '📞 Sincronizar Vicidial';
            }
        }
        
        // Sincronizar Zoom
        async function syncZoom() {
            const btn = document.getElementById('btnSyncZoom');
            btn.disabled = true;
            btn.textContent = '⏳ Sincronizando...';
            
            try {
                const response = await fetch('<?= BASE_URL ?>sync/zoom');
                const data = await response.json();
                
                if (data.success) {
                    showNotification(`✅ Zoom: ${data.message}`, 'success');
                    setTimeout(() => loadDashboard(), 1000);
                } else {
                    showNotification(`❌ Error: ${data.message}`, 'error');
                }
            } catch (error) {
                showNotification('❌ Error al sincronizar Zoom', 'error');
                console.error(error);
            } finally {
                btn.disabled = false;
                btn.textContent = '💼 Sincronizar Zoom';
            }
        }
        
        // Sincronizar todo
        async function syncAll() {
            const btn = document.getElementById('btnSyncAll');
            btn.disabled = true;
            btn.textContent = '⏳ Sincronizando todo...';
            
            showNotification('🔄 Iniciando sincronización completa...', 'info');
            
            try {
                // Sincronizar Vicidial
                const viciResponse = await fetch('<?= BASE_URL ?>sync/vicidial');
                const viciData = await viciResponse.json();
                
                // Sincronizar Zoom
                const zoomResponse = await fetch('<?= BASE_URL ?>sync/zoom');
                const zoomData = await zoomResponse.json();
                
                if (viciData.success && zoomData.success) {
                    showNotification('✅ Sincronización completa exitosa', 'success');
                    setTimeout(() => loadDashboard(), 1000);
                } else {
                    const errors = [];
                    if (!viciData.success) errors.push('Vicidial');
                    if (!zoomData.success) errors.push('Zoom');
                    showNotification(`❌ Error en: ${errors.join(', ')}`, 'error');
                }
            } catch (error) {
                showNotification('❌ Error en sincronización completa', 'error');
                console.error(error);
            } finally {
                btn.disabled = false;
                btn.textContent = '🔄 Sincronizar Todo';
            }
        }
        
        // Inicializar
        updateCurrentTime();
        setInterval(updateCurrentTime, 1000);
        
        // Cargar datos iniciales
        loadDashboard();
        
        // Auto-refresh
        refreshInterval = setInterval(loadDashboard, <?= REALTIME_REFRESH * 1000 ?>);
    </script>
</body>
</html>
