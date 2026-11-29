<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/modelos/Categoria.php';
require_once __DIR__ . '/../src/modelos/Producto.php';

$perifericos = new Categoria("Periféricos");
$audio = new Categoria("Audio");

echo $perifericos->ObtenerNombre() . '<br>';
echo $audio->ObtenerNombre() . '<br> ----------------------------- <br>';

#$intento = new Producto(1, 'Mouse', new Categoria('Periféricos'), 499.00, 'texto', 25, 'img.png');

$mause = Producto::desdeArreglo([
    'id' => 1,
    'nombre' => 'Mouse',
    'categoria' => 'Periféricos',
    'precio' => 499.00,
    'descripcion' => 'texto',
    'stock' => 0,
    'imagen' => 'https://placehold.co/200x150?text=Mouse'
]);

echo $mause->ObtenerNombre().'(' . $mause->obtenerCategoria()->ObtenerNombre() . ') y cuesta '. $mause->obtenerPrecioFormateado() . '<br>';
echo $mause->estaDisponible() ? 'Existe producto' : 'Agotado' . '<br>';
?>