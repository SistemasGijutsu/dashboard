# 📊 Dashboard de Call Center - Integración Zoom

## 🎯 Configuración de Zoom completada

### ✅ Credenciales configuradas:
- **Account ID**: gr1QmeXDQna8vPG7WSXvIQ
- **Client ID**: F36LGM9FSgqHecjPhS5r2g
- **Client Secret**: K0cpYkMqU5UKwsuaHCLW7tYcdWi1fZmG

### 📋 Scopes utilizados:

**Usuarios:**
- `user:read:list_users:admin` - Ver lista de usuarios

**Reuniones:**
- `meeting:read:meeting:admin` - Ver reuniones

**Teléfono:**
- `phone:read:call_log:admin` - Ver registro de llamadas
- `phone:read:list_call_logs:admin` - Ver lista de registros
- `phone:read:call:admin` - Ver detalles de llamada

**Grabaciones (opcional):**
- `cloud_recording:read:list_account_recordings:admin`
- `cloud_recording:read:recording:admin`

## 🚀 Probar la integración

### 1. Crear la nueva tabla en la base de datos:
```sql
CREATE TABLE IF NOT EXISTS zoom_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zoom_user_id VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255),
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    status VARCHAR(50) DEFAULT 'active',
    type INT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_zoom_user_id (zoom_user_id),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 2. Probar la conexión:
Ejecuta: `cron\test_zoom.bat`

### 3. Sincronizar datos de Zoom:
Ejecuta: `cron\ejecutar_sync_zoom.bat`

## 📺 Dashboard TV Mejorado

El dashboard TV ahora alterna automáticamente cada **30 segundos** entre:

### 🔵 Vista VICIDIAL:
- Agentes activos
- Llamadas del día
- Tiempo al aire
- Tiempo entre llamadas

### 🔷 Vista ZOOM:
- Usuarios activos
- Llamadas/Reuniones del día
- Participantes totales
- Duración promedio

## 🔄 Sincronización automática

Para mantener los datos actualizados, configura un CRON que ejecute:
```batch
cron\ejecutar_sync_zoom.bat
```

**Recomendado**: Cada 5 minutos

## 📊 Datos que sincroniza:

1. **Usuarios de Zoom**: Todos los usuarios de la cuenta
2. **Llamadas telefónicas**: Últimas 24 horas
3. **Métricas de reuniones**: Reuniones y participantes

## 🎨 Características del Dashboard TV:

- ✅ Alternancia automática Vicidial ↔️ Zoom
- ✅ Actualización en tiempo real (cada 10 segundos)
- ✅ Cambio de vista cada 30 segundos
- ✅ Estadísticas separadas por plataforma
- ✅ Visualización de agentes/usuarios
- ✅ Métricas de rendimiento

## 🔗 URLs:

- **Dashboard Admin**: http://localhost:8080/dashboard/
- **Dashboard TV**: http://localhost:8080/dashboard/tv
- **API**: http://localhost:8080/dashboard/api

## 📝 Notas:

- La vista TV alterna automáticamente entre Vicidial y Zoom
- Los datos se actualizan cada 10 segundos
- El cambio de vista ocurre cada 30 segundos
- Puedes ajustar los intervalos en el archivo `tv.php`
