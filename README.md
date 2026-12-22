# CRUD de Clientes (PHP + MySQL)

Proyecto demo de EstudioTes en **PHP + MySQL**: lista, agrega, edita,
elimina y busca clientes. Conexión con PDO y consultas preparadas
(protección contra inyección SQL), salida escapada con `htmlspecialchars`.

## Cómo correrlo (servidor local)
1. Instala XAMPP (apachefriends.org) y arranca **Apache** y **MySQL**.
2. Copia esta carpeta a `C:\xampp\htdocs\demo-php-crud\`.
3. Importa `base_datos.sql` en phpMyAdmin (http://localhost/phpmyadmin)
   o por consola: `mysql -u root -p < base_datos.sql`.
4. Abre http://localhost/demo-php-crud/ en tu navegador.
5. Si tu MySQL tiene contraseña, ponla en `conexion.php`.

## Archivos
- `index.php` — CRUD completo (crear, leer, actualizar, eliminar, buscar).
- `conexion.php` — conexión PDO a MySQL.
- `base_datos.sql` — crea la base `estudiotes_crud`, la tabla `clientes`
  y 3 clientes de ejemplo.

## Estado
⚠ Código completo, pero **no ejecutado aquí**: esta máquina no tiene
PHP ni MySQL instalados (verificado 2026-12-14). Listo para tu XAMPP.


- `captura.png` — captura del código (no es pantalla ejecutada; agregado 2026-12-14).


---

**Autor:** Juan Testela García · [EstudioTes](https://estudiotes.testelajuan12-2.workers.dev) · [CV](https://cv-juan-testela.testelajuan12-2.workers.dev/) · [GitHub](https://github.com/Juan5446)
