<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard TV - <?= APP_NAME ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 30px;
            color: white;
        }
        
        .tv-container {
            max-width: 1920px;
            margin: 0 auto;
        }
        
        .tv-header {
            text-align: center;
            margin-bottom: 40px;
            animation: fadeIn 1s;
            position: relative;
        }
        
        .tv-header h1 {
            font-size: 56px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .tv-header .platform-badge {
            display: inline-block;
            padding: 10px 30px;
            border-radius: 30px;
            font-size: 24px;
            font-weight: bold;
            margin-top: 10px;
            animation: pulse 2s infinite;
        }
        
        .badge-vicidial {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
        }
        
        .badge-zoom {
            background: linear-gradient(90deg, #2D8CFF, #0B5CFF);
            color: white;
        }
        
        .tv-header .time {
            font-size: 24px;
            opacity: 0.9;
        }
        
        .view-section {
            display: none;
        }
        
        .view-section.active {
            display: block;
            animation: fadeIn 0.5s;
        }
        
        .stats-grid-tv {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .stat-card-tv {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.2);
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            animation: slideUp 0.8s;
        }
        
        .stat-card-tv .icon {
            font-size: 60px;
            margin-bottom: 15px;
        }
        
        .stat-card-tv .value {
            font-size: 72px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .stat-card-tv .label {
            font-size: 24px;
            opacity: 0.9;
        }
        
        .agents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .agent-card {
            background: rgba(255,255,255,0.95);
            color: #333;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s;
            position: relative;
            overflow: hidden;
        }
        
        .agent-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }
        
        .agent-card.status-INCALL::before {
            background: linear-gradient(90deg, #28a745, #20c997);
            animation: pulse 2s infinite;
        }
        
        .agent-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .agent-name {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        
        .agent-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: bold;
        }
        
        .status-READY { background: #28a745; color: white; }
        .status-INCALL { background: #17a2b8; color: white; animation: blink 1.5s infinite; }
        .status-PAUSED { background: #ffc107; color: #333; }
        .status-CLOSER { background: #6f42c1; color: white; }
        .status-QUEUE { background: #fd7e14; color: white; }
        
        .agent-metrics {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .metric-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
        }
        
        .metric-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .metric-value {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        
        .footer-tv {
            text-align: center;
            padding: 20px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            font-size: 18px;
        }
        
        .no-agents {
            text-align: center;
            padding: 100px;
            font-size: 32px;
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
        }
        
        .loading-tv {
            text-align: center;
            padding: 100px;
            font-size: 32px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from {  opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        @keyframes blink {
            0%, 50%, 100% { opacity: 1; }
            25%, 75% { opacity:0.7; }
        }
    </style>
</head>
<body>
    <div class="tv-container">
        <div class="tv-header">
            <h1>📊 DASHBOARD EN VIVO</h1>
            
            <!-- Botones de cambio manual -->
            <div style="margin: 20px 0; display: flex; justify-content: center; gap: 20px;">
                <button onclick="switchToVicidial()" id="btnVicidial" style="padding: 15px 40px; font-size: 20px; border: none; border-radius: 10px; cursor: pointer; background: linear-gradient(90deg, #667eea, #764ba2); color: white; font-weight: bold;">
                    📞 VICIDIAL
                </button>
                <button onclick="switchToZoom()" id="btnZoom" style="padding: 15px 40px; font-size: 20px; border: none; border-radius: 10px; cursor: pointer; background: linear-gradient(90deg, #2D8CFF, #0B5CFF); color: white; font-weight: bold;">
                    💼 ZOOM
                </button>
            </div>
            
            <div class="platform-badge badge-vicidial" id="platformBadge">VICIDIAL</div>
            <div class="time" id="currentTime"></div>
        </div>
        
        <!-- SECCIÓN VICIDIAL -->
        <div class="view-section active" id="vicidialSection">
            <div class="stats-grid-tv">
                <div class="stat-card-tv">
                    <div class="icon">👥</div>
                    <div class="value" id="statActiveVici">0</div>
                    <div class="label">Agentes Activos</div>
                </div>
                <div class="stat-card-tv">
                    <div class="icon">📞</div>
                    <div class="value" id="statCallsVici">0</div>
                    <div class="label">Llamadas Hoy</div>
                </div>
                <div class="stat-card-tv">
                    <div class="icon">🔥</div>
                    <div class="value" id="statInCallVici">0</div>
                    <div class="label">En Llamada</div>
                </div>
                <div class="stat-card-tv">
                    <div class="icon">⏱️</div>
                    <div class="value" id="statAvgVici">0s</div>
                    <div class="label">Tiempo Promedio</div>
                </div>
            </div>
            <div class="agents-grid" id="agentsGridVici">
                <div class="loading-tv">Cargando agentes...</div>
            </div>
        </div>
        
        <!-- SECCIÓN ZOOM -->
        <div class="view-section" id="zoomSection">
            <div class="stats-grid-tv">
                <div class="stat-card-tv">
                    <div class="icon">👤</div>
                    <div class="value" id="statUsersZoom">0</div>
                    <div class="label">Usuarios Activos</div>
                </div>
                <div class="stat-card-tv">
                    <div class="icon">📞</div>
                    <div class="value" id="statCallsZoom">0</div>
                    <div class="label">Llamadas/Reuniones</div>
                </div>
                <div class="stat-card-tv">
                    <div class="icon">👥</div>
                    <div class="value" id="statParticipantsZoom">0</div>
                    <div class="label">Participantes Total</div>
                </div>
                <div class="stat-card-tv">
                    <div class="icon">⏱️</div>
                    <div class="value" id="statAvgZoom">0s</div>
                    <div class="label">Duración Promedio</div>
                </div>
            </div>
            <div class="agents-grid" id="agentsGridZoom">
                <div class="loading-tv">Cargando usuarios Zoom...</div>
            </div>
        </div>
        
        <div class="footer-tv">
            ⚡ Actualización automática cada <?= REALTIME_REFRESH ?> segundos | 
            Alternando vistas cada 30 segundos |
            <span id="lastUpdate">-</span>
        </div>
    </div>
    
    <script>
        let currentView = 'vicidial';
        let autoSwitch = true; // Control para alternancia automática
        let autoSwitchInterval;
        const VIEW_SWITCH_INTERVAL = 30000;
        
        // Cambiar a Vicidial manualmente
        function switchToVicidial() {
            currentView = 'vicidial';
            autoSwitch = false; // Desactivar alternancia automática
            clearInterval(autoSwitchInterval);
            updateView();
            
            // Actualizar estilos de botones
            document.getElementById('btnVicidial').style.opacity = '1';
            document.getElementById('btnVicidial').style.transform = 'scale(1.1)';
            document.getElementById('btnZoom').style.opacity = '0.6';
            document.getElementById('btnZoom').style.transform = 'scale(1)';
        }
        
        // Cambiar a Zoom manualmente
        function switchToZoom() {
            currentView = 'zoom';
            autoSwitch = false; // Desactivar alternancia automática
            clearInterval(autoSwitchInterval);
            updateView();
            
            // Actualizar estilos de botones
            document.getElementById('btnZoom').style.opacity = '1';
            document.getElementById('btnZoom').style.transform = 'scale(1.1)';
            document.getElementById('btnVicidial').style.opacity = '0.6';
            document.getElementById('btnVicidial').style.transform = 'scale(1)';
        }
        
        // Cambio automático (solo si autoSwitch está activado)
        function switchView() {
            if (!autoSwitch) return; // No cambiar si está en modo manual
            
            currentView = currentView === 'vicidial' ? 'zoom' : 'vicidial';
            updateView();
        }
        
        // Actualizar vista
        function updateView() {
            document.querySelectorAll('.view-section').forEach(s => s.classList.remove('active'));
            
            if (currentView === 'vicidial') {
                document.getElementById('vicidialSection').classList.add('active');
                document.getElementById('platformBadge').textContent = 'VICIDIAL';
                document.getElementById('platformBadge').className = 'platform-badge badge-vicidial';
            } else {
                document.getElementById('zoomSection').classList.add('active');
                document.getElementById('platformBadge').textContent = 'ZOOM';
                document.getElementById('platformBadge').className = 'platform-badge badge-zoom';
            }
        }
        
        function updateTime() {
            document.getElementById('currentTime').textContent = new Date().toLocaleString('es-MX', {
                weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
        }
        
        async function loadData() {
            try {
                const response = await fetch('<?= BASE_URL ?>api');
                const data = await response.json();
                
                if (data.success) {
                    if (data.vicidial) {
                        updateStatsVicidial(data.vicidial.totals, data.vicidial.agents);
                        displayAgentsVicidial(data.vicidial.agents);
                    }
                    if (data.zoom) {
                        updateStatsZoom(data.zoom.totals, data.zoom.agents);
                        displayAgentsZoom(data.zoom.agents);
                    }
                    document.getElementById('lastUpdate').textContent = new Date(data.timestamp).toLocaleTimeString('es-MX');
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        function updateStatsVicidial(totals, agents) {
            document.getElementById('statActiveVici').textContent = totals.active_agents || 0;
            document.getElementById('statCallsVici').textContent = totals.total_calls || 0;
            document.getElementById('statAvgVici').textContent = formatTime(totals.avg_talk_time || 0);
            const inCall = agents ? agents.filter(a => a.status === 'INCALL').length : 0;
            document.getElementById('statInCallVici').textContent = inCall;
        }
        
        function updateStatsZoom(totals, agents) {
            document.getElementById('statUsersZoom').textContent = totals.total_users || 0;
            document.getElementById('statCallsZoom').textContent = totals.total_calls || 0;
            document.getElementById('statParticipantsZoom').textContent = totals.total_participants || 0;
            document.getElementById('statAvgZoom').textContent = formatTime(totals.avg_duration || 0);
        }
        
        function displayAgentsVicidial(agents) {
            const grid = document.getElementById('agentsGridVici');
            if (!agents || agents.length === 0) {
                grid.innerHTML = '<div class="no-agents">🚫 No hay agentes activos</div>';
                return;
            }
            
            let html = '';
            agents.forEach(agent => {
                const timeSince = agent.seconds_since_last_call ? formatTime(agent.seconds_since_last_call) : '-';
                html += `
                    <div class="agent-card status-${agent.status}">
                        <div class="agent-header">
                            <div class="agent-name">${agent.name || agent.vicidial_user}</div>
                            <div class="agent-status status-${agent.status}">${agent.status}</div>
                        </div>
                        <div class="agent-metrics">
                            <div class="metric-item">
                                <div class="metric-label">📞 Llamadas</div>
                                <div class="metric-value">${agent.calls_today || 0}</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">⏱️ Tiempo al Aire</div>
                                <div class="metric-value">${formatTime(agent.talk_time_today || 0)}</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">📊 Promedio</div>
                                <div class="metric-value">${formatTime(agent.avg_talk_time || 0)}</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">🕐 Desde última</div>
                                <div class="metric-value">${timeSince}</div>
                            </div>
                        </div>
                    </div>
                `;
            });
            grid.innerHTML = html;
        }
        
        function displayAgentsZoom(agents) {
            const grid = document.getElementById('agentsGridZoom');
            if (!agents || agents.length === 0) {
                grid.innerHTML = '<div class="no-agents">🚫 No hay actividad en Zoom hoy</div>';
                return;
            }
            
            let html = '';
            agents.forEach(agent => {
                const lastCallTime = agent.last_call_time ? new Date(agent.last_call_time).toLocaleTimeString('es-MX') : '-';
                html += `
                    <div class="agent-card status-active">
                        <div class="agent-header">
                            <div class="agent-name">${agent.agent_user || 'Unknown'}</div>
                            <div class="agent-status status-active">ZOOM</div>
                        </div>
                        <div class="agent-metrics">
                            <div class="metric-item">
                                <div class="metric-label">📞 Llamadas</div>
                                <div class="metric-value">${agent.total_calls || 0}</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">⏱️ Tiempo Total</div>
                                <div class="metric-value">${formatTime(agent.total_duration || 0)}</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">📊 Promedio</div>
                                <div class="metric-value">${formatTime(agent.avg_duration || 0)}</div>
                            </div>
                            <div class="metric-item">
                                <div class="metric-label">🕐 Última llamada</div>
                                <div class="metric-value">${lastCallTime}</div>
                            </div>
                        </div>
                    </div>
                `;
            });
            grid.innerHTML = html;
        }
        
        function formatTime(seconds) {
            if (!seconds || seconds === 0) return '0s';
            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const secs = Math.floor(seconds % 60);
            if (hours > 0) return `${hours}h ${minutes}m`;
            else if (minutes > 0) return `${minutes}m ${secs}s`;
            else return `${secs}s`;
        }
        
        // Inicializar
        updateTime();
        setInterval(updateTime, 1000);
        loadData();
        setInterval(loadData, <?= REALTIME_REFRESH * 1000 ?>);
        
        // Alternancia automática (inicialmente activada)
        autoSwitchInterval = setInterval(switchView, VIEW_SWITCH_INTERVAL);
    </script>
</body>
</html>
