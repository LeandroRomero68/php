<?PHP

class Imagen
{

    public static function subirImagen($directorio, $datosArchivo): string
    {

        //le damos un nuevo nombre
        $og_name = (explode(".", $datosArchivo['name']));
        $extension = end($og_name);
        $filename = time() . ".$extension";


        $fileUpload = move_uploaded_file(
            $datosArchivo['tmp_name'],
            "$directorio/$filename"
        );


        if (!$fileUpload) {
            throw new Exception("No se pudo subir la imagen");
        } else {
            return $filename;
        }
    }


    public static function borrarImagen($archivo): bool
    {
        if (file_exists($archivo)) {
            if (is_file($archivo)) {
                if (unlink($archivo)) {
                    return true;
                } else {
                    throw new Exception("No se pudo eliminar la imagen: $archivo");
                }
            } else {
                throw new Exception("No se pudo eliminar: No es un archivo valido ($archivo)");
            }
        } else {
            return false; // No existe, no hay nada que borrar
        }
    }
}
