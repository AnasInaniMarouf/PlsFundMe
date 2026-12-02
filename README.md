# plsfundme (versión simple)

Web de donaciones (tipo GoFundMe): se puede donar a personas o a empresas y crear tus propias campañas.
**PHP puro + MariaDB + phpMyAdmin**, todo con Docker.

## Requisitos
Solo **Docker Desktop**.

## Cómo arrancarlo
```bash
docker-compose up -d --build
```
Espera unos segundos (la primera vez MariaDB tarda un poco) y abre:

| Servicio | URL |
|---|---|
| Web | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |

Para parar: `docker-compose down` (los datos se conservan).
Para empezar de cero (borra datos): `docker-compose down -v`

## Credenciales de prueba

**Web (login)**

| Email | Contraseña |
|---|---|
| admin@plsfundme.com | admin123 |
| laura@plsfundme.com | admin123 |

**phpMyAdmin** (los valores están en el archivo `.env`)

| Usuario | Contraseña |
|---|---|
| plsuser | plspass_123 |
| root | root_segura_123 |

## Archivos
```
.env                  credenciales (las lee docker-compose)
docker-compose.yml    3 servicios: db, web, phpmyadmin
Dockerfile            imagen de la web (php:8.2-apache + pdo_mysql)
db/init.sql           tablas y datos de ejemplo
src/
  includes/config.php   sesión + conexión a la BD + funciones auxiliares
  includes/header.php   cabecera y menú
  includes/footer.php   pie de página
  index.php             inicio (portada, total y carrusel)
  listado.php           personas y empresas (?tipo=persona / ?tipo=empresa)
  campaña.php           detalle de una campaña + donar
  sobre-nosotros.php    página informativa
  registro.php  login.php  logout.php     sistema de login
  mis-campañas.php      área privada: lista (Read)
  formulario.php        área privada: crear y editar (Create / Update)
  borrar.php            área privada: borrar (Delete)
  css/estilos.css  js/app.js
```
