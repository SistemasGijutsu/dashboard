# 📊 Dashboard de Call Center - Vicidial + Zoom

Sistema de monitoreo en tiempo real para call centers que utilizan Vicidial y Zoom.

## 🚀 Características

- ✅ Monitoreo en tiempo real de agentes
- ✅ Estadísticas de llamadas por agente
- ✅ Tiempo al aire y tiempo entre llamadas
- ✅ Panel de administración completo
- ✅ Pantalla TV para proyectar
- ✅ Arquitectura MVC profesional
- ✅ Sincronización automática con Vicidial
- ✅ Integración con Zoom API

## 📁 Estructura del Proyecto

```
dashboard/
├── app/
│   ├── controllers/      # Controladores MVC
│   ├── models/          # Modelos de datos
│   └── views/           # Vistas HTML
├── config/
│   └── config.php       # Configuración principal
├── core/
│   ├── Database.php     # Clase de conexión DB
│   ├── Controller.php   # Controlador base
│   └── Model.php        # Modelo base
├── cron/
│   └── sync_vicidial.php # Script de sincronización
├── database/
│   └── schema.sql       # Estructura de BD
├── logs/                # Logs del sistema
├── public/
│   └── index.php        # Punto de entrada
└── README.md
```

## ⚙️ INSTALACIÓN AUTOMÁTICA (1 SOLO PASO)

### TODO EN UNO - Instalador Automático ⚡

El instalador hace **TODO automáticamente**:
- ✅ Crea la base de datos
- ✅ Importa las tablas
- ✅ Se conecta a Vicidial
- ✅ Obtiene TODOS los agentes en tiempo real
- ✅ Los crea automáticamente en la BD
- ✅ Configura todo para funcionar

**Un solo paso:**

```bash
INSTALAR.bat
```

Espera el mensaje: `✅ INSTALACION COMPLETADA`

**¡LISTO!** Abre: http://localhost:8080/dashboard/

---

## 🔄 CÓMO FUNCIONA LA SINCRONIZACIÓN

El sistema **NO requiere insertar datos manualmente**.

1. Se conecta a Vicidial API
2. Obtiene todos los agentes logueados
3. Por cada agente:
   - Si **no existe** → Lo **crea** automáticamente
   - Si **ya existe** → Lo **actualiza**
4. Detecta estados, llamadas, duraciones, etc.

**Todo en tiempo real desde Vicidial. Sin configuración manual.**

## 🌐 ACCESO AL SISTEMA

### Panel de Administración
```
http://localhost:8080/dashboard/
```

### Pantalla TV (para proyectar)
```
http://localhost:8080/dashboard/tv
```

### API JSON (para integraciones)
```
http://localhost:8080/dashboard/api
```

## 🔑 CREDENCIALES QUE NECESITAS

### Para la API de Vicidial:

1. Entra a Vicidial como administrador
2. Ve a: **Admin → Users**
3. Crea o identifica un usuario con permisos de API
4. Usa esas credenciales en `config/config.php`

### Para acceso directo a BD de Vicidial:

Necesitas pedir a tu proveedor/administrador de Vicidial:
- Usuario MySQL con acceso remoto
- Contraseña
- Base de datos (normalmente `asterisk`)

## 📊 MÉTRICAS DISPONIBLES

- **Agentes activos**: Total de agentes conectados
- **Llamadas por agente**: Contador diario
- **Tiempo al aire**: Tiempo total en llamadas
- **Tiempo promedio**: Duración promedio de llamadas
- **Tiempo entre llamadas**: Segundos desde última llamada
- **Estados**: READY, INCALL, PAUSED, etc.

## 🔧 TROUBLESHOOTING

### Solo se detecta 1 agente de 14
Ejecuta el test de diagnóstico:
```bash
cron\test_api.bat
```

Esto mostrará **exactamente** qué está devolviendo la API de Vicidial.

Si el test muestra todos los agentes pero sync no funciona:
1. Activa DEBUG_MODE en `config/config.php`
2. Ejecuta `cron\ejecutar_sync.bat`
3. Revisa los mensajes detallados

### Error: "No se pudo conectar a la base de datos"
- Verifica que MySQL esté corriendo en XAMPP
- Verifica las credenciales en `config/config.php`
- Asegúrate de haber importado `schema.sql`

### No aparecen agentes
1. Ejecuta `cron\test_api.bat` para ver la respuesta de Vicidial
2. Verifica que haya agentes logueados en Vicidial
3. Revisa los logs en `logs/app_errors.log`

### La API de Vicidial no responde
- Verifica que el usuario API tenga permisos
- Prueba la URL directamente en el navegador
- Ejecuta `cron\test_api.bat` para diagnóstico completo

## 📝 SIGUIENTES PASOS

1. ✅ Configura las credenciales
2. ✅ Ejecuta la sincronización manual
3. ✅ Verifica que aparezcan datos
4. ✅ Configura Task Scheduler para auto-sync
5. ✅ Integra Zoom API (opcional)

## 🆘 SOPORTE

Si necesitas ayuda, revisa:
- Los logs en `logs/`
- La documentación de Vicidial API
- El código tiene comentarios en español

---

**Desarrollado en PHP 8+ | MySQL | Arquitectura MVC**
