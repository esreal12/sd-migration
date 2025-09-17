# 🚀 Guía de Instalación - WordPress Site Migration Plugin

## 📦 **Instalación desde el Dashboard de WordPress**

### **Método 1: Subida Directa (Recomendado)**

1. **Descargar el Plugin**
   - Ve a: https://github.com/esreal12/sd-migration
   - Haz clic en "Code" → "Download ZIP"
   - O descarga directamente: [wp-site-migration.zip](https://github.com/esreal12/sd-migration/archive/main.zip)

2. **Acceder al Dashboard de WordPress**
   - Inicia sesión en tu sitio WordPress
   - Ve a `Plugins` → `Añadir nuevo`

3. **Subir el Plugin**
   - Haz clic en `Subir plugin`
   - Selecciona el archivo `wp-site-migration.zip`
   - Haz clic en `Instalar ahora`

4. **Activar el Plugin**
   - Una vez instalado, haz clic en `Activar plugin`
   - El plugin estará disponible en `Herramientas` → `Site Migration`

### **Método 2: Instalación Manual**

1. **Descargar y Extraer**
   ```bash
   # Descargar desde GitHub
   wget https://github.com/esreal12/sd-migration/archive/main.zip
   unzip main.zip
   ```

2. **Subir al Servidor**
   ```bash
   # Copiar a la carpeta de plugins
   cp -r sd-migration-main /path/to/wordpress/wp-content/plugins/wp-site-migration
   ```

3. **Activar desde WordPress**
   - Ve a `Plugins` → `Plugins instalados`
   - Busca "WordPress Site Migration"
   - Haz clic en `Activar`

## ⚙️ **Configuración Inicial**

### **1. Verificar Requisitos del Sistema**

El plugin requiere:
- **WordPress**: 6.0 o superior
- **PHP**: 8.0 o superior
- **MySQL**: 5.7 o superior
- **Memoria**: 256MB mínimo (512MB recomendado)

### **2. Configurar PHP (si es necesario)**

Si tienes problemas de memoria o tiempo de ejecución, añade esto a tu `wp-config.php`:

```php
// Aumentar límite de memoria
define('WP_MEMORY_LIMIT', '512M');

// Aumentar tiempo de ejecución
ini_set('max_execution_time', 300);

// Habilitar debugging (opcional)
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

### **3. Configurar el Servidor Web**

#### **Apache (.htaccess)**
```apache
# Aumentar timeout
Timeout 300

# Habilitar compresión
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

#### **Nginx**
```nginx
# Aumentar timeout
proxy_read_timeout 300;
proxy_connect_timeout 300;
proxy_send_timeout 300;

# Habilitar compresión
gzip on;
gzip_vary on;
gzip_min_length 1024;
gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;
```

## 🎯 **Primer Uso del Plugin**

### **1. Acceder al Plugin**
- Ve a `Herramientas` → `Site Migration`
- O navega directamente a: `wp-admin/admin.php?page=wp-site-migration`

### **2. Configurar una Migración**

1. **Paso 1: Sitio Origen**
   - Ingresa la URL del sitio que quieres migrar
   - Proporciona credenciales de administrador
   - Haz clic en "Probar Conexión"

2. **Paso 2: Sitio Destino**
   - Ingresa la URL del sitio destino
   - Proporciona credenciales de administrador
   - Haz clic en "Probar Conexión"

3. **Paso 3: Opciones de Migración**
   - Selecciona qué elementos migrar:
     - ✅ Base de datos
     - ✅ Archivos
     - ✅ Usuarios
     - ✅ Configuraciones

4. **Paso 4: Revisar y Confirmar**
   - Revisa la configuración
   - Lee las notas importantes
   - Haz clic en "Iniciar Migración"

5. **Paso 5: Seguir el Progreso**
   - Observa el progreso en tiempo real
   - Revisa los logs de migración
   - Espera a que se complete

## 🔧 **Configuración Avanzada**

### **Configurar el Plugin**

1. **Ir a Configuración**
   - Ve a `Herramientas` → `Site Migration` → `Configuración`

2. **Ajustar Parámetros**
   - **Tiempo máximo de ejecución**: 300 segundos (recomendado)
   - **Límite de memoria**: 512MB (recomendado)
   - **Habilitar logging**: Sí (recomendado)
   - **Habilitar rollback**: Sí (recomendado)

### **Ver Historial de Migraciones**

1. **Acceder al Historial**
   - Ve a `Herramientas` → `Site Migration` → `Historial`

2. **Ver Detalles**
   - Haz clic en cualquier migración para ver detalles
   - Revisa logs y estado
   - Descarga reportes si es necesario

## 🚨 **Solución de Problemas**

### **Problemas Comunes**

#### **Error: "Memoria insuficiente"**
```php
// En wp-config.php
define('WP_MEMORY_LIMIT', '512M');
```

#### **Error: "Tiempo de ejecución excedido"**
```php
// En wp-config.php
ini_set('max_execution_time', 300);
```

#### **Error: "No se puede conectar"**
- Verifica que las URLs sean correctas
- Asegúrate de que los sitios estén accesibles
- Verifica las credenciales de administrador

#### **Error: "Permisos denegados"**
```bash
# Ajustar permisos
chmod 755 /path/to/wordpress/wp-content/
chmod 755 /path/to/wordpress/wp-content/uploads/
chown -R www-data:www-data /path/to/wordpress/wp-content/
```

### **Habilitar Modo Debug**

```php
// En wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

// Ver logs
tail -f /path/to/wordpress/wp-content/debug.log
```

### **Logs del Plugin**

```bash
# Ver logs de migración
tail -f /path/to/wordpress/wp-content/uploads/wsm-logs/migration.log

# Ver logs de errores
grep "WSM" /path/to/wordpress/wp-content/debug.log
```

## 📱 **Uso en Dispositivos Móviles**

El plugin es completamente responsive y funciona en:
- 📱 **Smartphones** (iOS, Android)
- 📱 **Tablets** (iPad, Android)
- 💻 **Laptops** y **desktops**

## 🔒 **Seguridad**

### **Recomendaciones de Seguridad**

1. **Siempre hacer backup** antes de migrar
2. **Usar HTTPS** para todas las conexiones
3. **Verificar permisos** de archivos y directorios
4. **Monitorear logs** durante la migración
5. **Probar en entorno de desarrollo** primero

### **Configuración Segura**

```php
// En wp-config.php
// Deshabilitar edición de archivos
define('DISALLOW_FILE_EDIT', true);

// Limitar revisiones
define('WP_POST_REVISIONS', 5);

// Deshabilitar instalación de plugins
define('DISALLOW_FILE_MODS', true);
```

## 📞 **Soporte y Ayuda**

### **Recursos de Ayuda**

1. **Documentación Completa**
   - README.md: Overview del plugin
   - INSTALL.md: Guía de instalación detallada
   - CONTRIBUTING.md: Guías para desarrolladores

2. **Soporte Técnico**
   - GitHub Issues: Reportar bugs
   - GitHub Discussions: Preguntas generales
   - Email: esreal@example.com

3. **Comunidad**
   - WordPress.org Forums
   - Stack Overflow (tag: wordpress-site-migration)

### **Información del Sistema**

Cuando reportes problemas, incluye:
- Versión de WordPress
- Versión de PHP
- Versión de MySQL
- Versión del plugin
- Mensajes de error
- Logs de debug

## 🎉 **¡Listo para Usar!**

Una vez instalado y configurado, el plugin estará disponible en:

**`Herramientas` → `Site Migration`**

¡Disfruta migrando sitios WordPress de forma fácil y segura! 🚀

---

## 📋 **Checklist de Instalación**

- [ ] Plugin descargado e instalado
- [ ] Plugin activado correctamente
- [ ] Requisitos del sistema verificados
- [ ] Configuración PHP ajustada (si es necesario)
- [ ] Permisos de archivos verificados
- [ ] Primera migración de prueba realizada
- [ ] Logs funcionando correctamente
- [ ] Backup del sitio realizado

**¡Tu plugin de migración está listo para usar!** ✨
