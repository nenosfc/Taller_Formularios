<?php
   if ( isset($_GET['termino_busqueda'])){
       $termino ="Ningun termino introducido";
       $_GET=$termino;
        $termino = htmlspecialchars($termino);
    echo "Este es el resultado de la busqueda [termino_busqueda]"; ;
}
    ?>
