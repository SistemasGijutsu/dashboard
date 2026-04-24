# 🔄 Sistema de Sincronización - Guía Rápida

## 📋 **Opciones de Sincronización**

### 🤖 **AUTOMÁTICO (Recomendado para Producción)**

#### ✅ **Instalar sincronización automática:**
```cmd
cd c:\xampp\htdocs\dashboard\cron
INSTALAR_SYNC_AUTO.bat
```

Esto configurará:
- ✅ **Vicidial**: Se sincroniza cada 60 segundos
- ✅ **Zoom**: Se sincroniza cada 5 minutos
- ✅ **Se inicia automáticamente** con Windows
- ✅ **Corre en segundo plano** sin ventanas

#### 🎮 **Control de sincronización automática:**

**Ver estado:**
```cmd
ESTADO_SYNC.bat
```

**Detener temporalmente:**
```cmd
DETENER_SYNC_AUTO.bat
```

**Reiniciar:**
```cmd
INICIAR_SYNC_AUTO.bat
```

**Desinstalar completamente:**
```cmd
DESINSTALAR_SYNC_AUTO.bat
```

---

### 👆 **MANUAL (Siempre disponible)**

#### **Desde el Dashboard Admin:**
1. Abre: http://localhost:8080/dashboard/
2. En el panel **"Sincronización de Datos"** haz clic en:
   - 📞 **Sincronizar Vicidial** - Solo sincroniza Vicidial
   - 💼 **Sincronizar Zoom** - Solo sincroniza Zoom
   - 🔄 **Sincronizar Todo** - Sincroniza ambos sistemas

#### **Desde scripts:**
```cmd
cd c:\xampp\htdocs\dashboard\cron

# Vicidial
ejecutar_sync.bat

# Zoom
ejecutar_sync_zoom.bat
```

---

## 🎯 **¿Cuál usar?**

### Usa **AUTOMÁTICO** si:
- ✅ Es un entorno de producción
- ✅ Necesitas datos en tiempo real
- ✅ Múltiples usuarios consultan el dashboard
- ✅ Quieres "set it and forget it"

### Usa **MANUAL** si:
- ✅ Es para testing/desarrollo
- ✅ Solo consultas ocasionalmente
- ✅ Quieres control total de cuándo sincronizar
- ✅ Recursos limitados del servidor

---

## 💡 **Combinación (Lo mejor de ambos mundos)**

Puedes tener **AUTOMÁTICO activado** y aun así usar la **sincronización MANUAL** cuando necesites actualizar datos inmediatamente.

**Ejemplo:**
- Automático corre cada minuto en segundo plano
- Hiciste un cambio importante en Vicidial
- Vas al dashboard y haces clic en "Sincronizar Vicidial"
- Obtienes los datos al instante sin esperar el próximo ciclo

---

## 📊 **URLs del Sistema**

- **Dashboard Admin**: http://localhost:8080/dashboard/
- **Pantalla TV**: http://localhost:8080/dashboard/tv
- **API**: http://localhost:8080/dashboard/api

---

## ⚠️ **Notas Importantes**

1. La sincronización automática requiere que **XAMPP esté corriendo**
2. Los datos de llamadas solo se capturan **mientras el sync está activo**
3. Las llamadas anteriores no se pueden recuperar
4. El sync automático NO afecta el rendimiento del sistema

---

## 🆘 **Problemas Comunes**

**❓ "No veo llamadas en el dashboard"**
- Ejecuta la sincronización manual O espera 1 minuto si el auto está activo
- Las llamadas solo se registran desde que el sync está corriendo

**❓ "La sincronización automática no funciona"**
- Ejecuta `ESTADO_SYNC.bat` para ver el estado
- Verifica que XAMPP esté corriendo
- Reinstala con `INSTALAR_SYNC_AUTO.bat`

**❓ "Quiero que sincronice más seguido"**
- Edita las tareas en Windows Task Scheduler
- O ejecuta sync manual cuando necesites

---

## 🎉 **¡Listo!**

Ahora tienes:
- ✅ Sincronización automática configurada
- ✅ Botones manuales en el dashboard
- ✅ Control total sobre el sistema
- ✅ Scripts para iniciar/detener cuando quieras
