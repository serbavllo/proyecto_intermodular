<?php

include "bitmap.php";

$rutaGuardarArchivo = '/opt/lampp/htdocs/proyecto_intermodular/ascii_art/imagenes/';

var_dump($_FILES['imagen']['name']);
var_dump($_FILES['imagen']['tmp_name']);

move_uploaded_file($_FILES['imagen']['tmp_name'], $_FILES['imagen']['name']);

include "bitmap.php";
