 # ReparaClick - Sistema de Gestión de Citas para Reparación de Computadoras

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Status](https://img.shields.io/badge/status-active-brightgreen.svg)

## 📋 Descripción

ReparaClick es una plataforma web integral para gestionar citas y trabajos de reparación de computadoras, laptops, móviles y más. Permite a los clientes agendar citas en línea, consultar el estado de sus servicios, y a los administradores gestionar todas las citas y trabajos de forma eficiente.

## ✨ Características Principales

### Para Clientes
- **Agendar Citas**: Interfaz sencilla para reservar citas con selección de fecha, hora y tipo de servicio
- **Consultar Citas**: Buscar el estado de citas agendadas usando email y teléfono
- **Galería de Trabajos**: Visualizar proyectos completados anteriormente
- **Información de Servicios**: Descripción de servicios ofrecidos (reparación de laptops, PC, móviles, etc.)
- **Estados de Citas**: Seguimiento en tiempo real (pendiente, confirmada, completada, cancelada)

### Para Administradores
- **Panel de Control**: Dashboard con estadísticas generales (total de citas, pendientes, trabajos publicados)
- **Gestión de Citas**: 
  - Ver todas las citas con filtros por estado
  - Confirmar, completar o cancelar citas
  - Buscar citas por nombre, email o teléfono
  - Eliminar registros
- **Gestión de Trabajos**:
  - Agregar nuevos trabajos con imágenes
  - Categorizar trabajos
  - Activar/desactivar visualización de trabajos
  - Eliminar trabajos

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 7+
- **Base de Datos**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript Vanilla
- **Servidor**: Apache/Nginx con soporte PHP

## 📦 Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)
- Extensión PDO para MySQL habilitada

## 🚀 Instalación

### 1. Clonar el Repositorio
```bash
git clone https://github.com/NinaDani/MotoTransporte-Escolar.git
cd reparaclick
```

### 2. Crear la Base de Datos

Ejecutar el siguiente script SQL para crear la estructura:

```sql
CREATE DATABASE reparaclick_db;
USE reparaclick_db;

-- Tabla de Usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Citas
CREATE TABLE citas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    tipo_servicio VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estado ENUM('pendiente', 'confirmada', 'completada', 'cancelada') DEFAULT 'pendiente',
    garantia INT DEFAULT 30,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Trabajos
CREATE TABLE trabajos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    imagen VARCHAR(255),
    categoria VARCHAR(100),
    fecha_trabajo DATE,
    activo BOOLEAN DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar usuario admin por defecto
INSERT INTO usuarios (usuario, password) VALUES ('admin', '123');
```

### 3. Configurar la Conexión a Base de Datos

Editar el archivo `config.php`:

```php
$servername = "localhost";
$username = "root";          // Tu usuario MySQL
$password = "";              // Tu contraseña MySQL
$dbname = "reparaclick_db";
```

### 4. Crear Carpeta de Imágenes

```bash
mkdir images
chmod 755 images
```

### 5. Configurar en Servidor Web

- Coloca los archivos en la carpeta raíz de tu servidor web
- Asegúrate de que PHP esté habilitado
- Reinicia el servidor web

## 📁 Estructura de Archivos

```
reparaclick/
├── index.php                 # Página principal y gestión de citas para clientes
├── config.php                # Configuración de base de datos
├── admin/
│   ├── index.php            # Dashboard de administrador
│   ├── citas.php            # Gestión completa de citas
│   ├── trabajos.php         # Gestión de trabajos
│   ├── login.php            # Página de login
│   └── logout.php           # Script de logout
├── images/                  # Carpeta para imágenes de trabajos
└── README.md               # Este archivo
```

## 🔐 Credenciales de Acceso

### Administrador (por defecto)
- **Usuario**: admin
- **Contraseña**: 123

⚠️ **IMPORTANTE**: Cambiar estas credenciales en producción

## 💻 Uso del Sistema

### Como Cliente

1. Acceder a `index.php`
2. Hacer scroll hasta la sección "Gestión de Citas"
3. Seleccionar entre:
   - **Agendar Nueva Cita**: Completar formulario con datos personales, fecha, hora y tipo de servicio
   - **Consultar Mi Cita**: Ingresar email y teléfono para ver el estado

### Como Administrador

1. Acceder a `admin/login.php`
2. Ingresar credenciales (admin / 123)
3. Desde el panel:
   - **Dashboard**: Ver estadísticas generales
   - **Gestionar Citas**: Administrar todas las citas del sistema
   - **Gestionar Trabajos**: Publicar y gestionar trabajos completados

## 🎨 Personalización

### Cambiar Colores
Los colores principales se encuentran en los estilos CSS. Buscar:
- `#667eea` - Color primario (morado)
- `#764ba2` - Color secundario
- `#ff6b6b` - Color de botones

### Modificar Servicios
Editar la lista de servicios en `index.php` (sección "Nuestros Servicios")

### Agregar Garantía de Trabajos
La garantía por defecto es de 30 días. Modificar en la tabla `citas` o en el adminisador

## 🔒 Seguridad

- Todas las entradas se validan y limpian con `limpiar_datos()`
- Se usa `htmlspecialchars()` para prevenir XSS
- Las contraseñas se pueden almacenar con hash `password_hash()`
- Sesiones protegidas con verificación en cada acción del admin

## 🐛 Solución de Problemas

### "Error de conexión: SQLSTATE..."
- Verificar que MySQL esté ejecutándose
- Confirmar credenciales en `config.php`
- Verificar que la base de datos exista

### Las imágenes no se cargan
- Verificar que la carpeta `images/` existe y tiene permisos de escritura (755)
- Confirmar que los archivos de imagen tienen la extensión correcta (.jpg, .png, .gif)

### Sesión no persiste
- Verificar que las sesiones de PHP están habilitadas
- Revisar permisos de carpeta `/tmp` (si en Linux)

## 📝 Validaciones Implementadas

- Evitar citas duplicadas a la misma hora
- Validación de formato de email
- Fechas no pueden ser anteriores a hoy
- Límite de caracteres en campos de texto
- Validación de tipos de archivos para imágenes

## 🔄 Estados de Citas

| Estado | Descripción |
|--------|------------|
| **Pendiente** | Cita creada, esperando confirmación del admin |
| **Confirmada** | Admin confirmó la cita, cliente debe asistir |
| **Completada** | Servicio finalizado, dispositivo listo |
| **Cancelada** | Cita cancelada por cliente o admin |

## 📞 Funcionalidades de Contacto

- Información de cita enviada al cliente por email (estructura lista para implementar)
- Teléfono del cliente almacenado para contacto directo
- Descripción del problema para diagnóstico previo

## 🚀 Mejoras Futuras

- [ ] Envío automático de emails de confirmación
- [ ] SMS de recordatorio de citas
- [ ] Sistema de calificación de servicios
- [ ] Reportes y estadísticas avanzadas
- [ ] App móvil
- [ ] Integración con pasarela de pagos
- [ ] Autenticación de dos factores
- [ ] Sistema de notificaciones en tiempo real

## 📄 Licencia

Este proyecto está bajo licencia MIT. Ver archivo `LICENSE` para más detalles.

## 👤 Autor

**NinaDani**
- GitHub: [@NinaDani](https://github.com/NinaDani)

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Para cambios importantes:
1. Fork el repositorio
2. Crear rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abrir un Pull Request

## ⚠️ Notas Importantes

- Este sistema está diseñado para ser deployado en un servidor local o privado
- En producción, usar variables de entorno para credenciales sensibles
- Implementar HTTPS obligatoriamente en producción
- Realizar backups regulares de la base de datos
- Cambiar las credenciales de admin antes de poner en producción
- Configurar límites de rate limiting para formularios

## 📧 Soporte

Para reportar bugs o solicitar features, abrir un issue en el repositorio.

---

**Última actualización**: Octubre 2025
**Versión**: 1.0.0