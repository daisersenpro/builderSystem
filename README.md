# 🚀 Landing Page Builder

Un sistema completo para crear y gestionar páginas de aterrizaje (landing pages) de forma visual y eficiente.

## 📋 Características

- **Editor de código visual** con CodeMirror
- **Sistema de módulos arrastrables** (GRID SYSTEM)
- **Vista previa en tiempo real**
- **API RESTful completa**
- **Sistema de autenticación JWT**
- **Gestión de categorías y módulos**
- **Editor HTML, CSS y JavaScript**
- **Sistema de plugins personalizables**

## 🛠️ Tecnologías Utilizadas

### Backend
- **PHP 8.0+** con arquitectura MVC
- **MySQL/MariaDB** como base de datos
- **PDO** para conexiones de base de datos
- **JWT** para autenticación
- **CURL** para comunicación con API

### Frontend
- **Bootstrap 5** para UI responsiva
- **jQuery** para interactividad
- **CodeMirror** para editor de código
- **SweetAlert** para notificaciones
- **Toastr** para mensajes
- **HTML2Canvas** para capturas

## 📁 Estructura del Proyecto

```
builder/
├── api/                    # API RESTful
│   ├── controllers/        # Controladores de la API
│   ├── models/            # Modelos de datos
│   └── routes/            # Rutas y servicios
├── web/                   # Frontend
│   ├── controllers/       # Controladores del frontend
│   ├── views/            # Vistas y templates
│   │   ├── assets/       # CSS, JS, imágenes
│   │   ├── pages/        # Páginas del sistema
│   │   └── modules/      # Módulos reutilizables
│   └── config/           # Configuración
└── builder.sql           # Esquema de base de datos
```

## 🚀 Instalación

### Requisitos
- **XAMPP/WAMP** (PHP 8.0+, MySQL 5.7+)
- **Navegador web** moderno

### Pasos de instalación

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/daisersenpro/builderSystem.git
   ```

2. **Configurar XAMPP**
   - Copiar la carpeta `builder` a `htdocs/`
   - Iniciar Apache y MySQL

3. **Crear la base de datos**
   - Abrir phpMyAdmin
   - Crear base de datos llamada `builder`
   - Importar el archivo `builder.sql`

4. **Configurar la conexión**
   - Editar `web/config/database.php`
   - Ajustar credenciales si es necesario

5. **Acceder al sistema**
   - Abrir navegador en `http://localhost/builder/web/`
   - Login: `admin@builder.com`

## 📖 Uso del Sistema

### 1. Dashboard Principal
- Ver todas las landing pages creadas
- Acceder al editor de código
- Gestionar configuraciones

### 2. Editor de Código
- **HTML Editor**: Escribir código HTML
- **CSS Editor**: Estilos personalizados
- **JavaScript Editor**: Funcionalidades dinámicas
- **Vista Previa**: Ver resultado en tiempo real

### 3. GRID SYSTEM
- Activar el sistema de módulos arrastrables
- Categorías disponibles:
  - **CONTENEDORES**: Container, Container Fluid
  - **COLUMNAS**: 12, 6+6, 4+4+4, etc.
  - **FLEX**: Start, Center, End, Between
  - **ELEMENTOS**: Title, Paragraph, Button, etc.
  - **NAVEGACIÓN**: Nav Horizontal
  - **TARJETAS**: Card
  - **FORMULARIOS**: Form

### 4. Crear Nueva Landing Page
1. Hacer clic en "Nueva Landing"
2. Configurar metadatos (título, descripción, etc.)
3. Usar el editor de código o GRID SYSTEM
4. Guardar y previsualizar

## 🔧 Configuración

### Base de Datos
El sistema incluye las siguientes tablas:
- `admins` - Usuarios administradores
- `categories` - Categorías de módulos
- `modules` - Módulos disponibles
- `landings` - Páginas creadas
- `codes` - Códigos guardados
- `grids` - Sistema de grillas

### API Endpoints
- `GET /api/categories` - Obtener categorías
- `GET /api/modules` - Obtener módulos
- `POST /api/landings` - Crear landing page
- `PUT /api/landings/{id}` - Actualizar landing
- `DELETE /api/landings/{id}` - Eliminar landing

## 🎯 Funcionalidades Principales

### Editor Visual
- **Drag & Drop**: Arrastrar módulos para construir páginas
- **Vista Previa**: Ver cambios en tiempo real
- **Autoguardado**: Guardado automático del progreso
- **Sintaxis Highlighting**: Resaltado de código

### Gestión de Contenido
- **Metadatos SEO**: Título, descripción, keywords
- **Open Graph**: Metadatos para redes sociales
- **Twitter Cards**: Metadatos para Twitter
- **Plugins**: Carga de librerías externas

### Sistema de Usuarios
- **Autenticación JWT**: Login seguro
- **Gestión de sesiones**: Control de acceso
- **Perfiles de usuario**: Administradores

## 🐛 Solución de Problemas

### Error de conexión a base de datos
- Verificar que MySQL esté ejecutándose
- Comprobar credenciales en `database.php`
- Verificar que la base de datos `builder` existe

### Módulos no aparecen en GRID SYSTEM
- Verificar que las tablas `categories` y `modules` tengan datos
- Ejecutar el script de adaptación de base de datos

### Errores de PHP
- Verificar versión de PHP (8.0+)
- Revisar logs de error en XAMPP

## 📝 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👨‍💻 Autor

**Daisersen Pro**
- GitHub: [@daisersenpro](https://github.com/daisersenpro)

## 🤝 Contribuciones

Las contribuciones son bienvenidas. Por favor:

1. Fork el proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📞 Soporte

Si tienes problemas o preguntas:
- Abre un [Issue](https://github.com/daisersenpro/builderSystem/issues)
- Contacta al autor

---

⭐ **¡Si te gusta el proyecto, no olvides darle una estrella!** ⭐
