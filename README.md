# Trueque o Trato

Aplicación web de intercambio de servicios entre usuarios. La plataforma permite publicar ofertas de servicios a cambio de puntos, solicitar ofertas de otros usuarios y gestionar las solicitudes desde el perfil correspondiente.

## Tecnologías utilizadas

- **Backend:** PHP 8.2.
- **Plantillas:** Twig 3.
- **Base de datos:** MySQL 8.
- **Acceso a datos:** PDO.
- **Frontend:** HTML, CSS y JavaScript.
- **Dependencias PHP:** Composer, PHPMailer y Dompdf.
- **Entorno de desarrollo:** Docker y Docker Compose.
- **Correo electrónico de pruebas:** MailHog.

## Funcionalidades

### Usuarios
- Registro de nuevos usuarios.
- Inicio y cierre de sesión.
- Consulta y edición del perfil personal.
- Actualización de la fotografía de perfil.
- Consulta de servicios y ofertas disponibles.

### Ofertas
- Creación de ofertas asociadas a un servicio.
- Edición de puntos, tiempo estimado y descripción.
- Activación y desactivación de ofertas.
- Eliminación de ofertas propias.
- Consulta del detalle de cada oferta.

### Solicitudes
- Solicitud de ofertas de otros usuarios.
- Consulta de solicitudes recibidas y enviadas.
- Aceptación o rechazo de solicitudes por parte del profesional.
- Cancelación de solicitudes por parte del cliente.
- Finalización de solicitudes.

### Administración
- Panel de administración de usuarios.
- Consulta de registros pendientes de aprobación.
- Aprobación o rechazo de nuevos registros.
- Edición de datos, rol y saldo de usuarios.
- Eliminación de usuarios.

### Servicios adicionales
- Envío de correos electrónicos mediante PHPMailer.
- Generación de documentos PDF mediante Dompdf.
- Interfaz de correo de desarrollo mediante MailHog.

## Estructura del proyecto

La aplicación se encuentra dentro de la carpeta `Back/`.

```text
Back/
├── Controladores/       # Controladores de las páginas y operaciones
├── DAO/                 # Acceso a datos y consultas a MySQL
├── Helpers/             # Sesiones, validaciones y autenticación
├── Modelo/              # Clases del dominio
├── Plantillas/          # Plantillas Twig y plantillas de correo
├── Public/
│   ├── assets/
│   │   ├── css/         # Hojas de estilo
│   │   └── js/          # JavaScript del frontend
│   ├── upload/           # Archivos subidos (imágenes y PDF)
│   └── index.php         # Punto de entrada de la aplicación
├── Router/              # Enrutador de la aplicación
├── Services/            # Servicios de correo y generación de PDF
├── .configuracion/      # Configuración de Apache y Xdebug
├── composer.json        # Dependencias y autoload de Composer
├── Dockerfile           # Imagen PHP con Apache
└── docker-compose.yml   # Servicios web, MySQL y MailHog
```

## Requisitos

- Docker.
- Docker Compose (incluido en Docker Desktop).
- Git, si se desea clonar el repositorio.

## Instalación y puesta en marcha

1. Clona o descarga el proyecto.
2. Abre una terminal en la carpeta `Back/`.
3. Revisa el archivo `.env` y configura las variables de conexión de MySQL.
4. Construye e inicia los contenedores:

   ```bash
   docker compose up -d --build
   ```

5. Accede a la aplicación desde:

   [http://localhost](http://localhost)

6. Para consultar los correos generados durante el desarrollo, abre:

   [http://localhost:8025](http://localhost:8025)

Los servicios definidos en `docker-compose.yml` son:

| Servicio | Función | Puerto |
|---|---|---:|
| `web` | PHP 8.2 con Apache | 80 |
| `db` | MySQL 8 | 3306 |
| `mailhog` | Servidor SMTP de pruebas | 1025 |
| `mailhog` | Interfaz web de MailHog | 8025 |

Para detener los contenedores:

```bash
docker compose down
```

Para detenerlos y eliminar también el volumen de datos de MySQL:

```bash
docker compose down -v
```

**Atención:** el segundo comando elimina los datos almacenados en el volumen de la base de datos.

## Configuración de la base de datos

La conexión se configura mediante variables de entorno que consume `DAO/ConexionDB.php`:

| Variable | Descripción |
|---|---|
| `MYSQL_HOST` | Host del servidor MySQL dentro de Docker |
| `MYSQL_DATABASE` | Nombre de la base de datos |
| `MYSQL_USER` | Usuario de la aplicación |
| `MYSQL_PASSWORD` | Contraseña del usuario de la aplicación |
| `MYSQL_ROOT_PASSWORD` | Contraseña de root de MySQL |

El repositorio incluye la configuración del contenedor MySQL, pero **no se ha localizado un archivo SQL de creación o carga de tablas en el proyecto**. Por tanto, antes de utilizar la aplicación es necesario disponer de la estructura de base de datos y sus datos iniciales. Si tienes un volcado `.sql`, impórtalo en el servicio MySQL antes de probar las funcionalidades.

## Rutas principales

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/` | Página de inicio |
| GET | `/quienessomos` | Información sobre el proyecto |
| GET / POST | `/login` | Inicio de sesión |
| GET | `/cerrarsesion` | Cierre de sesión |
| GET / POST | `/verperfil` | Consulta y edición del perfil |
| GET | `/servicios` | Listado de servicios |
| GET | `/servicio/{id}` | Ofertas de un servicio |
| GET | `/oferta/{id}` | Detalle de una oferta |
| GET | `/ofertas` | Gestión de ofertas propias |
| POST | `/misOfertas/crear` | Creación de una oferta |
| GET | `/api/misSolicitudes` | Consulta de solicitudes |
| POST | `/api/solicitud` | Envío de una solicitud |
| GET | `/adminUsers` | Panel de administración |

La aplicación también dispone de rutas POST para editar, activar, desactivar y eliminar ofertas, gestionar solicitudes y administrar usuarios. Las rutas están definidas en `Public/index.php`.

## Dependencias PHP

Las dependencias se encuentran declaradas en `composer.json`:

- `twig/twig`: generación de vistas mediante plantillas.
- `phpmailer/phpmailer`: envío de correos electrónicos.
- `dompdf/dompdf`: generación de documentos PDF.

Si necesitas instalar las dependencias desde el directorio `Back/`, ejecuta:

```bash
composer install
```

## Seguridad y configuración

- No publiques el archivo `.env` con contraseñas reales.
- Cambia las credenciales de ejemplo antes de desplegar el proyecto.
- No subas al repositorio archivos privados, contraseñas, documentos PDF o imágenes de usuarios reales.
- Para un entorno de producción, configura correctamente HTTPS, credenciales SMTP y permisos de los directorios de archivos subidos.
- Las credenciales incluidas en un entorno de desarrollo no deben reutilizarse en producción.

## Estado del proyecto

Proyecto web desarrollado con PHP, Twig, MySQL y JavaScript. La estructura separa las responsabilidades entre controladores, modelos, DAO, servicios y vistas.
