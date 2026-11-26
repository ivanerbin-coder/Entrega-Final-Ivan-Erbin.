# AutoMach — Marketplace de Vehículos

## Requisitos
- PHP 8.1+ con extensiones `pdo_mysql`, `fileinfo` y `mbstring`
- MySQL 8.0+ / MariaDB 10.6+
- Servidor web (Apache / Nginx o servidor embebido de PHP)

## Instalación rápida
1. Importa `database/schema.sql` en MySQL para crear la base de datos `automach`, tablas y datos iniciales.
2. Configura las variables de entorno `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` (o edita `config/db.php`).
3. Asegúrate de que `public/uploads/` tenga permisos de escritura para el usuario del servidor web.
4. Apunta el DocumentRoot a `public/` o ejecuta en desarrollo:
   ```bash
   php -S 127.0.0.1:8080 -t public
   ```
5. Usuarios de prueba (contraseña: `AutoMach2026!`):
   - `lucas@automach.com`
   - `camila@automach.com`
# Entrega-Final-Ivan-Erbin.
