# BitBase

Tienda de componentes informáticos hecha con PHP, MySQL y JavaScript. El catálogo inicial contiene 6 categorías y 12 productos de ejemplo. Las categorías y los productos se crean editando el SQL. Las imágenes incluidas son ilustrativas.

## Puesta en marcha

1. Comprueba que tienes PHP 8.2 o posterior con las extensiones `pdo_mysql` y `mbstring`, y un servidor MySQL 8 en ejecución.
2. Abre [base_datos.sql](base_datos.sql) en MySQL Workbench y ejecútalo una vez. El script crea la base `bitbase`, las tablas y el catálogo. También puedes importarlo desde la consola de MySQL. Escribe la ruta completa si ejecutas el comando desde otra carpeta.

   ```sql
   SOURCE base_datos.sql
   ```

3. Ajusta la conexión local en [app/config.php](app/config.php) o mediante las variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASS`. Los valores iniciales son `127.0.0.1:3306`, base `bitbase` y usuario local `root` con contraseña vacía. Usa los datos de tu instalación.
4. Desde esta carpeta, inicia el servidor de desarrollo y abre [http://127.0.0.1:8000](http://127.0.0.1:8000).

   ```sh
   php -S 127.0.0.1:8000 -t public
   ```

   Si usas Apache, configura `public/` como la raíz web del proyecto.

## Cómo probar la tienda

1. Escribe `ram` en el buscador. Aparecen sugerencias mientras escribes. Entra en una ficha desde las sugerencias y vuelve al inicio para ver las recomendaciones.
2. Abre la ficha de **Nexo Air M2** y añade su única unidad al carrito. Puedes hacerlo antes de registrarte. Cierra el navegador y vuelve a abrirlo con el mismo perfil para comprobar que el carrito sigue ahí.
3. Crea una cuenta desde el carrito y confirma el pedido. En **Mis pedidos** verás la fecha, los productos, las cantidades y el total. Al volver a la categoría de ratones, **Nexo Air M2** aparecerá como agotado.
4. Cierra sesión y accede de nuevo con el mismo correo para consultar el pedido.

## Cómo funciona

- **Cuenta.** PHP conserva la identidad del cliente en la sesión. MySQL guarda el hash de la contraseña y cada cliente ve sus propios pedidos.
- **Carrito.** La cookie `bitbase_carrito` guarda los identificadores y cantidades durante 30 días. PHP obtiene los precios y las existencias desde MySQL.
- **Pedido.** PHP abre una transacción y bloquea las filas de los productos con `SELECT ... FOR UPDATE`. Comprueba el stock, guarda el pedido y descuenta las unidades. Si falla una operación, revierte la transacción y conserva el carrito. Cada línea guarda el nombre y el precio del momento de la compra.
- **Búsqueda.** A partir de dos caracteres, `buscador.js` espera 300 ms tras escribir y consulta `buscar.php` con `fetch`. El servidor devuelve hasta seis sugerencias en JSON. El formulario también permite abrir todos los resultados.
- **Recomendaciones.** La cookie `bitbase_busquedas` guarda hasta cinco categorías, ordenadas por la búsqueda más reciente. En cada consulta con coincidencias usa la categoría del primer resultado. La portada recomienda productos disponibles de esas categorías.
