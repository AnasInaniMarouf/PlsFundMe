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
| admin@plsfundme.com | 123456 |
| anas@plsfundme.com | 123456 |

**phpMyAdmin** (los valores están en el archivo `.env`)

| Usuario | Contraseña |
|---|---|
| usuario | usuario |
| root | root |
