# Formulario con base de datos (PHP + MySQL)

Formulario "Encuéntranos" que guarda nombre, celular y correo en una tabla MySQL.

## Qué demuestra
- Formulario HTML con validación en el navegador y también en el servidor.
- PHP con `mysqli` y **consultas preparadas** (protegen contra inyección SQL).
- Credenciales fuera del código (`config.php`, ignorado por Git).
- Errores registrados en el log del servidor, sin mostrarle detalles al visitante.

## Cómo ejecutarlo
1. Crea la base de datos y la tabla: `mysql -u root -p < database.sql`
2. Copia `formulario/config.example.php` como `formulario/config.php` y pon tu usuario y contraseña.
3. Desde la carpeta `formulario`, inicia el servidor: `php -S localhost:8000`
4. Abre `http://localhost:8000/index_formulario.html`

## Estructura
```
formulario/
├── index_formulario.html     formulario
├── guardar.php               valida y guarda
├── formulario_exitoso.html   página de confirmación
├── style.css
└── config.example.php        plantilla de configuración
database.sql                  esquema de la tabla
```
