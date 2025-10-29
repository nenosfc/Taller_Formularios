<?php

if (isset($_POST['nombre_contacto'], $_POST['correo_contacto'], $_POST['mensaje_contacto'])) {
    $nombre = $_POST['nombre_contacto'];
    $correo = $_POST['correo_contacto'];
    $mensaje = $_POST['mensaje_contacto'];
    $nombre = htmlspecialchars($nombre);
    $correo = htmlspecialchars($correo);
    $mensaje = htmlspecialchars($mensaje);
    echo "Gracias por contactarnos! [nombre Recibido ]([correo Recibido ]). Lo procesaremos pronto!!";
}

?>
