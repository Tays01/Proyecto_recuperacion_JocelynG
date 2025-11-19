# Generador de Frases Motivadoras

Aplicación web completa para gestionar frases motivadoras con operaciones CRUD, desarrollada con PHP, MySQL, HTML, CSS, JavaScript y Bootstrap.

## 📋 Características

- ✅ **CRUD Completo**: Crear, Leer, Actualizar y Eliminar frases motivadoras
- ✅ **Validación**: Validación tanto en frontend (JavaScript) como en backend (PHP)
- ✅ **Diseño Responsivo**: Interfaz adaptativa usando Bootstrap 5
- ✅ **Seguridad**: Uso de PDO con consultas preparadas para prevenir inyección SQL
- ✅ **Búsqueda y Filtros**: Búsqueda por texto y filtrado por categoría
- ✅ **Interfaz Moderna**: Diseño atractivo con animaciones y efectos visuales

## 🛠️ Requisitos

- **PHP**: Versión 7.4 o superior (recomendado PHP 8.0+)
- **MySQL**: Versión 5.7 o superior (o MariaDB 10.2+)
- **Servidor Web**: Apache o Nginx
- **XAMPP/MAMP/WAMP**: Para desarrollo local (opcional pero recomendado)

## 📦 Instalación

### Paso 1: Clonar o descargar el proyecto

Si tienes el proyecto en un repositorio:
```bash
git clone [url-del-repositorio]
cd Proyecto_recuperacion
```

O simplemente coloca los archivos en tu directorio de servidor web (por ejemplo, `htdocs` en XAMPP).

### Paso 2: Configurar la base de datos

1. **Iniciar MySQL**:
   - Si usas XAMPP: Inicia el servicio MySQL desde el panel de control
   - Si usas MAMP: Inicia MySQL desde las preferencias
   - Si usas MySQL directamente: Asegúrate de que el servicio esté corriendo

2. **Crear la base de datos**:
   
   Opción A - Usando phpMyAdmin:
   - Abre phpMyAdmin (generalmente en `http://localhost/phpmyadmin`)
   - Importa el archivo `sql/database.sql`
   - O ejecuta manualmente el contenido del archivo SQL

   Opción B - Usando línea de comandos:
   ```bash
   mysql -u root -p < sql/database.sql
   ```
   
   Opción C - Ejecutar manualmente:
   - Abre MySQL Workbench o cualquier cliente MySQL
   - Ejecuta el contenido del archivo `sql/database.sql`

### Paso 3: Configurar la conexión a la base de datos

Edita el archivo `config/database.php` y ajusta las credenciales según tu configuración:

```php
define('DB_HOST', 'localhost');      // Host de MySQL
define('DB_NAME', 'frases_motivadoras');  // Nombre de la base de datos
define('DB_USER', 'root');           // Usuario de MySQL
define('DB_PASS', '');               // Contraseña de MySQL (vacía por defecto en XAMPP)
```

**Nota**: Si usas XAMPP, las credenciales por defecto suelen ser:
- Usuario: `root`
- Contraseña: (vacía)

### Paso 4: Iniciar el servidor

**Con XAMPP:**
1. Abre el panel de control de XAMPP
2. Inicia Apache y MySQL
3. Accede a la aplicación en: `http://localhost/Proyecto_recuperacion`

**Con MAMP:**
1. Abre MAMP
2. Inicia los servidores
3. Accede a la aplicación en: `http://localhost:8888/Proyecto_recuperacion` (o el puerto configurado)

**Con servidor PHP integrado:**
```bash
php -S localhost:8000
```
Luego accede a: `http://localhost:8000`

## 📁 Estructura del Proyecto

```
Proyecto_recuperacion/
│
├── api/                    # Endpoints API para operaciones CRUD
│   ├── get_frases.php     # Obtener todas las frases
│   ├── create_frase.php   # Crear nueva frase
│   ├── update_frase.php   # Actualizar frase existente
│   └── delete_frase.php   # Eliminar frase
│
├── config/                 # Configuración
│   └── database.php       # Conexión a la base de datos
│
├── css/                    # Estilos
│   └── style.css          # Estilos personalizados
│
├── js/                     # JavaScript
│   └── main.js            # Lógica principal de la aplicación
│
├── sql/                    # Scripts SQL
│   └── database.sql       # Script de creación de base de datos
│
├── index.php              # Página principal
└── README.md              # Este archivo
```

## 🗄️ Estructura de la Base de Datos

### Tabla: `frases_motivadoras`

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | INT (AUTO_INCREMENT) | Identificador único |
| `frase` | TEXT | Contenido de la frase |
| `autor` | VARCHAR(100) | Nombre del autor (por defecto: "Anónimo") |
| `categoria` | VARCHAR(50) | Categoría de la frase (por defecto: "General") |
| `fecha_creacion` | TIMESTAMP | Fecha de creación |
| `fecha_actualizacion` | TIMESTAMP | Fecha de última actualización |

### Categorías disponibles:
- General
- Motivación
- Trabajo
- Vida
- Éxito
- Sueños
- Perseverancia

## 🚀 Uso de la Aplicación

1. **Ver frases**: Al cargar la página, se muestran todas las frases disponibles
2. **Crear frase**: Haz clic en "Nueva Frase", completa el formulario y guarda
3. **Editar frase**: Haz clic en "Editar" en cualquier tarjeta de frase
4. **Eliminar frase**: Haz clic en "Eliminar" y confirma la acción
5. **Buscar**: Usa el campo de búsqueda para filtrar por texto
6. **Filtrar por categoría**: Selecciona una categoría del menú desplegable

## 🔒 Seguridad

- ✅ Uso de PDO con consultas preparadas (previene inyección SQL)
- ✅ Validación de datos en frontend y backend
- ✅ Escape de HTML para prevenir XSS
- ✅ Validación de métodos HTTP
- ✅ Manejo de errores sin exponer información sensible

## 🐛 Solución de Problemas

### Error de conexión a la base de datos
- Verifica que MySQL esté corriendo
- Revisa las credenciales en `config/database.php`
- Asegúrate de que la base de datos existe

### Página en blanco
- Verifica los logs de error de PHP
- Asegúrate de que PHP está configurado correctamente
- Revisa los permisos de los archivos

### Las frases no se cargan
- Abre la consola del navegador (F12) para ver errores
- Verifica que la ruta `api/get_frases.php` sea accesible
- Revisa que la base de datos tenga datos

## 📝 Notas de Desarrollo

- El proyecto usa Bootstrap 5.3.0 desde CDN
- No se requieren dependencias adicionales (Composer no es necesario)
- Compatible con PHP 7.4+ y MySQL 5.7+
- Diseño completamente responsivo

## 👨‍💻 Tecnologías Utilizadas

- **Backend**: PHP 7.4+ con PDO
- **Base de Datos**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework CSS**: Bootstrap 5.3.0
- **Iconos**: Bootstrap Icons

## 📄 Licencia

Este proyecto es de código abierto y está disponible para uso educativo.

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Por favor:
1. Fork el proyecto
2. Crea una rama para tu feature
3. Commit tus cambios
4. Push a la rama
5. Abre un Pull Request

---

**Desarrollado con ❤️ para el aprendizaje y la motivación**

