<?php
namespace App\Controllers;

use App\Models\Producto;
use Exception;

class ProductoController
{
    public function store()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $precio = trim($_POST['precio'] ?? '');
            $imagen = null;

            // Validación
            $errores = [];
            if (empty($nombre)) {
                $errores[] = "El nombre es obligatorio.";
            }
            if (!is_numeric($precio) || $precio <= 0) {
                $errores[] = "El precio debe ser un número mayor a 0.";
            }

            if (!empty($errores)) {
                $_SESSION['error'] = implode("<br>", $errores);
                header("Location: /productos/create");
                exit;
            }

            // Procesar imagen si se sube
            if (!empty($_FILES['imagen']['name'])) {
                $directorio = __DIR__ . "/../../public/uploads/";
                
                // Crear carpeta si no existe
                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }

                $nombreImagen = time() . "_" . basename($_FILES["imagen"]["name"]);
                $rutaDestino = $directorio . $nombreImagen;

                if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
                    $imagen = $nombreImagen;
                } else {
                    $_SESSION['error'] = "Error al subir la imagen.";
                    header("Location: /productos/create");
                    exit;
                }
            }

            // Guardar en BD
            $producto = new Producto();
            $producto->nombre = $nombre;
            $producto->precio = $precio;
            $producto->imagen = $imagen;

            if ($producto->save()) {
                $_SESSION['success'] = "Producto agregado con éxito.";
            } else {
                $_SESSION['error'] = "Error al guardar el producto.";
            }

            header("Location: /productos");
            exit;
        }
    }

    public function update($id)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $precio = trim($_POST['precio'] ?? '');
            $imagen = null;

            // Validación
            $errores = [];
            if (empty($nombre)) {
                $errores[] = "El nombre es obligatorio.";
            }
            if (!is_numeric($precio) || $precio <= 0) {
                $errores[] = "El precio debe ser un número mayor a 0.";
            }

            if (!empty($errores)) {
                $_SESSION['error'] = implode("<br>", $errores);
                header("Location: /productos/edit/" . $id);
                exit;
            }

            // Procesar imagen si se sube
            if (!empty($_FILES['imagen']['name'])) {
                $directorio = __DIR__ . "/../../public/uploads/";

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }

                $nombreImagen = time() . "_" . basename($_FILES["imagen"]["name"]);
                $rutaDestino = $directorio . $nombreImagen;

                if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
                    $imagen = $nombreImagen;
                }
            }

            // Actualizar en BD
            $producto = Producto::find($id);
            $producto->nombre = $nombre;
            $producto->precio = $precio;
            if ($imagen) {
                $producto->imagen = $imagen;
            }

            if ($producto->save()) {
                $_SESSION['success'] = "Producto actualizado con éxito.";
            } else {
                $_SESSION['error'] = "Error al actualizar el producto.";
            }

            header("Location: /productos");
            exit;
        }
    }
}

