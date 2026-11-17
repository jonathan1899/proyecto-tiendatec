<!DOCTYPE html>
<htm lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Tienda tec - Agregar Producto</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Bienvenido a Tienda tec</h1>
            <nav>
                <a href="index.php">Inicio</a>
                <a href="productos.php">Catalogo</a>
                <a href="contacto.php">Contacto</a>
            </nav>
        </header>

        <main>
            <section>
                <h2>Agregar Nuevo Producto</h2>
                <form action="#" method="post">
                    <div class="campo">
                        <label for="nombre">Nombre del producto:</label>
                        <input type="text" name="nombre" id="nombre" required>
                    </div>
                    <br>
                    <div class="campo">
                        <label for="categoria">categoria:</label>
                        <input type="text" name="categoria" id="categoria" required>
                    </div>
                    <br>
                    <div class="campo
                        <label for="precio">precio:</label>
                        <input type="number" name="precio" id="precio" step="0.01" required>
                    </div>
                    <br>
                    <div class="campo">
                        <label for="stock">stock:</label>
                        <input type="number" name="stock" id="stock" min="0" max="999" required aria-describedby="ayudaStock">
                        <p class="ayuda-campo" id="ayudaStock">Piezas disponibles, entre 0 y 999</p>
                        <p class="error-campo" id="errorStock">Escribe un numero entero entre 0 y 999</p>
                    </div>
                    <br>
                    <button type="submit" class="boton-agregar">Agregar Producto</button>
                    
                </form>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 Tienda tec. Todos los derechos reservados.</p>
        </footer>
    </body>
</html>